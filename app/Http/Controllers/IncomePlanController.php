<?php

namespace App\Http\Controllers;

use App\Category;
use App\IncomePlan;
use App\IncomePlanItem;
use App\Transaction;
use App\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IncomePlanController extends Controller
{
    public function index()
    {
        $familyId = (int) auth()->user()->family_id;

        $start = now()->startOfMonth()->toDateString();
        $end = now()->endOfMonth()->toDateString();

        $records = IncomePlan::with([
            'items.category',
            'items.wallet',
            'items.realizations.category',
            'items.realizations.wallet',
        ])
            ->where('family_id', $familyId)
            ->where('status', 1)
            ->whereBetween('periode', [$start, $end])
            ->orderBy('periode')
            ->orderByDesc('id')
            ->get();

        $plans = $records->map(function ($plan) {
            $items = $plan->items->map(function ($item) {
                $realizations = $item->realizations
                    ->sortByDesc('date')
                    ->values();

                $target = (int) $item->amount;

                $realized = (int) $realizations->sum('amount');

                $remaining = $target - $realized;

                $percentage = $target > 0
                    ? round(($realized / $target) * 100, 1)
                    : 0;

                if ($realized <= 0) {
                    $statusLabel = 'Direncanakan';
                } elseif ($realized < $target) {
                    $statusLabel = 'Sebagian terealisasi';
                } elseif ($realized == $target) {
                    $statusLabel = 'Target tercapai';
                } else {
                    $statusLabel = 'Melebihi target';
                }

                $realizationRows = $realizations->map(
                    function ($transaction) {
                        return [
                            'id' => $transaction->id,
                            'date_label' => $transaction->date
                                ? $transaction->date->format('d M Y')
                                : '-',
                            'notes' => $transaction->notes,
                            'amount' => (int) $transaction->amount,
                            'category_name' => optional(
                                $transaction->category
                            )->nama ?: 'Tanpa kategori',
                            'wallet_name' => optional(
                                $transaction->wallet
                            )->nama ?: 'Tanpa dompet',
                        ];
                    }
                );

                return [
                    'id' => $item->id,
                    'description' => $item->deskripsi,
                    'category_name' => optional(
                        $item->category
                    )->nama ?: 'Tanpa kategori',
                    'wallet_name' => optional(
                        $item->wallet
                    )->nama ?: 'Tanpa dompet',
                    'target' => $target,
                    'realized' => $realized,
                    'remaining' => $remaining,
                    'progress' => $percentage,
                    'status_label' => $statusLabel,
                    'realizations' => $realizationRows,
                ];
            });

            $target = (int) $items->sum('target');
            $realized = (int) $items->sum('realized');

            if ($realized <= 0) {
                $statusLabel = 'Direncanakan';
            } elseif ($realized < $target) {
                $statusLabel = 'Sebagian terealisasi';
            } elseif ($realized == $target) {
                $statusLabel = 'Target tercapai';
            } else {
                $statusLabel = 'Melebihi target';
            }

            return [
                'id' => $plan->id,
                'name' => $plan->nama,
                'date_label' => $plan->periode->format('d M Y'),
                'amount' => $target,
                'realized' => $realized,
                'remaining' => $target - $realized,
                'status_label' => $statusLabel,
                'items' => $items,
            ];
        });

        $total = (int) $plans->sum('amount');
        $received = (int) $plans->sum('realized');

        $progress = $total > 0
            ? round(($received / $total) * 100, 1)
            : 0;

        /*
         * Transaksi pemasukan keluarga yang belum ditautkan.
         * Transaksi tetap tercatat seperti biasa di ledger.
         */
        $availableTransactions = Transaction::with([
            'category',
            'wallet',
        ])
            ->where('family_id', $familyId)
            ->where('type', 'income')
            ->whereNull('income_plan_item_id')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('income-plan.index', [
            'plans' => $plans,
            'availableTransactions' => $availableTransactions,
            'summary' => [
                'total' => $total,
                'received' => $received,
                'remaining' => max(0, $total - $received),
                'progress' => $progress,
            ],
        ]);
    }

    public function create()
    {
        $familyId = (int) auth()->user()->family_id;

        $categories = Category::where('family_id', $familyId)
            ->whereIn('type', ['income', 'pemasukan'])
            ->orderBy('nama')
            ->get();

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', 1)
            ->orderBy('nama')
            ->get();

        return view('income-plan.create', compact(
            'categories',
            'wallets'
        ));
    }

    public function store(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'periode' => ['required', 'date'],

            'category_id' => ['required', 'array', 'min:1'],
            'category_id.*' => [
                'required',
                'integer',
                'distinct',
            ],

            'wallet_id' => ['required', 'array', 'min:1'],
            'wallet_id.*' => ['required', 'integer'],

            'amount' => ['required', 'array', 'min:1'],
            'amount.*' => ['required', 'integer', 'min:1'],

            'deskripsi' => ['required', 'array', 'min:1'],
            'deskripsi.*' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        $categoryIds = array_map(
            'intval',
            $validated['category_id']
        );

        $walletIds = array_map(
            'intval',
            $validated['wallet_id']
        );

        $amounts = $validated['amount'];
        $descriptions = $validated['deskripsi'];

        $rowCount = count($categoryIds);

        if (
            count($walletIds) !== $rowCount ||
            count($amounts) !== $rowCount ||
            count($descriptions) !== $rowCount
        ) {
            throw ValidationException::withMessages([
                'items' =>
                    'Data setiap rincian pemasukan harus lengkap.',
            ]);
        }

        $validCategoryCount = Category::where(
            'family_id',
            $familyId
        )
            ->whereIn('type', ['income', 'pemasukan'])
            ->whereIn('id', $categoryIds)
            ->distinct()
            ->count('id');

        if (
            $validCategoryCount !==
            count(array_unique($categoryIds))
        ) {
            throw ValidationException::withMessages([
                'category_id' => 'Kategori pemasukan tidak valid.',
            ]);
        }

        $validWalletCount = Wallet::where(
            'family_id',
            $familyId
        )
            ->where('status', 1)
            ->whereIn('id', $walletIds)
            ->distinct()
            ->count('id');

        if (
            $validWalletCount !==
            count(array_unique($walletIds))
        ) {
            throw ValidationException::withMessages([
                'wallet_id' => 'Wallet aktif tidak valid.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $familyId,
            $categoryIds,
            $walletIds,
            $amounts,
            $descriptions
        ) {
            $plan = IncomePlan::create([
                'family_id' => $familyId,
                'nama' => $validated['name'],
                'periode' => $validated['periode'],
                'status' => 1,
            ]);

            foreach ($categoryIds as $index => $categoryId) {
                IncomePlanItem::create([
                    'id_header' => $plan->id,
                    'category_id' => $categoryId,
                    'family_id' => $familyId,
                    'amount' => (int) $amounts[$index],
                    'wallet_id' => (int) $walletIds[$index],
                    'deskripsi' => $descriptions[$index],
                ]);
            }
        });

        return redirect()
            ->route('income-plan.index')
            ->with(
                'success',
                'Rencana pemasukan berhasil disimpan.'
            );
    }
}
