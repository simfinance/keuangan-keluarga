<?php

namespace App\Http\Controllers;

use App\Category;
use App\Debt;
use App\User;
use App\Wallet;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DebtController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $query = Debt::where('family_id', $familyId)
            ->with([
                'transaction',
                'payments.transaction'
            ])
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($request->filled('arah'))
        {
            $query->where('arah', $request->arah);
        }

        if ($request->filled('status'))
        {
            $query->where('status', $request->status);
        }

        $debts = $query->get();

        $users = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get();

        $usersById = $users->keyBy('id');

        $groups = $debts
            ->groupBy(function ($debt) use ($usersById)
            {
                return $this->groupKey($debt, $usersById);
            })
            ->map(function ($items) use ($usersById)
            {
                return $this->buildGroup($items, $usersById);
            })
            ->sort(function ($a, $b)
            {
                $aOpen = $a['remaining'] > 0 ? 0 : 1;
                $bOpen = $b['remaining'] > 0 ? 0 : 1;

                if ($aOpen !== $bOpen)
                {
                    return $aOpen <=> $bOpen;
                }

                return strcmp($b['latest_date'], $a['latest_date']);
            })
            ->values();

        $totalHutang = $debts
            ->where('arah', 'hutang')
            ->sum(function ($debt)
            {
                return $this->remainingAmount($debt);
            });

        $totalPiutang = $debts
            ->where('arah', 'piutang')
            ->sum(function ($debt)
            {
                return $this->remainingAmount($debt);
            });

        return view('debt.index', compact(
            'debts',
            'groups',
            'users',
            'totalHutang',
            'totalPiutang'
        ));
    }

    public function show($id)
    {
        $familyId = (int) auth()->user()->family_id;

        $debt = Debt::where('id', $id)
            ->where('family_id', $familyId)
            ->with([
                'transaction',
                'payments.transaction'
            ])
            ->first();

        if (!$debt)
        {
            abort(404);
        }

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get();

        $users = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get();

        $categories = Category::where('family_id', $familyId)
            ->orderBy('nama')
            ->get();

        $remainingAmount = $this->remainingAmount($debt);

        return view('debt.show', compact(
            'debt',
            'wallets',
            'users',
            'categories',
            'remainingAmount'
        ));
    }

    public function pay(Request $request, $id)
    {
        $familyId = (int) auth()->user()->family_id;

        $debt = Debt::where('id', $id)
            ->where('family_id', $familyId)
            ->with('payments')
            ->first();

        if (!$debt)
        {
            abort(404);
        }

        $remainingAmount = $this->remainingAmount($debt);

        if ($remainingAmount <= 0)
        {
            return redirect()
                ->route('debt.show', $debt->id)
                ->with(
                    'error',
                    'Hutang/piutang ini sudah lunas.'
                );
        }

        $request->validate([
            'amount' => 'required|integer|min:1',
            'category_id' => 'required|integer',
            'wallet_id' => 'required|integer',
            'destination_wallet_id' => 'nullable|integer',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ((int) $request->amount > $remainingAmount)
        {
            throw ValidationException::withMessages([
                'amount' =>
                    'Jumlah pembayaran tidak boleh lebih besar dari sisa hutang/piutang.'
            ]);
        }

        try
        {
            $payment = $this->transactionService->payDebt(
                [
                    'debt_id' => $debt->id,
                    'amount' => (int) $request->amount,
                    'category_id' => (int) $request->category_id,
                    'wallet_id' => (int) $request->wallet_id,
                    'destination_wallet_id' => $request->filled('destination_wallet_id')
                        ? (int) $request->destination_wallet_id
                        : null,
                    'date' => $request->date,
                    'notes' => $request->notes
                ],
                auth()->user()
            );

            return redirect()
                ->route('debt.show', $debt->id)
                ->with(
                    'success',
                    'Pembayaran berhasil dicatat.'
                );
        }
        catch (ValidationException $e)
        {
            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Saldo Awal Hutang / Piutang
    |--------------------------------------------------------------------------
    | Tidak membuat transaksi dan tidak mengubah saldo wallet.
    */

    public function createOpening()
    {
        $familyId = (int) auth()->user()->family_id;

        $users = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get();

        $pihakNames = Debt::where('family_id', $familyId)
            ->whereNotNull('pihak_nama')
            ->where('pihak_nama', '!=', '')
            ->distinct()
            ->orderBy('pihak_nama')
            ->pluck('pihak_nama');

        return view('debt.opening', compact('users', 'pihakNames'));
    }

    public function storeOpening(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $data = $request->validate([
            'tipe' => 'required|in:external,internal',

            // pihak luar
            'arah' => 'required_if:tipe,external|nullable|in:hutang,piutang',
            'user_id' => 'required_if:tipe,external|nullable|integer',
            'pihak_nama' => 'required_if:tipe,external|nullable|string|max:255',

            // antar keluarga
            'debitur_id' => 'required_if:tipe,internal|nullable|integer',
            'kreditur_id' => 'required_if:tipe,internal|nullable|integer|different:debitur_id',

            'amount' => 'required|integer|min:1|max:2147483647',
            'date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:date',
            'deskripsi' => 'nullable|string|max:255'
        ], [
            'tipe.required' => 'Jenis hubungan wajib dipilih.',
            'arah.required_if' => 'Jenis wajib dipilih.',
            'user_id.required_if' => 'Anggota keluarga wajib dipilih.',
            'pihak_nama.required_if' => 'Nama pihak wajib diisi.',
            'debitur_id.required_if' => 'Peminjam (debitur) wajib dipilih.',
            'kreditur_id.required_if' => 'Pemberi pinjaman (kreditur) wajib dipilih.',
            'kreditur_id.different' => 'Peminjam dan pemberi pinjaman tidak boleh orang yang sama.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.min' => 'Nominal harus lebih dari 0.',
            'date.required' => 'Tanggal wajib diisi.',
            'due_date.after_or_equal' => 'Jatuh tempo tidak boleh sebelum tanggal saldo awal.'
        ]);

        $deskripsi = !empty($data['deskripsi']) ? trim($data['deskripsi']) : null;

        if ($data['tipe'] === 'internal')
        {
            $debiturId = (int) $data['debitur_id'];
            $krediturId = (int) $data['kreditur_id'];

            $validCount = User::where('family_id', (string) $familyId)
                ->whereIn('id', [$debiturId, $krediturId])
                ->count();

            if ($validCount !== 2)
            {
                throw ValidationException::withMessages([
                    'debitur_id' => 'Debitur atau kreditur bukan anggota keluarga yang valid.'
                ]);
            }

            // Konvensi sama dengan transaksi perpindahan dana:
            // arah = hutang, debitur = peminjam, kreditur = pemberi pinjaman.
            Debt::create([
                'family_id' => $familyId,
                'transaction_id' => null,
                'arah' => 'hutang',
                'pihak_nama' => null,
                'pihak_user_id' => null,
                'is_saldo_awal' => true,
                'debitur' => $debiturId,
                'kreditur' => $krediturId,
                'amount' => (int) $data['amount'],
                'date' => $data['date'],
                'due_date' => $data['due_date'] ?? null,
                'status' => 'belum_lunas',
                'deskripsi' => $deskripsi ?: 'Saldo awal hutang antar anggota keluarga'
            ]);

            return redirect()
                ->route('debt.index')
                ->with('success', 'Saldo awal berhasil disimpan.');
        }

        $validUser = User::where('family_id', (string) $familyId)
            ->where('id', (int) $data['user_id'])
            ->exists();

        if (!$validUser)
        {
            throw ValidationException::withMessages([
                'user_id' => 'Anggota keluarga tidak valid.'
            ]);
        }

        $pihakNama = trim(preg_replace('/\s+/u', ' ', $data['pihak_nama']));

        if ($pihakNama === '')
        {
            throw ValidationException::withMessages([
                'pihak_nama' => 'Nama pihak wajib diisi.'
            ]);
        }

        $arah = $data['arah'];
        $userId = (int) $data['user_id'];

        Debt::create([
            'family_id' => $familyId,
            'transaction_id' => null,
            'arah' => $arah,
            'pihak_nama' => $pihakNama,
            'pihak_user_id' => null,
            'is_saldo_awal' => true,
            'debitur' => $arah === 'hutang' ? $userId : null,
            'kreditur' => $arah === 'piutang' ? $userId : null,
            'amount' => (int) $data['amount'],
            'date' => $data['date'],
            'due_date' => $data['due_date'] ?? null,
            'status' => 'belum_lunas',
            'deskripsi' => $deskripsi
                ?: ($arah === 'hutang' ? 'Saldo awal hutang' : 'Saldo awal piutang')
        ]);

        return redirect()
            ->route('debt.index')
            ->with('success', 'Saldo awal berhasil disimpan.');
    }

    public function destroyOpening($id)
    {
        $familyId = (int) auth()->user()->family_id;

        $debt = Debt::where('id', $id)
            ->where('family_id', $familyId)
            ->where('is_saldo_awal', true)
            ->first();

        if (!$debt)
        {
            abort(404);
        }

        if ($debt->payments()->exists())
        {
            return redirect()
                ->route('debt.index')
                ->with(
                    'error',
                    'Saldo awal yang sudah memiliki riwayat pembayaran tidak dapat dihapus.'
                );
        }

        $debt->delete();

        return redirect()
            ->route('debt.index')
            ->with('success', 'Saldo awal berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function remainingAmount(Debt $debt)
    {
        $paid = $debt->payments->sum('amount');

        return max(
            0,
            (int) $debt->amount - (int) $paid
        );
    }

    private function resolvePartyName(Debt $debt, $usersById)
    {
        if (!empty($debt->pihak_nama))
        {
            return trim($debt->pihak_nama);
        }

        foreach (['pihak_user_id', 'debitur', 'kreditur'] as $field)
        {
            if ($debt->{$field})
            {
                $user = $usersById->get($debt->{$field});

                return $user ? $user->nama : 'Anggota keluarga';
            }
        }

        return 'Pihak terkait';
    }

    private function groupKey(Debt $debt, $usersById)
    {
        // Antar keluarga: satu kelompok per pasangan debitur -> kreditur,
        // apa pun nilai arah-nya, supaya saldo awal dan transaksi menyatu.
        if ($debt->debitur && $debt->kreditur)
        {
            return 'int|' . $debt->debitur . '|' . $debt->kreditur;
        }

        $name = $this->resolvePartyName($debt, $usersById);

        $normalized = mb_strtolower(
            trim(preg_replace('/\s+/u', ' ', $name)),
            'UTF-8'
        );

        return $debt->arah . '|ext|' . $normalized;
    }

    private function buildGroup($items, $usersById)
    {
        $first = $items->first();
        $isInternal = $first->debitur && $first->kreditur;

        if ($isInternal)
        {
            $debiturUser = $usersById->get($first->debitur);
            $krediturUser = $usersById->get($first->kreditur);

            $name = ($debiturUser ? $debiturUser->nama : 'Debitur')
                . ' → '
                . ($krediturUser ? $krediturUser->nama : 'Kreditur');
        }
        else
        {
            $name = $this->resolvePartyName($first, $usersById);
        }

        $rows = $items->map(function ($debt) use ($usersById, $isInternal)
        {
            $paid = (int) $debt->payments->sum('amount');
            $remaining = max(0, (int) $debt->amount - $paid);

            $memberId = $debt->debitur ?: $debt->kreditur;
            $member = null;

            if (!$isInternal && $memberId && $usersById->get($memberId))
            {
                $member = $usersById->get($memberId)->nama;
            }

            return [
                'id' => $debt->id,
                'date_label' => $debt->date ? $debt->date->format('d M Y') : '-',
                'due_label' => $debt->due_date ? $debt->due_date->format('d M Y') : null,
                'amount' => (int) $debt->amount,
                'paid' => $paid,
                'remaining' => $remaining,
                'is_lunas' => $remaining <= 0,
                'is_saldo_awal' => (bool) $debt->is_saldo_awal,
                'can_delete' => (bool) $debt->is_saldo_awal && $debt->payments->isEmpty(),
                'description' => $debt->deskripsi,
                'member' => $member
            ];
        })->values();

        $total = (int) $rows->sum('amount');
        $paid = (int) $rows->sum('paid');
        $remaining = (int) $rows->sum('remaining');

        $latestDate = $items
            ->map(function ($debt)
            {
                return $debt->date ? $debt->date->format('Y-m-d') : '';
            })
            ->max();

        return [
            'arah' => $isInternal ? 'internal' : $first->arah,
            'label' => $isInternal ? 'Antar keluarga' : ucfirst($first->arah),
            'name' => $name,
            'is_internal' => (bool) $isInternal,
            'total' => $total,
            'paid' => $paid,
            'remaining' => $remaining,
            'is_lunas' => $remaining <= 0,
            'count' => $rows->count(),
            'has_saldo_awal' => $rows->contains('is_saldo_awal', true),
            'latest_date' => (string) $latestDate,
            'rows' => $rows
        ];
    }
}