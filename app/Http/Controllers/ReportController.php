<?php

namespace App\Http\Controllers;

use App\Category;
use App\Transaction;
use App\User;
use App\Wallet;
use App\WalletOwner;
use App\TransactionAllocation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $dateFrom = $request->input(
            'date_from',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $dateTo = $request->input(
            'date_to',
            Carbon::now()->format('Y-m-d')
        );

        $baseQuery = Transaction::query()
            ->where('family_id', $familyId)
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo);

        $income = (clone $baseQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expense = (clone $baseQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $walletTransfer = (clone $baseQuery)
            ->where('type', 'wallet_transfer')
            ->sum('amount');

        $ownershipTransfer = (clone $baseQuery)
            ->where('type', 'ownership_transfer')
            ->sum('amount');

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get();

        $totalBalance = $wallets->sum(function ($wallet) {
            return $wallet->saldo;
        });

        /*
         * SALDO AKTUAL PER PEMILIK
         *
         * Perhitungan ini sengaja tidak menggunakan filter tanggal.
         * Yang ingin dilihat adalah posisi saldo aktual saat ini,
         * termasuk saldo awal dan seluruh transaksi sampai sekarang.
         */
        $walletOwnerBalances = collect();

        foreach ($wallets as $wallet)
        {
            $owners = WalletOwner::with('user')
                ->where('wallet_id', $wallet->id)
                ->where('status', true)
                ->orderBy('user_id')
                ->get();

            $ownerRows = $owners->map(function ($owner) use ($wallet, $familyId) {
                $userId = (int) $owner->user_id;

                $incomeCredit = TransactionAllocation::where(
                    'user_id',
                    $userId
                )
                    ->where('direction', 'credit')
                    ->whereHas('transaction', function ($query) use ($wallet, $familyId) {
                        $query->where('family_id', $familyId)
                            ->where('wallet_id', $wallet->id)
                            ->whereIn('type', [
                                'income',
                                'ownership_transfer'
                            ]);
                    })
                    ->sum('amount');

                $transferInCredit = TransactionAllocation::where(
                    'user_id',
                    $userId
                )
                    ->where('direction', 'credit')
                    ->whereHas('transaction', function ($query) use ($wallet, $familyId) {
                        $query->where('family_id', $familyId)
                            ->where('destination_wallet_id', $wallet->id)
                            ->where('type', 'wallet_transfer');
                    })
                    ->sum('amount');

                $debit = TransactionAllocation::where(
                    'user_id',
                    $userId
                )
                    ->where('direction', 'debit')
                    ->whereHas('transaction', function ($query) use ($wallet, $familyId) {
                        $query->where('family_id', $familyId)
                            ->where('wallet_id', $wallet->id)
                            ->whereIn('type', [
                                'expense',
                                'ownership_transfer',
                                'wallet_transfer'
                            ]);
                    })
                    ->sum('amount');

                $saldo = (int) $owner->saldo_awal
                    + (int) $incomeCredit
                    + (int) $transferInCredit
                    - (int) $debit;

                return [
                    'owner' => $owner,
                    'user' => $owner->user,
                    'saldo_awal' => (int) $owner->saldo_awal,
                    'credit' => (int) $incomeCredit + (int) $transferInCredit,
                    'debit' => (int) $debit,
                    'saldo' => $saldo
                ];
            })->values();

            $ownerTotal = $ownerRows->sum('saldo');
            $walletOwnerBalances->push([
                'wallet' => $wallet,
                'saldo' => (int) $wallet->saldo,
                'owners' => $ownerRows,
                'owner_total' => (int) $ownerTotal,
                'difference' => (int) $wallet->saldo - (int) $ownerTotal
            ]);
        }

        $totalOwnerBalance = $walletOwnerBalances->sum('owner_total');
        $totalOwnerDifference = (int) $totalBalance - (int) $totalOwnerBalance;

        $ownerSummary = $walletOwnerBalances
            ->flatMap(function ($walletRow) {
                return $walletRow['owners']->map(function ($ownerRow) use ($walletRow) {
                    return [
                        'user_id' => $ownerRow['user']->id ?? $ownerRow['owner']->user_id,
                        'nama' => $ownerRow['user']->nama ?? 'Pemilik dana',
                        'saldo' => $ownerRow['saldo'],
                        'wallet_nama' => $walletRow['wallet']->nama
                    ];
                });
            })
            ->groupBy('user_id')
            ->map(function ($rows) {
                return [
                    'nama' => $rows->first()['nama'],
                    'saldo' => $rows->sum('saldo')
                ];
            })
            ->sortByDesc('saldo')
            ->values();

        $transactionCount = (clone $baseQuery)->count();

        $recentTransactions = (clone $baseQuery)
            ->with([
                'wallet',
                'destinationWallet',
                'category'
            ])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $categorySummary = (clone $baseQuery)
            ->with('category')
            ->whereIn('type', [
                'income',
                'expense'
            ])
            ->select(
                'category_id',
                'type',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->groupBy(
                'category_id',
                'type'
            )
            ->orderByDesc('total')
            ->get();

        return view('report.index', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'income' => $income,
            'expense' => $expense,
            'walletTransfer' => $walletTransfer,
            'ownershipTransfer' => $ownershipTransfer,
            'totalBalance' => $totalBalance,
            'transactionCount' => $transactionCount,
            'wallets' => $wallets,
            'recentTransactions' => $recentTransactions,
            'categorySummary' => $categorySummary,
            'walletOwnerBalances' => $walletOwnerBalances,
            'totalOwnerBalance' => $totalOwnerBalance,
            'totalOwnerDifference' => $totalOwnerDifference,
            'ownerSummary' => $ownerSummary
        ]);
    }

    public function walletMutation(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $dateFrom = $request->input(
            'date_from',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $dateTo = $request->input(
            'date_to',
            Carbon::now()->format('Y-m-d')
        );

        $walletId = (int) $request->input('wallet_id', 0);

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get();

        $selectedWallet = null;
        $transactions = collect();

        if ($walletId > 0)
        {
            $selectedWallet = Wallet::where('id', $walletId)
                ->where('family_id', $familyId)
                ->first();

            if ($selectedWallet)
            {
                $transactions = Transaction::where('family_id', $familyId)
                    ->where(function ($query) use ($walletId) {

                        $query->where('wallet_id', $walletId)
                            ->orWhere(function ($destinationQuery) use ($walletId) {

                                $destinationQuery
                                    ->where('type', 'wallet_transfer')
                                    ->where(
                                        'destination_wallet_id',
                                        $walletId
                                    );

                            });

                    })
                    ->whereDate('date', '>=', $dateFrom)
                    ->whereDate('date', '<=', $dateTo)
                    ->with([
                        'wallet',
                        'destinationWallet',
                        'category',
                        'allocations.user'
                    ])
                    ->orderByDesc('date')
                    ->orderByDesc('id')
                    ->get();
            }
        }

        $mutation = $transactions->map(function ($transaction) use ($walletId) {

            $incoming = 0;
            $outgoing = 0;
            $neutral = 0;

            if ($transaction->type === 'income')
            {
                $incoming = (int) $transaction->amount;
            }
            elseif ($transaction->type === 'expense')
            {
                $outgoing = (int) $transaction->amount;
            }
            elseif ($transaction->type === 'wallet_transfer')
            {
                if ((int) $transaction->wallet_id === $walletId)
                {
                    $outgoing = (int) $transaction->amount;
                }

                if (
                    (int) $transaction->destination_wallet_id ===
                    $walletId
                )
                {
                    $incoming = (int) $transaction->amount;
                }
            }
            elseif ($transaction->type === 'ownership_transfer')
            {
                $neutral = (int) $transaction->amount;
            }

            $transaction->report_incoming = $incoming;
            $transaction->report_outgoing = $outgoing;
            $transaction->report_neutral = $neutral;
            $transaction->report_net = $incoming - $outgoing;

            return $transaction;
        });

        return view('report.wallet', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'wallets' => $wallets,
            'selectedWallet' => $selectedWallet,
            'transactions' => $mutation
        ]);
    }

    public function globalMutation(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $dateFrom = $request->input(
            'date_from',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $dateTo = $request->input(
            'date_to',
            Carbon::now()->format('Y-m-d')
        );

        $transactions = Transaction::where('family_id', $familyId)
            ->whereDate('date', '>=', $dateFrom)
            ->whereDate('date', '<=', $dateTo)
            ->with([
                'wallet',
                'destinationWallet',
                'category',
                'allocations.user'
            ])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('report.global', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'transactions' => $transactions
        ]);
    }

    public function categorySummary(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $dateFrom = $request->input(
            'date_from',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $dateTo = $request->input(
            'date_to',
            Carbon::now()->format('Y-m-d')
        );

        $categories = Category::where('family_id', $familyId)
            ->whereIn('type', [
                'income',
                'expense'
            ])
            ->orderBy('type')
            ->orderBy('nama')
            ->get();

        $summary = Transaction::where('transactions.family_id', $familyId)
            ->whereDate('transactions.date', '>=', $dateFrom)
            ->whereDate('transactions.date', '<=', $dateTo)
            ->whereIn('transactions.type', [
                'income',
                'expense'
            ])
            ->select(
                'category_id',
                'type',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->groupBy(
                'category_id',
                'type'
            )
            ->get()
            ->keyBy(function ($item) {
                return $item->type . '-' . $item->category_id;
            });

        $incomeSummary = $categories
            ->where('type', 'income')
            ->map(function ($category) use ($summary) {

                $key = 'income-' . $category->id;

                $item = $summary->get($key);

                return [
                    'category' => $category,
                    'total' => $item ? (int) $item->total : 0,
                    'transaction_count' => $item
                        ? (int) $item->transaction_count
                        : 0
                ];
            })
            ->sortByDesc('total')
            ->values();

        $expenseSummary = $categories
            ->where('type', 'expense')
            ->map(function ($category) use ($summary) {

                $key = 'expense-' . $category->id;

                $item = $summary->get($key);

                return [
                    'category' => $category,
                    'total' => $item ? (int) $item->total : 0,
                    'transaction_count' => $item
                        ? (int) $item->transaction_count
                        : 0
                ];
            })
            ->sortByDesc('total')
            ->values();

        return view('report.category', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'incomeSummary' => $incomeSummary,
            'expenseSummary' => $expenseSummary
        ]);
    }
}