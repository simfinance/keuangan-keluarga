<?php

namespace App\Http\Controllers;

use App\IncomePlanItem;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IncomePlanRealizationController extends Controller
{
    /**
     * Menautkan transaksi pemasukan yang sudah ada
     * ke salah satu item Rencana Pemasukan.
     */
    public function attach(Request $request, $itemId)
    {
        $user = auth()->user();
        $familyId = (int) $user->family_id;

        $request->validate([
            'transaction_id' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use (
            $request,
            $itemId,
            $familyId
        ) {
            $item = IncomePlanItem::where('id', $itemId)
                ->where('family_id', $familyId)
                ->whereHas('plan', function ($query) use ($familyId) {
                    $query->where('family_id', $familyId);
                })
                ->lockForUpdate()
                ->first();

            if (!$item) {
                throw ValidationException::withMessages([
                    'income_plan_item' =>
                        'Item rencana pemasukan tidak ditemukan.',
                ]);
            }

            $transaction = Transaction::where(
                'id',
                $request->input('transaction_id')
            )
                ->where('family_id', $familyId)
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                        'Transaksi tidak ditemukan dalam keluarga ini.',
                ]);
            }

            if ($transaction->type !== 'income') {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                        'Hanya transaksi pemasukan yang dapat ditautkan.',
                ]);
            }

            if ($transaction->income_plan_item_id !== null) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                        'Transaksi ini sudah ditautkan ke item rencana lain.',
                ]);
            }

            // Hanya mengubah relasi; tidak membuat transaksi baru.
            $transaction->income_plan_item_id = $item->id;
            $transaction->save();
        });

        return back()->with(
            'success',
            'Transaksi berhasil ditautkan ke rencana pemasukan.'
        );
    }

    /**
     * Melepas tautan tanpa menghapus transaksi aktual.
     */
    public function detach($itemId, $transactionId)
    {
        $familyId = (int) auth()->user()->family_id;

        DB::transaction(function () use (
            $itemId,
            $transactionId,
            $familyId
        ) {
            $item = IncomePlanItem::where('id', $itemId)
                ->where('family_id', $familyId)
                ->whereHas('plan', function ($query) use ($familyId) {
                    $query->where('family_id', $familyId);
                })
                ->lockForUpdate()
                ->first();

            if (!$item) {
                throw ValidationException::withMessages([
                    'income_plan_item' =>
                        'Item rencana pemasukan tidak ditemukan.',
                ]);
            }

            $transaction = Transaction::where('id', $transactionId)
                ->where('family_id', $familyId)
                ->where('income_plan_item_id', $item->id)
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                throw ValidationException::withMessages([
                    'transaction' =>
                        'Transaksi yang ditautkan tidak ditemukan.',
                ]);
            }

            $transaction->income_plan_item_id = null;
            $transaction->save();
        });

        return back()->with(
            'success',
            'Tautan dilepas. Transaksi dan saldo tetap dipertahankan.'
        );
    }
}
