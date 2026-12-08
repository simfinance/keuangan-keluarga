<?php

namespace App\Http\Controllers;

use App\Category;
use App\Transaction;
use App\User;
use App\Wallet;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $familyId = (int) auth()->user()->family_id;

        $transactions = Transaction::with([
            'wallet',
            'destinationWallet',
            'category',
            'debt'
        ])
            ->where('family_id', $familyId)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(20);

        return view('transaction.index', compact('transactions'));
    }

    public function create()
    {
        $familyId = (int) auth()->user()->family_id;

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get();

        $familyUsers = User::where('family_id', (string) $familyId)
            ->orderBy('nama')
            ->get();

        $categories = Category::where('family_id', $familyId)
            ->orderBy('type')
            ->orderBy('nama')
            ->get();

        return view(
            'transaction.create',
            compact(
                'wallets',
                'familyUsers',
                'categories'
            )
        );
    }

    public function store(
        Request $request,
        TransactionService $transactionService
    )
    {
        $data = $this->prepareData($request);

        $transactionService->create(
            $data,
            $request->user()
        );

        return redirect()
            ->route('transaction.index')
            ->with(
                'success',
                'Transaksi berhasil disimpan.'
            );
    }

    public function edit($id)
    {
        $familyId = (int) auth()->user()->family_id;

        $transaction = Transaction::with([
            'allocations',
            'debt'
        ])
            ->where('id', $id)
            ->where('family_id', $familyId)
            ->firstOrFail();

        $wallets = Wallet::where('family_id', $familyId)
            ->where('status', true)
            ->orderBy('nama')
            ->get();

        $familyUsers = User::where(
            'family_id',
            (string) $familyId
        )
            ->orderBy('nama')
            ->get();

        $categories = Category::where(
            'family_id',
            $familyId
        )
            ->orderBy('type')
            ->orderBy('nama')
            ->get();

        $editData = [
            'id' => $transaction->id,
            'type' => $transaction->type,
            'wallet_id' => $transaction->wallet_id,
            'destination_wallet_id' => $transaction->destination_wallet_id,
            'category_id' => $transaction->category_id,
            'amount' => (int) $transaction->amount,
            'date' => optional($transaction->date)->format('Y-m-d'),
            'notes' => $transaction->notes,

            'allocations' => $transaction->allocations
                ->map(function ($allocation) {
                    return [
                        'user_id' => (int) $allocation->user_id,
                        'direction' => $allocation->direction,
                        'amount' => (int) $allocation->amount,
                        'notes' => $allocation->notes
                    ];
                })
                ->values()
                ->toArray(),

            'debt' => $transaction->debt
                ? [
                    'arah' => $transaction->debt->arah,
                    'debitur' => $transaction->debt->debitur,
                    'kreditur' => $transaction->debt->kreditur,
                    'pihak_nama' => $transaction->debt->pihak_nama,
                    'pihak_user_id' => $transaction->debt->pihak_user_id,
                    'due_date' => $transaction->debt->due_date
                        ? date(
                            'Y-m-d',
                            strtotime($transaction->debt->due_date)
                        )
                        : null,
                    'deskripsi' => $transaction->debt->deskripsi
                ]
                : null
        ];

        return view(
            'transaction.create',
            compact(
                'transaction',
                'wallets',
                'familyUsers',
                'categories',
                'editData'
            )
        );
    }

    public function update(
        Request $request,
        $id,
        TransactionService $transactionService
    )
    {
        $transaction = Transaction::where('id', $id)
            ->where(
                'family_id',
                (int) $request->user()->family_id
            )
            ->firstOrFail();

        $data = $this->prepareData($request);

        $transactionService->update(
            $id,
            $data,
            $request->user()
        );

        return redirect()
            ->route('transaction.index')
            ->with(
                'success',
                'Transaksi berhasil diperbarui.'
            );
    }

    public function destroy(
        Request $request,
        $id,
        TransactionService $transactionService
    )
    {
        $transaction = Transaction::where('id', $id)
            ->where(
                'family_id',
                (int) $request->user()->family_id
            )
            ->firstOrFail();

        try
        {
            $transactionService->delete(
                $id,
                $request->user()
            );
        }
        catch (ValidationException $exception)
        {
            return redirect()
                ->route('transaction.index')
                ->withErrors(
                    $exception->errors()
                );
        }

        return redirect()
            ->route('transaction.index')
            ->with(
                'success',
                'Transaksi berhasil dihapus.'
            );
    }

    private function prepareData(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'wallet_id' => 'required|integer',
            'category_id' => 'required|integer',
            'amount' => 'required|integer|min:1',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'destination_wallet_id' => 'nullable|integer'
        ]);

        $data = $request->only([
            'type',
            'wallet_id',
            'destination_wallet_id',
            'category_id',
            'amount',
            'date',
            'notes'
        ]);

        $data['allocations'] = $request->input(
            'allocations',
            []
        );

        $data['debt'] = $request->input('debt');

        return $data;
    }
}
