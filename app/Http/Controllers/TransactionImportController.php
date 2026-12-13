<?php

namespace App\Http\Controllers;

use App\Category;
use App\Imports\TransactionGridImport;
use App\Services\TransactionService;
use App\Transaction;
use App\User;
use App\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

/**
 * Import transaksi dari Excel/CSV.
 *
 * Alur:
 *  1. show()    -> halaman upload
 *  2. upload()  -> baca file, tampilkan pemetaan kolom (tanggal, keterangan, nominal)
 *  3. map()     -> bangun baris, auto-saran kategori, deteksi duplikat, tampilkan halaman review
 *  4. confirm() -> simpan baris satu per satu lewat TransactionService (validasi saldo tetap berlaku)
 *
 * Mendukung seluruh jenis transaksi melalui TransactionService, termasuk alokasi
 * beberapa pemilik dana dan pencatatan hutang/piutang.
 */
class TransactionImportController extends Controller
{
    const MAX_ROWS = 3000;

    public function show()
    {
        return view('transaction.import');
    }

    /* ------------------------------------------------------------------
     | STEP 1 -> 2 : upload & pemetaan kolom
     * ------------------------------------------------------------------ */

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240'
        ], [
            'file.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'file.max' => 'Ukuran file maksimal 10 MB.'
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        if (!in_array($ext, ['xlsx', 'xls', 'csv'], true))
        {
            return back()->withErrors([
                'file' => 'Format file harus .xlsx, .xls, atau .csv.'
            ]);
        }

        $dir = $this->importDir();
        $this->purgeOldFiles($dir);

        $token = bin2hex(random_bytes(16));
        $filename = $token . '.' . $ext;
        $path = $dir . DIRECTORY_SEPARATOR . $filename;

        $file->move($dir, $filename);

        try
        {
            $grid = $this->readSpreadsheet($path);
        }
        catch (\Throwable $e)
        {
            @unlink($path);
            report($e);

            return back()->withErrors([
                'file' => 'File tidak dapat dibaca. Pastikan file Excel tidak rusak, lalu coba simpan ulang sebagai .xlsx atau .csv.'
            ]);
        }

        @unlink($path);

        if (count($grid) < 1)
        {
            return back()->withErrors(['file' => 'File kosong.']);
        }

        if (count($grid) > self::MAX_ROWS + 60)
        {
            return back()->withErrors([
                'file' => 'Maksimal ' . self::MAX_ROWS . ' baris per import. Pecah file menjadi beberapa bagian.'
            ]);
        }

        $this->saveGrid($token, $grid);

        return $this->renderMap($token, $grid, $this->guessMapping($grid), $request->file('file')->getClientOriginalName());
    }

    /* ------------------------------------------------------------------
     | STEP 2 -> 3 : bangun baris untuk direview
     * ------------------------------------------------------------------ */

    public function map(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'header_row' => 'required|integer|min:0|max:50',
            'col_date' => 'required|integer|min:0',
            'col_notes' => 'required|integer|min:0',
            'amount_mode' => 'required|in:single,columns',
            'col_amount' => 'nullable|integer|min:0',
            'col_income' => 'nullable|integer|min:0',
            'col_expense' => 'nullable|integer|min:0',
            'type_mode' => 'required|in:sign,income,expense',
            'wallet_id' => 'required|integer',
            'owner_id' => 'required|integer',
            'income_category_id' => 'nullable|integer',
            'expense_category_id' => 'nullable|integer'
        ]);

        $token = (string) $request->input('token');
        $grid = $this->loadGrid($token);

        if ($grid === null)
        {
            return redirect()
                ->route('transaction.import')
                ->withErrors(['file' => 'Sesi import sudah kedaluwarsa. Silakan upload ulang file.']);
        }

        $guess = [
            'header' => (int) $request->input('header_row'),
            'date' => (int) $request->input('col_date'),
            'notes' => (int) $request->input('col_notes'),
            'amount_mode' => $request->input('amount_mode'),
            'amount' => $request->filled('col_amount') ? (int) $request->input('col_amount') : null,
            'income' => $request->filled('col_income') ? (int) $request->input('col_income') : null,
            'expense' => $request->filled('col_expense') ? (int) $request->input('col_expense') : null,
            'mode' => $request->input('type_mode'),
            'wallet_id' => (int) $request->input('wallet_id'),
            'owner_id' => (int) $request->input('owner_id'),
            'income_category_id' => $request->filled('income_category_id') ? (int) $request->input('income_category_id') : null,
            'expense_category_id' => $request->filled('expense_category_id') ? (int) $request->input('expense_category_id') : null
        ];

        if ($guess['amount_mode'] === 'single')
        {
            $mappedColumns = [$guess['date'], $guess['notes'], $guess['amount']];

            if ($guess['amount'] === null || count(array_unique($mappedColumns)) !== 3)
            {
                return $this->renderMap($token, $grid, $guess, null, 'Kolom tanggal, keterangan, dan nominal harus berbeda.');
            }
        }
        else
        {
            $mappedColumns = [$guess['date'], $guess['notes'], $guess['income'], $guess['expense']];

            if ($guess['income'] === null || $guess['expense'] === null
                || count(array_unique($mappedColumns)) !== 4)
            {
                return $this->renderMap($token, $grid, $guess, null, 'Kolom tanggal, keterangan, uang masuk, dan uang keluar harus berbeda.');
            }
        }

        $familyId = (int) $request->user()->family_id;

        $wallet = Wallet::where('id', $guess['wallet_id'])
            ->where('family_id', $familyId)
            ->where('status', true)
            ->first();

        $owner = User::where('family_id', (string) $familyId)
            ->where('id', $guess['owner_id'])
            ->first();

        if (!$wallet || !$owner)
        {
            return $this->renderMap($token, $grid, $guess, null, 'Wallet atau pemilik dana default tidak valid.');
        }

        $incomeCategory = $guess['income_category_id']
            ? Category::where('id', $guess['income_category_id'])
                ->where('family_id', $familyId)
                ->where('type', 'income')
                ->first()
            : null;

        $expenseCategory = $guess['expense_category_id']
            ? Category::where('id', $guess['expense_category_id'])
                ->where('family_id', $familyId)
                ->where('type', 'expense')
                ->first()
            : null;

        if (($guess['income_category_id'] && !$incomeCategory)
            || ($guess['expense_category_id'] && !$expenseCategory))
        {
            return $this->renderMap($token, $grid, $guess, null, 'Kategori pemasukan atau pengeluaran tidak valid.');
        }

        $rows = [];
        $skipped = [];

        foreach ($grid as $line)
        {
            $r = (int) $line['r'];

            if ($guess['header'] > 0 && $r <= $guess['header'])
            {
                continue;
            }

            $cells = $line['c'];
            $rawDate = isset($cells[$guess['date']]) ? $cells[$guess['date']] : '';
            $rawNotes = isset($cells[$guess['notes']]) ? $cells[$guess['notes']] : '';
            $rawAmount = $guess['amount_mode'] === 'single'
                ? (isset($cells[$guess['amount']]) ? $cells[$guess['amount']] : '')
                : '';
            $rawIncome = $guess['amount_mode'] === 'columns'
                ? (isset($cells[$guess['income']]) ? $cells[$guess['income']] : '')
                : '';
            $rawExpense = $guess['amount_mode'] === 'columns'
                ? (isset($cells[$guess['expense']]) ? $cells[$guess['expense']] : '')
                : '';

            $date = $this->parseDate($rawDate);
            $amount = null;
            $type = '';
            $amountError = false;

            if ($guess['amount_mode'] === 'columns')
            {
                $incomeAmount = $this->parseAmount($rawIncome);
                $expenseAmount = $this->parseAmount($rawExpense);
                $hasIncome = $incomeAmount !== null && $incomeAmount != 0;
                $hasExpense = $expenseAmount !== null && $expenseAmount != 0;

                if ($hasIncome && $hasExpense)
                {
                    $amountError = true;
                }
                elseif ($hasIncome)
                {
                    $type = 'income';
                    $amount = abs($incomeAmount);
                }
                elseif ($hasExpense)
                {
                    $type = 'expense';
                    $amount = abs($expenseAmount);
                }
                else
                {
                    $amountError = true;
                }
            }
            else
            {
                $amount = $this->parseAmount($rawAmount);

                if ($amount !== null && $amount != 0)
                {
                    $type = $guess['mode'] === 'sign'
                        ? ($amount < 0 ? 'expense' : 'income')
                        : $guess['mode'];
                }
                else
                {
                    $amountError = true;
                }
            }

            if ($date === null || $amountError || $amount === null || $amount === 0)
            {
                $skipped[] = [
                    'r' => $r,
                    'date' => mb_substr((string) $rawDate, 0, 40),
                    'notes' => mb_substr((string) $rawNotes, 0, 80),
                    'amount' => mb_substr((string) ($guess['amount_mode'] === 'single' ? $rawAmount : ($rawIncome . ' / ' . $rawExpense)), 0, 40),
                    'reason' => $date === null ? 'Tanggal tidak terbaca' : 'Nominal tidak terbaca, nol, atau terisi di dua kolom'
                ];

                continue;
            }

            $notes = trim(preg_replace('/\s+/u', ' ', (string) $rawNotes));

            $rows[] = [
                'id' => count($rows) + 1,
                'src' => $r,
                'date' => $date,
                'notes' => mb_substr($notes, 0, 1000),
                'amount' => abs($amount),
                'type' => $type,
                'wallet_id' => $wallet->id,
                'category_id' => $type === 'income'
                    ? ($incomeCategory ? $incomeCategory->id : null)
                    : ($expenseCategory ? $expenseCategory->id : null),
                'owner_id' => $owner->id,
                'skip' => false,
                'dup' => false,
                'sug' => false,
                'error' => null
            ];
        }

        if (count($rows) === 0)
        {
            $hint = count($skipped)
                ? ' Contoh baris yang gagal dibaca: baris ' . $skipped[0]['r'] . ' (' . $skipped[0]['reason'] . ').'
                : '';

            return $this->renderMap($token, $grid, $guess, null, 'Tidak ada baris yang bisa dibaca. Periksa pilihan baris header dan kolom.' . $hint);
        }

        if (count($rows) > self::MAX_ROWS)
        {
            return $this->renderMap($token, $grid, $guess, null, 'Maksimal ' . self::MAX_ROWS . ' baris per import.');
        }

        $rows = $this->decorateRows($rows, $familyId);

        $this->deleteGrid($token);

        return $this->review($rows, $skipped);
    }

    /* ------------------------------------------------------------------
     | STEP 3 -> simpan
     * ------------------------------------------------------------------ */

    public function confirm(Request $request, TransactionService $service)
    {
        $request->validate([
            'payload' => 'required|string'
        ]);

        $input = json_decode($request->input('payload'), true);

        if (!is_array($input) || count($input) > self::MAX_ROWS)
        {
            return redirect()
                ->route('transaction.import')
                ->withErrors(['file' => 'Data import tidak valid. Silakan ulangi.']);
        }

        @set_time_limit(300);

        $rows = [];

        foreach ($input as $row)
        {
            if (!is_array($row))
            {
                continue;
            }

            $type = isset($row['type']) ? $row['type'] : '';

            $rows[] = [
                'id' => (int) (isset($row['id']) ? $row['id'] : 0),
                'src' => (int) (isset($row['src']) ? $row['src'] : 0),
                'date' => isset($row['date']) && is_string($row['date']) ? $row['date'] : '',
                'notes' => mb_substr(trim(isset($row['notes']) && is_string($row['notes']) ? $row['notes'] : ''), 0, 1000),
                'amount' => (int) (isset($row['amount']) ? $row['amount'] : 0),
                'type' => in_array($type, ['income', 'expense', 'wallet_transfer', 'ownership_transfer'], true) ? $type : '',
                'wallet_id' => (int) (isset($row['wallet_id']) ? $row['wallet_id'] : 0),
                'destination_wallet_id' => (int) (isset($row['destination_wallet_id']) ? $row['destination_wallet_id'] : 0),
                'category_id' => (int) (isset($row['category_id']) ? $row['category_id'] : 0),
                'owner_id' => (int) (isset($row['owner_id']) ? $row['owner_id'] : 0),
                'transfer_from_owner' => (int) (isset($row['transfer_from_owner']) ? $row['transfer_from_owner'] : 0),
                'transfer_to_owner' => (int) (isset($row['transfer_to_owner']) ? $row['transfer_to_owner'] : 0),
                'allocations' => isset($row['allocations']) && is_array($row['allocations']) ? $row['allocations'] : [],
                'debt' => isset($row['debt']) && is_array($row['debt']) ? $row['debt'] : null,
                'skip' => !empty($row['skip']),
                'dup' => false,
                'sug' => false,
                'error' => null
            ];
        }

        $skippedCount = 0;
        $todo = [];

        foreach ($rows as $row)
        {
            if ($row['skip'])
            {
                $skippedCount++;
                continue;
            }

            $todo[] = $row;
        }

        // Pertahankan urutan baris Excel agar urutan transaksi dalam tanggal yang sama tidak berubah.
        usort($todo, function ($a, $b) {
            if ($a['date'] !== $b['date'])
            {
                return strcmp($a['date'], $b['date']);
            }

            return $a['src'] - $b['src'];
        });

        $user = $request->user();
        $imported = 0;
        $errorsById = [];

        DB::beginTransaction();

        try
        {
            foreach ($todo as $row)
            {
                $error = $this->precheck($row);

                if ($error === null)
                {
                    try
                    {
                        $service->create([
                            'type' => $row['type'],
                            'wallet_id' => $row['wallet_id'],
                            'category_id' => $row['category_id'],
                            'destination_wallet_id' => $row['destination_wallet_id'],
                            'amount' => $row['amount'],
                            'date' => $row['date'],
                            'notes' => $row['notes'],
                            'allocations' => $this->normalizeAllocations($row),
                            'debt' => $row['debt']
                        ], $user);

                        $imported++;
                    }
                    catch (ValidationException $e)
                    {
                        $messages = collect($e->errors())->flatten()->all();
                        $error = count($messages) ? $messages[0] : 'Data tidak valid.';
                    }
                    catch (\Throwable $e)
                    {
                        report($e);
                        $error = 'Gagal menyimpan: ' . $e->getMessage();
                    }
                }

                if ($error !== null)
                {
                    $errorsById[$row['id']] = $error;
                }
            }

            if (count($errorsById) > 0)
            {
                DB::rollBack();
                $imported = 0;
            }
            else
            {
                DB::commit();
            }
        }
        catch (\Throwable $e)
        {
            if (DB::transactionLevel() > 0)
            {
                DB::rollBack();
            }

            report($e);

            return redirect()
                ->route('transaction.import')
                ->withErrors([
                    'file' => 'Import gagal diproses: ' . $e->getMessage() . ' Tidak ada transaksi yang disimpan. Periksa data dan coba kembali.'
                ]);
        }

        if (count($errorsById) === 0)
        {
            $message = $imported . ' transaksi berhasil diimpor.';

            if ($skippedCount > 0)
            {
                $message .= ' (' . $skippedCount . ' baris dilewati)';
            }

            return redirect()
                ->route('transaction.index')
                ->with('success', $message);
        }

        foreach ($todo as &$row)
        {
            $row['error'] = isset($errorsById[$row['id']])
                ? $errorsById[$row['id']]
                : 'Belum disimpan karena ada baris lain yang gagal. Periksa kembali setelah memperbaiki baris bermasalah.';
        }
        unset($row);

        $failureMessages = [];

        foreach ($errorsById as $rowId => $message)
        {
            $failureMessages[] = 'Baris import #' . $rowId . ': ' . $message;
        }

        return $this->review($todo, [], [
            'imported' => 0,
            'failed' => count($errorsById),
            'rolled_back' => true,
            'messages' => $failureMessages
        ]);
    }

    /* ------------------------------------------------------------------
     | View helpers
     * ------------------------------------------------------------------ */

    private function renderMap($token, array $grid, array $guess, $filename = null, $error = null)
    {
        $familyId = (int) auth()->user()->family_id;

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $familyUsers = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $categories = Category::where('family_id', $familyId)
            ->whereIn('type', ['income', 'expense'])
            ->orderBy('type')
            ->orderBy('nama')
            ->get(['id', 'nama', 'type']);

        $preview = array_slice($grid, 0, 12);

        foreach ($preview as &$line)
        {
            if ((int) $line['r'] <= (int) $guess['header'])
            {
                continue;
            }

            $dateColumn = (int) $guess['date'];

            if (!isset($line['c'][$dateColumn]))
            {
                continue;
            }

            $parsedDate = $this->parseDate($line['c'][$dateColumn]);

            if ($parsedDate !== null)
            {
                $line['c'][$dateColumn] = date('d/m/Y', strtotime($parsedDate));
            }
        }
        unset($line);

        $defaultWalletId = isset($guess['wallet_id'])
            ? $guess['wallet_id']
            : ($wallets->isNotEmpty() ? (int) $wallets->first()->id : null);

        return view('transaction.import_map', [
            'token' => $token,
            'filename' => $filename,
            'error' => $error,
            'preview' => $preview,
            'headerRows' => array_slice(array_column($grid, 'r'), 0, 10),
            'colLabels' => $this->columnLabels($grid, $guess['header']),
            'guess' => $guess,
            'wallets' => $wallets,
            'familyUsers' => $familyUsers,
            'categories' => $categories,
            'defaultOwnerId' => isset($guess['owner_id']) ? $guess['owner_id'] : (int) auth()->id(),
            'defaultWalletId' => $defaultWalletId,
            'totalRows' => count($grid)
        ]);
    }

    private function review(array $rows, array $skipped = [], array $flash = [])
    {
        $familyId = (int) auth()->user()->family_id;

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get(['id', 'nama'])
            ->map(function ($w) {
                return ['id' => (int) $w->id, 'name' => $w->nama];
            })
            ->values()
            ->all();

        $users = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get(['id', 'nama'])
            ->map(function ($u) {
                return ['id' => (int) $u->id, 'name' => $u->nama];
            })
            ->values()
            ->all();

        $categories = Category::where('family_id', $familyId)
            ->whereIn('type', ['income', 'expense', 'wallet_transfer', 'ownership_transfer'])
            ->orderBy('type')
            ->orderBy('nama')
            ->get(['id', 'nama', 'type'])
            ->map(function ($c) {
                return ['id' => (int) $c->id, 'name' => $c->nama, 'type' => $c->type];
            })
            ->values()
            ->all();

        $flash = array_merge(['imported' => 0, 'failed' => 0], $flash);

        return view('transaction.import_review', [
            'payload' => [
                'rows' => array_values($rows),
                'wallets' => $wallets,
                'users' => $users,
                'categories' => $categories
            ],
            'skipped' => array_slice($skipped, 0, 100),
            'skippedCount' => count($skipped),
            'flash' => $flash
        ]);
    }

    /* ------------------------------------------------------------------
     | Auto-saran kategori & deteksi duplikat
     * ------------------------------------------------------------------ */

    private function decorateRows(array $rows, $familyId)
    {
        $dates = array_column($rows, 'date');
        $min = min($dates);
        $max = max($dates);

        // 1. Deteksi duplikat terhadap transaksi yang sudah ada (tanggal + nominal + jenis).
        $existing = [];

        $existingTx = Transaction::where('family_id', $familyId)
            ->whereIn('type', ['income', 'expense'])
            ->whereBetween('date', [$min . ' 00:00:00', $max . ' 23:59:59'])
            ->get(['date', 'amount', 'type']);

        foreach ($existingTx as $tx)
        {
            $d = $tx->date instanceof \DateTimeInterface
                ? $tx->date->format('Y-m-d')
                : substr((string) $tx->date, 0, 10);

            $key = $d . '|' . (int) $tx->amount . '|' . $tx->type;
            $existing[$key] = (isset($existing[$key]) ? $existing[$key] : 0) + 1;
        }

        // 2. Kategori valid + riwayat keterangan -> kategori.
        $categories = Category::where('family_id', $familyId)
            ->whereIn('type', ['income', 'expense'])
            ->get(['id', 'nama', 'type']);

        $catType = [];
        $catNames = ['income' => [], 'expense' => []];

        foreach ($categories as $category)
        {
            $catType[(int) $category->id] = $category->type;

            $normName = $this->normalize($category->nama);

            if (mb_strlen($normName) >= 3)
            {
                $catNames[$category->type][] = [(int) $category->id, $normName];
            }
        }

        $history = [];

        $past = Transaction::where('family_id', $familyId)
            ->whereIn('type', ['income', 'expense'])
            ->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->orderByDesc('id')
            ->limit(3000)
            ->get(['notes', 'type', 'category_id']);

        foreach ($past as $tx)
        {
            $norm = $this->normalize($tx->notes);

            if ($norm === '')
            {
                continue;
            }

            $key = $tx->type . '|' . $norm;

            if (!isset($history[$key]))
            {
                $history[$key] = (int) $tx->category_id;
            }
        }

        $seenInFile = [];

        foreach ($rows as &$row)
        {
            $dupKey = $row['date'] . '|' . $row['amount'] . '|' . $row['type'];

            if (!empty($existing[$dupKey]))
            {
                $existing[$dupKey]--;
                $row['dup'] = true;
                $row['skip'] = true;
            }
            elseif (!empty($seenInFile[$dupKey]))
            {
                $row['dup'] = true;
                $row['skip'] = true;
            }

            $seenInFile[$dupKey] = true;

            $norm = $this->normalize($row['notes']);
            $suggested = null;

            if ($norm !== '')
            {
                $key = $row['type'] . '|' . $norm;

                if (isset($history[$key])
                    && isset($catType[$history[$key]])
                    && $catType[$history[$key]] === $row['type'])
                {
                    $suggested = $history[$key];
                }
                else
                {
                    $bestLen = 0;

                    foreach ($catNames[$row['type']] as $pair)
                    {
                        if (strpos(' ' . $norm . ' ', ' ' . $pair[1] . ' ') !== false
                            && mb_strlen($pair[1]) > $bestLen)
                        {
                            $bestLen = mb_strlen($pair[1]);
                            $suggested = $pair[0];
                        }
                    }
                }
            }

            if ($suggested && empty($row['category_id']))
            {
                $row['category_id'] = $suggested;
                $row['sug'] = true;
            }
        }
        unset($row);

        return $rows;
    }

    private function normalize($text)
    {
        $t = mb_strtolower((string) $text);
        $t = preg_replace('/[0-9]+/u', ' ', $t);
        $t = preg_replace('/[^\p{L}\s]+/u', ' ', $t);
        $t = preg_replace('/\s+/u', ' ', $t);

        return trim($t);
    }

    private function precheck(array $row)
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $row['date'], $m)
            || !checkdate((int) $m[2], (int) $m[3], (int) $m[1]))
        {
            return 'Tanggal tidak valid.';
        }

        if ($row['amount'] <= 0)
        {
            return 'Nominal harus lebih dari 0.';
        }

        if ($row['type'] === '')
        {
            return 'Jenis transaksi tidak valid.';
        }

        if ($row['wallet_id'] <= 0)
        {
            return 'Wallet belum dipilih.';
        }

        if ($row['category_id'] <= 0)
        {
            return 'Kategori belum dipilih.';
        }

        if ($row['type'] === 'wallet_transfer')
        {
            if ($row['destination_wallet_id'] <= 0)
            {
                return 'Wallet tujuan belum dipilih.';
            }

            if ($row['destination_wallet_id'] === $row['wallet_id'])
            {
                return 'Wallet sumber dan tujuan tidak boleh sama.';
            }
        }

        if (in_array($row['type'], ['income', 'expense'], true) && $row['owner_id'] <= 0 && empty($row['allocations']))
        {
            return 'Pemilik dana belum dipilih.';
        }

        if (in_array($row['type'], ['wallet_transfer', 'ownership_transfer'], true) && empty($row['allocations']))
        {
            return 'Pemilik sumber dan pemilik tujuan harus ditentukan.';
        }

        return null;
    }

    private function normalizeAllocations(array $row)
    {
        $type = $row['type'];
        $allocations = [];

        if (in_array($type, ['income', 'expense'], true))
        {
            foreach ($row['allocations'] as $allocation)
            {
                if (!is_array($allocation))
                {
                    continue;
                }

                $userId = (int) ($allocation['user_id'] ?? 0);
                $amount = (int) ($allocation['amount'] ?? 0);

                if ($userId > 0 && $amount > 0)
                {
                    $allocations[] = [
                        'user_id' => $userId,
                        'direction' => $type === 'income' ? 'credit' : 'debit',
                        'amount' => $amount,
                        'notes' => isset($allocation['notes']) ? mb_substr((string) $allocation['notes'], 0, 255) : null
                    ];
                }
            }

            if (empty($allocations) && $row['owner_id'] > 0)
            {
                $allocations[] = [
                    'user_id' => $row['owner_id'],
                    'direction' => $type === 'income' ? 'credit' : 'debit',
                    'amount' => $row['amount'],
                    'notes' => null
                ];
            }

            return $allocations;
        }

        foreach ($row['allocations'] as $allocation)
        {
            if (!is_array($allocation))
            {
                continue;
            }

            $userId = (int) ($allocation['user_id'] ?? 0);
            $amount = (int) ($allocation['amount'] ?? 0);
            $direction = $allocation['direction'] ?? '';

            if ($userId > 0 && $amount > 0 && in_array($direction, ['debit', 'credit'], true))
            {
                $allocations[] = [
                    'user_id' => $userId,
                    'direction' => $direction,
                    'amount' => $amount,
                    'notes' => isset($allocation['notes']) ? mb_substr((string) $allocation['notes'], 0, 255) : null
                ];
            }
        }

        return $allocations;
    }

    /* ------------------------------------------------------------------
     | Membaca spreadsheet
     * ------------------------------------------------------------------ */

    private function readSpreadsheet($path)
    {
        // Gunakan Laravel Excel (Maatwebsite) untuk membaca workbook.
        // Package ini mengelola proses pembacaan melalui PhpSpreadsheet
        // dengan versi dependensi yang kompatibel dengan PHP 7.4.
        $sheets = Excel::toArray(new TransactionGridImport(), $path);

        if (empty($sheets) || !isset($sheets[0]) || !is_array($sheets[0]))
        {
            return [];
        }

        $sheet = $sheets[0];
        $highestRow = count($sheet);

        if ($highestRow > self::MAX_ROWS + 60)
        {
            throw new \Exception('Maksimal ' . self::MAX_ROWS . ' baris per import.');
        }

        $grid = [];

        foreach ($sheet as $index => $row)
        {
            if (!is_array($row))
            {
                continue;
            }

            $cells = [];
            $blank = true;

            foreach ($row as $value)
            {
                if ($value instanceof \DateTimeInterface)
                {
                    $value = $value->format('Y-m-d');
                }
                elseif (is_object($value))
                {
                    $value = method_exists($value, '__toString')
                        ? (string) $value
                        : '';
                }

                if (is_string($value))
                {
                    if (!mb_check_encoding($value, 'UTF-8'))
                    {
                        $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
                    }

                    $value = trim(str_replace("\\xC2\\xA0", ' ', $value));
                }
                elseif (is_bool($value))
                {
                    $value = $value ? '1' : '0';
                }
                elseif ($value === null)
                {
                    $value = '';
                }

                if ($value !== '')
                {
                    $blank = false;
                }

                $cells[] = $value;
            }

            if (!$blank)
            {
                $grid[] = [
                    'r' => $index + 1,
                    'c' => $cells
                ];
            }
        }

        return $grid;
    }

    /* ------------------------------------------------------------------
     | Parsing tanggal & nominal (format Indonesia maupun internasional)
     * ------------------------------------------------------------------ */

    private function parseDate($value)
    {
        if ($value === null || $value === '')
        {
            return null;
        }

        // Maatwebsite Excel mengembalikan tanggal Excel sebagai serial number.
        if (is_int($value) || is_float($value) || (is_string($value) && is_numeric($value)))
        {
            try
            {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);

                return $date->format('Y-m-d');
            }
            catch (\Throwable $e)
            {
                return null;
            }
        }

        $s = trim((string) $value);

        if ($s === '')
        {
            return null;
        }

        // buang bagian jam
        $s = trim(preg_replace('/[T\s]+\d{1,2}[:.]\d{2}([:.]\d{2})?(\.\d+)?\s*(am|pm|wib|wita|wit)?.*$/i', '', $s));

        if (preg_match('/^(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})$/', $s, $m))
        {
            return $this->makeDate((int) $m[1], (int) $m[2], (int) $m[3]);
        }

        if (preg_match('/^(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{2}|\d{4})$/', $s, $m))
        {
            $year = strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3];

            return $this->makeDate($year, (int) $m[2], (int) $m[1]);
        }

        if (preg_match('/^(\d{1,2})[\s\-\/.,]+([A-Za-z]+)\.?[\s\-\/.,]+(\d{2}|\d{4})$/', $s, $m))
        {
            $months = [
                'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'mei' => 5, 'may' => 5,
                'jun' => 6, 'jul' => 7, 'agu' => 8, 'agt' => 8, 'aug' => 8, 'sep' => 9,
                'okt' => 10, 'oct' => 10, 'nov' => 11, 'des' => 12, 'dec' => 12
            ];

            $key = strtolower(substr($m[2], 0, 3));

            if (!isset($months[$key]))
            {
                return null;
            }

            $year = strlen($m[3]) === 2 ? 2000 + (int) $m[3] : (int) $m[3];

            return $this->makeDate($year, $months[$key], (int) $m[1]);
        }

        return null;
    }

    private function makeDate($year, $month, $day)
    {
        if ($year < 1990 || $year > 2100 || !checkdate($month, $day, $year))
        {
            return null;
        }

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /**
     * Mengembalikan integer (bisa negatif) atau null jika tidak terbaca.
     * Mendukung: 1250000, "Rp 1.250.000", "1.250.000,50", "1,250,000.50",
     * "-50.000", "(50.000)", "50.000 DB", "50.000 CR".
     */
    private function parseAmount($value)
    {
        if ($value === null)
        {
            return null;
        }

        if (is_int($value) || is_float($value))
        {
            return (int) round($value);
        }

        $s = trim((string) $value);

        if ($s === '')
        {
            return null;
        }

        $negative = false;

        if (preg_match('/(DB|DR)\s*$/i', $s))
        {
            $negative = true;
        }

        if (strpos($s, '(') !== false && strpos($s, ')') !== false)
        {
            $negative = true;
        }

        if (preg_match('/^\s*[-–−]/u', $s) || preg_match('/\d\s*[-–−]\s*$/u', $s))
        {
            $negative = true;
        }

        $clean = trim(preg_replace('/[^0-9.,]/', '', $s), '.,');

        if ($clean === '' || !preg_match('/\d/', $clean))
        {
            return null;
        }

        $lastDot = strrpos($clean, '.');
        $lastComma = strrpos($clean, ',');

        if ($lastDot !== false && $lastComma !== false)
        {
            $decPos = max($lastDot, $lastComma);
            $int = preg_replace('/[.,]/', '', substr($clean, 0, $decPos));
            $number = (float) ($int . '.' . substr($clean, $decPos + 1));
        }
        elseif ($lastDot !== false || $lastComma !== false)
        {
            $sep = $lastDot !== false ? '.' : ',';
            $count = substr_count($clean, $sep);
            $after = strlen($clean) - strrpos($clean, $sep) - 1;

            if ($count > 1 || $after === 3)
            {
                $number = (float) str_replace($sep, '', $clean);
            }
            else
            {
                $number = (float) str_replace($sep, '.', $clean);
            }
        }
        else
        {
            $number = (float) $clean;
        }

        $result = (int) round($number);

        return $negative ? -$result : $result;
    }

    private function looksNumeric($value)
    {
        if (is_int($value) || is_float($value))
        {
            return true;
        }

        return (bool) preg_match(
            '/^\s*(rp\.?)?\s*[-–−(]?\s*\d[\d.,]*\s*\)?\s*[-–−]?\s*(db|cr|dr)?\s*$/iu',
            (string) $value
        );
    }

    /* ------------------------------------------------------------------
     | Tebakan otomatis header & kolom
     * ------------------------------------------------------------------ */

    private function guessMapping(array $grid)
    {
        $keywords = [
            'date' => ['tanggal', 'tgl', 'date', 'waktu'],
            'amount' => ['nominal', 'jumlah', 'amount', 'mutasi', 'nilai', 'total'],
            'income' => ['masuk', 'kredit', 'credit', 'uang masuk'],
            'expense' => ['keluar', 'debit', 'debet', 'uang keluar'],
            'notes' => ['keterangan', 'deskripsi', 'uraian', 'description', 'desc', 'catatan', 'remark', 'berita', 'narasi', 'detail', 'transaksi']
        ];

        $colCount = count($grid[0]['c']);

        // --- baris header
        $headerRow = null;
        $bestScore = 0;

        foreach (array_slice($grid, 0, 10) as $line)
        {
            $score = 0;

            foreach ($line['c'] as $cell)
            {
                $text = mb_strtolower(trim((string) $cell));

                if ($text === '' || is_numeric($cell))
                {
                    continue;
                }

                foreach ($keywords as $words)
                {
                    foreach ($words as $w)
                    {
                        if (strpos($text, $w) !== false)
                        {
                            $score++;
                            break 2;
                        }
                    }
                }
            }

            if ($score > $bestScore)
            {
                $bestScore = $score;
                $headerRow = (int) $line['r'];
            }
        }

        if ($headerRow === null)
        {
            $firstHasDate = false;

            foreach ($grid[0]['c'] as $cell)
            {
                if ($this->parseDate($cell) !== null)
                {
                    $firstHasDate = true;
                    break;
                }
            }

            $headerRow = $firstHasDate ? 0 : (int) $grid[0]['r'];
        }

        // --- kolom dari teks header
        $map = ['date' => null, 'amount' => null, 'income' => null, 'expense' => null, 'notes' => null];
        $used = [];

        $headerCells = [];

        foreach ($grid as $line)
        {
            if ((int) $line['r'] === $headerRow)
            {
                $headerCells = $line['c'];
                break;
            }
        }

        foreach (['date', 'amount', 'income', 'expense', 'notes'] as $field)
        {
            foreach ($headerCells as $i => $cell)
            {
                if (in_array($i, $used, true))
                {
                    continue;
                }

                $text = mb_strtolower(trim((string) $cell));

                foreach ($keywords[$field] as $w)
                {
                    if ($text !== '' && strpos($text, $w) !== false)
                    {
                        $map[$field] = $i;
                        $used[] = $i;
                        break 2;
                    }
                }
            }
        }

        // --- fallback dari isi kolom
        $data = [];

        foreach ($grid as $line)
        {
            if ((int) $line['r'] <= $headerRow)
            {
                continue;
            }

            $data[] = $line['c'];

            if (count($data) >= 40)
            {
                break;
            }
        }

        $dateHits = array_fill(0, $colCount, 0);
        $numHits = array_fill(0, $colCount, 0);
        $textLen = array_fill(0, $colCount, 0);

        foreach ($data as $cells)
        {
            foreach ($cells as $i => $cell)
            {
                if ($cell === '' || $cell === null)
                {
                    continue;
                }

                if ($this->parseDate($cell) !== null)
                {
                    $dateHits[$i]++;
                }
                elseif ($this->looksNumeric($cell))
                {
                    $numHits[$i]++;
                }
                else
                {
                    $textLen[$i] += mb_strlen((string) $cell);
                }
            }
        }

        $pick = function (array $scores) use (&$used) {
            $best = null;
            $bestScore = 0;

            foreach ($scores as $i => $score)
            {
                if (in_array($i, $used, true))
                {
                    continue;
                }

                if ($score > $bestScore)
                {
                    $bestScore = $score;
                    $best = $i;
                }
            }

            if ($best === null)
            {
                for ($i = 0; $i < count($scores); $i++)
                {
                    if (!in_array($i, $used, true))
                    {
                        $best = $i;
                        break;
                    }
                }
            }

            if ($best === null)
            {
                $best = 0;
            }

            $used[] = $best;

            return $best;
        };

        if ($map['date'] === null)
        {
            $map['date'] = $pick($dateHits);
        }

        if ($map['income'] !== null && $map['expense'] !== null)
        {
            $map['amount'] = null;
        }
        else
        {
            $map['income'] = null;
            $map['expense'] = null;

            if ($map['amount'] === null)
            {
                $map['amount'] = $pick($numHits);
            }
        }

        if ($map['notes'] === null)
        {
            $map['notes'] = $pick($textLen);
        }

        // --- mode jenis: ada nominal negatif?
        $hasNegative = false;

        if ($map['income'] === null && $map['expense'] === null)
        {
            foreach ($data as $cells)
            {
                $amount = $this->parseAmount(isset($cells[$map['amount']]) ? $cells[$map['amount']] : null);

                if ($amount !== null && $amount < 0)
                {
                    $hasNegative = true;
                    break;
                }
            }
        }

        return [
            'header' => $headerRow,
            'date' => (int) $map['date'],
            'notes' => (int) $map['notes'],
            'amount_mode' => $map['income'] !== null && $map['expense'] !== null ? 'columns' : 'single',
            'amount' => $map['amount'] === null ? null : (int) $map['amount'],
            'income' => $map['income'] === null ? null : (int) $map['income'],
            'expense' => $map['expense'] === null ? null : (int) $map['expense'],
            'mode' => $hasNegative ? 'sign' : 'expense'
        ];
    }

    private function columnLabels(array $grid, $headerRow)
    {
        $count = count($grid[0]['c']);
        $headerCells = [];

        foreach ($grid as $line)
        {
            if ((int) $line['r'] === (int) $headerRow)
            {
                $headerCells = $line['c'];
                break;
            }
        }

        $labels = [];

        for ($i = 0; $i < $count; $i++)
        {
            $label = Coordinate::stringFromColumnIndex($i + 1);
            $text = isset($headerCells[$i]) ? trim((string) $headerCells[$i]) : '';

            if ($text !== '')
            {
                $label .= ' — ' . mb_substr($text, 0, 30);
            }

            $labels[] = $label;
        }

        return $labels;
    }

    /* ------------------------------------------------------------------
     | Penyimpanan sementara (file JSON per user + token)
     * ------------------------------------------------------------------ */

    private function importDir()
    {
        $dir = storage_path('app/imports');

        if (!is_dir($dir))
        {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    private function gridPath($token)
    {
        if (!preg_match('/^[a-f0-9]{32}$/', $token))
        {
            return null;
        }

        return $this->importDir() . DIRECTORY_SEPARATOR . auth()->id() . '_' . $token . '.json';
    }

    private function saveGrid($token, array $grid)
    {
        file_put_contents(
            $this->gridPath($token),
            json_encode($grid, JSON_PARTIAL_OUTPUT_ON_ERROR)
        );
    }

    private function loadGrid($token)
    {
        $path = $this->gridPath($token);

        if (!$path || !is_file($path))
        {
            return null;
        }

        $grid = json_decode(file_get_contents($path), true);

        return is_array($grid) && count($grid) ? $grid : null;
    }

    private function deleteGrid($token)
    {
        $path = $this->gridPath($token);

        if ($path && is_file($path))
        {
            @unlink($path);
        }
    }

    private function purgeOldFiles($dir)
    {
        foreach (glob($dir . DIRECTORY_SEPARATOR . '*') ?: [] as $file)
        {
            if (is_file($file) && filemtime($file) < time() - 86400)
            {
                @unlink($file);
            }
        }
    }
}