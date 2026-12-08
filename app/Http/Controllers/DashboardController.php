<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $familyId = (int) auth()->user()->family_id;
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth()->toDateString();
        $monthEnd = $today->copy()->endOfMonth()->toDateString();
        $wallets = DB::table('wallets')
            ->where('family_id', $familyId)
            ->orderBy('nama')
            ->get();
        $walletIds = $wallets->pluck('id');
        $transactions = DB::table('transactions')
            ->where('family_id', $familyId);
        $incomeTypes = ['income', 'pemasukan'];
        $expenseTypes = ['expense', 'pengeluaran', 'outcome'];
        $transferTypes = ['wallet_transfer'];
        $saldoAwal = (int) $wallets->sum('saldo_awal');
        $pemasukanBulan = (int) (clone $transactions)->whereIn('type', $incomeTypes)->whereBetween('date', [$monthStart, $monthEnd])->sum('amount');
        $pengeluaranBulan = (int) (clone $transactions)->whereIn('type', $expenseTypes)->whereBetween('date', [$monthStart, $monthEnd])->sum('amount');
        $saldoBersihBulan = $pemasukanBulan - $pengeluaranBulan;
        $totalSaldo = $this->hitungTotalSaldo($familyId, $today);
        $saldoAnggota = $this->hitungSaldoAnggota($familyId, $today);
        $jumlahDompet = $wallets->count();
        $transaksiBulan = (int) (clone $transactions)->whereBetween('date', [$monthStart, $monthEnd])->count();

        $transaksiTerbaru = DB::table('transactions')
            ->leftJoin('wallets', function ($join) use ($familyId) {
                $join->on('transactions.wallet_id', '=', 'wallets.id')
                    ->where('wallets.family_id', '=', $familyId);
            })
            ->leftJoin('categories', function ($join) use ($familyId) {
                $join->on('transactions.category_id', '=', 'categories.id')
                    ->where('categories.family_id', '=', $familyId);
            })
            ->where('transactions.family_id', $familyId)
            ->select(
                'transactions.id',
                'transactions.type',
                'transactions.amount',
                'transactions.date',
                'transactions.notes',
                'transactions.destination_wallet_id',
                'wallets.nama as wallet_nama',
                'categories.nama as kategori_nama'
            )
            ->orderBy('transactions.date', 'desc')
            ->orderBy('transactions.id', 'desc')
            ->limit(6)
            ->get();

        $walletSummary = $wallets->map(function ($wallet) use ($familyId, $incomeTypes, $expenseTypes) {
            $income = (int) DB::table('transactions')->where('family_id', $familyId)->where('wallet_id', $wallet->id)->whereIn('type', $incomeTypes)->sum('amount');
            $expense = (int) DB::table('transactions')->where('family_id', $familyId)->where('wallet_id', $wallet->id)->whereIn('type', $expenseTypes)->sum('amount');
            $transferOut = (int) DB::table('transactions')->where('family_id', $familyId)->where('wallet_id', $wallet->id)->where('type', 'wallet_transfer')->sum('amount');
            $transferIn = (int) DB::table('transactions')->where('family_id', $familyId)->where('destination_wallet_id', $wallet->id)->where('type', 'wallet_transfer')->sum('amount');
            $wallet->saldo_dashboard = (int) $wallet->saldo_awal + $income - $expense - $transferOut + $transferIn;
            return $wallet;
        });

        $arusKas = [];
        for ($i = 5; $i >= 0; $i--) {
            $period = $today->copy()->startOfMonth()->subMonths($i);
            $start = $period->copy()->startOfMonth()->toDateString();
            $end = $period->copy()->endOfMonth()->toDateString();
            $arusKas[] = [
                'label' => $period->locale('id')->translatedFormat('M'),
                'income' => (int) (clone $transactions)->whereIn('type', $incomeTypes)->whereBetween('date', [$start, $end])->sum('amount'),
                'expense' => (int) (clone $transactions)->whereIn('type', $expenseTypes)->whereBetween('date', [$start, $end])->sum('amount'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Pengeluaran bulan ini per kategori (semua transaksi expense)
        |--------------------------------------------------------------------------
        */

        $expenseCategories = DB::table('transactions as t')
            ->leftJoin('categories as c', function ($join) use ($familyId) {
                $join->on('c.id', '=', 't.category_id')
                    ->where('c.family_id', '=', $familyId);
            })
            ->where('t.family_id', $familyId)
            ->whereIn('t.type', $expenseTypes)
            ->whereBetween('t.date', [$monthStart, $monthEnd])
            ->groupBy('t.category_id', 'c.nama')
            ->select(
                't.category_id',
                DB::raw("COALESCE(c.nama, 'Tanpa kategori') as nama"),
                DB::raw('SUM(t.amount) as total')
            )
            ->orderByDesc('total')
            ->get();

        $totalPengeluaranKategori = (int) $expenseCategories->sum('total');

        // 5 kategori teratas + "Lainnya". Warna mengikuti urutan tetap (sudah divalidasi untuk tema gelap).
        $piePalette = ['#3987e5', '#d95926', '#199e70', '#c98500', '#d55181'];
        $pieOtherColor = '#7d8da1';
        $kategoriChart = collect();

        foreach ($expenseCategories->take(5)->values() as $index => $row) {
            $kategoriChart->push([
                'nama' => $row->nama,
                'total' => (int) $row->total,
                'percent' => $totalPengeluaranKategori > 0
                    ? round($row->total / $totalPengeluaranKategori * 100, 1)
                    : 0,
                'color' => $piePalette[$index],
                'note' => null,
            ]);
        }

        $restCategories = $expenseCategories->slice(5);

        if ($restCategories->isNotEmpty()) {
            $restTotal = (int) $restCategories->sum('total');

            $kategoriChart->push([
                'nama' => 'Lainnya',
                'total' => $restTotal,
                'percent' => $totalPengeluaranKategori > 0
                    ? round($restTotal / $totalPengeluaranKategori * 100, 1)
                    : 0,
                'color' => $pieOtherColor,
                'note' => $restCategories->count() . ' kategori',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Sisa anggaran vs pengeluaran aktual (bulan berjalan)
        |--------------------------------------------------------------------------
        | Anggaran = semua rencana pengeluaran aktif dengan periode bulan ini,
        | dijumlahkan per kategori. Aktual = transaksi expense bulan ini.
        */

        $anggaran = null;

        if (Schema::hasTable('outcome_plans') && Schema::hasTable('outcome_plan_items')) {
            $planRows = DB::table('outcome_plans')
                ->where('family_id', $familyId)
                ->where('status', 1)
                ->whereBetween('periode', [$monthStart, $monthEnd])
                ->get();

            if ($planRows->isNotEmpty()) {
                $budgetItems = DB::table('outcome_plan_items as i')
                    ->join('categories as c', function ($join) use ($familyId) {
                        $join->on('c.id', '=', 'i.category_id')
                            ->where('c.family_id', '=', $familyId);
                    })
                    ->whereIn('i.id_header', $planRows->pluck('id')->all())
                    ->where('i.family_id', $familyId)
                    ->groupBy('i.category_id', 'c.nama')
                    ->select(
                        'i.category_id',
                        'c.nama',
                        DB::raw('SUM(i.amount) as budget'),
                        DB::raw('MAX(i.alert_percentage) as alert_percentage')
                    )
                    ->get();

                $spentMap = $expenseCategories
                    ->filter(function ($row) {
                        return $row->category_id !== null;
                    })
                    ->pluck('total', 'category_id');

                $budgetCategoryIds = $budgetItems->pluck('category_id')->all();

                $budgetRows = $budgetItems->map(function ($item) use ($spentMap) {
                    $budget = (int) $item->budget;
                    $spent = (int) ($spentMap[$item->category_id] ?? 0);
                    $percent = $budget > 0 ? round($spent / $budget * 100, 1) : 0;

                    if ($spent > $budget) {
                        $status = 'over';
                    } elseif ($percent >= (int) $item->alert_percentage) {
                        $status = 'warn';
                    } else {
                        $status = 'ok';
                    }

                    return (object) [
                        'nama' => $item->nama,
                        'budget' => $budget,
                        'spent' => $spent,
                        'remaining' => $budget - $spent,
                        'percent' => $percent,
                        'status' => $status,
                    ];
                })->sortByDesc('percent')->values();

                $unbudgeted = $expenseCategories
                    ->filter(function ($row) use ($budgetCategoryIds) {
                        return $row->category_id === null
                            || !in_array((int) $row->category_id, $budgetCategoryIds);
                    })
                    ->values();

                $totalBudget = (int) $budgetRows->sum('budget');
                $totalSpentBudgeted = (int) $budgetRows->sum('spent');

                $anggaran = (object) [
                    'plan_names' => $planRows->pluck('nama')->implode(', '),
                    'total_budget' => $totalBudget,
                    'total_spent' => $totalSpentBudgeted,
                    'remaining' => $totalBudget - $totalSpentBudgeted,
                    'percent' => $totalBudget > 0
                        ? round($totalSpentBudgeted / $totalBudget * 100, 1)
                        : 0,
                    'rows' => $budgetRows,
                    'unbudgeted' => $unbudgeted,
                    'unbudgeted_total' => (int) $unbudgeted->sum('total'),
                ];
            }
        }

        $savingGoals = collect();
        if (Schema::hasTable('saving_goals')) {
            $savingGoals = DB::table('saving_goals')
                ->where('family_id', $familyId)
                ->where('status', 1)
                ->orderBy('target_date')
                ->limit(3)
                ->get()
                ->map(function ($goal) use ($familyId) {
                    $realized = 0;
                    if (Schema::hasTable('saving_goal_transactions') && Schema::hasTable('transactions')) {
                        $realized = (int) DB::table('saving_goal_transactions')
                            ->join('transactions', 'saving_goal_transactions.transaction_id', '=', 'transactions.id')
                            ->where('saving_goal_transactions.saving_goal_id', $goal->id)
                            ->where('transactions.family_id', $familyId)
                            ->sum('transactions.amount');
                    }
                    $goal->realized_dashboard = $realized;
                    $goal->percentage_dashboard = $goal->amount > 0 ? min(100, (int) round($realized / $goal->amount * 100)) : 0;
                    return $goal;
                });
        }

        return view('dashboard.index', compact(
            'today',
            'totalSaldo',
            'saldoAwal',
            'pemasukanBulan',
            'pengeluaranBulan',
            'saldoBersihBulan',
            'jumlahDompet',
            'transaksiBulan',
            'transaksiTerbaru',
            'walletSummary',
            'arusKas',
            'kategoriChart',
            'totalPengeluaranKategori',
            'anggaran',
            'savingGoals',
            'saldoAnggota'
        ));
    }

        public function balance()
    {
        $familyId = (int) auth()->user()->family_id;
        $today = Carbon::today();
        $total = $this->hitungTotalSaldo($familyId, $today);

        $members = $this->hitungSaldoAnggota($familyId, $today)
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'total' => $member->saldo,
                    'formatted' => $member->formatted,
                ];
            })
            ->values();

        return response()
            ->json([
                'total' => $total,
                'formatted' => 'Rp ' . number_format($total, 0, ',', '.'),
                'members' => $members,
                'updated_at' => now()->format('H:i:s'),
            ])
            ->header('Cache-Control', 'no-store, private');
    }

    private function formatRupiah($value)
    {
        return ($value < 0 ? '−' : '') . 'Rp ' . number_format(abs($value), 0, ',', '.');
    }

    /**
     * Saldo per anggota keluarga, seluruh wallet digabung.
     * Rumus sama dengan getOwnerBalance() di TransactionService:
     * saldo awal pemilik + alokasi kredit - alokasi debit.
     */
    private function hitungSaldoAnggota($familyId, Carbon $today)
    {
        $date = $today->toDateString();

        $users = DB::table('users')
            ->where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get(['id', 'nama', 'username']);

        $walletIds = DB::table('wallets')
            ->where('family_id', $familyId)
            ->pluck('id')
            ->all();

        $ownerTable = (new \App\WalletOwner)->getTable();
        $allocationTable = (new \App\TransactionAllocation)->getTable();

        $saldoAwal = DB::table($ownerTable)
            ->whereIn('wallet_id', $walletIds)
            ->groupBy('user_id')
            ->select('user_id', DB::raw('SUM(saldo_awal) as total'))
            ->pluck('total', 'user_id');

        $sumAllocation = function ($direction, array $types) use ($allocationTable, $familyId, $date) {
            return DB::table($allocationTable . ' as a')
                ->join('transactions as t', 't.id', '=', 'a.transaction_id')
                ->where('t.family_id', $familyId)
                ->where('t.date', '<=', $date)
                ->where('a.direction', $direction)
                ->whereIn('t.type', $types)
                ->groupBy('a.user_id')
                ->select('a.user_id as user_id', DB::raw('SUM(a.amount) as total'))
                ->pluck('total', 'user_id');
        };

        $credit = $sumAllocation('credit', ['income', 'pemasukan', 'ownership_transfer', 'wallet_transfer']);
        $debit = $sumAllocation('debit', ['expense', 'pengeluaran', 'outcome', 'ownership_transfer', 'wallet_transfer']);

        return $users->map(function ($user) use ($saldoAwal, $credit, $debit) {
            $saldo = (int) ($saldoAwal[$user->id] ?? 0)
                + (int) ($credit[$user->id] ?? 0)
                - (int) ($debit[$user->id] ?? 0);

            return (object) [
                'id' => (int) $user->id,
                'nama' => $user->nama ?: $user->username,
                'saldo' => $saldo,
                'formatted' => $this->formatRupiah($saldo),
            ];
        })->values();
    }

    private function hitungTotalSaldo($familyId, Carbon $today)
    {
        $incomeTypes = ['income', 'pemasukan'];
        $expenseTypes = ['expense', 'pengeluaran', 'outcome'];

        $wallets = DB::table('wallets')->where('family_id', $familyId)->get(['id', 'saldo_awal']);
        $walletIds = $wallets->pluck('id');

        $base = function () use ($familyId, $today) {
            return DB::table('transactions')
                ->where('family_id', $familyId)
                ->where('date', '<=', $today->toDateString());
        };

        $saldoAwal = (int) $wallets->sum('saldo_awal');
        $pemasukan = (int) $base()->whereIn('type', $incomeTypes)->sum('amount');
        $pengeluaran = (int) $base()->whereIn('type', $expenseTypes)->sum('amount');
        $transferKeluar = (int) $base()->where('type', 'wallet_transfer')->sum('amount');
        $transferMasuk = (int) $base()->where('type', 'wallet_transfer')
            ->whereNotNull('destination_wallet_id')
            ->whereIn('destination_wallet_id', $walletIds)
            ->sum('amount');

        return $saldoAwal + $pemasukan - $pengeluaran - $transferKeluar + $transferMasuk;
    }
}