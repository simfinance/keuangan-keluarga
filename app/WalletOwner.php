<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WalletOwner extends Model
{
    protected $table = 'wallet_owners';

    protected $fillable = [
        'wallet_id',
        'user_id',
        'saldo_awal',
        'status'
    ];

    protected $casts = [
        'wallet_id' => 'integer',
        'user_id' => 'integer',
        'saldo_awal' => 'integer',
        'status' => 'boolean'
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Allocations affecting this user's ownership balance in this wallet.
     * Incoming wallet transfers must be matched by destination_wallet_id,
     * not by the transaction's source wallet_id.
     */
    public function allocations()
    {
        $walletId = (int) $this->wallet_id;
        $userId = (int) $this->user_id;

        return TransactionAllocation::where('user_id', $userId)
            ->whereHas('transaction', function ($query) use ($walletId) {
                $query->where(function ($query) use ($walletId) {
                    $query->where('wallet_id', $walletId)
                        ->whereIn('type', [
                            'income',
                            'pemasukan',
                            'expense',
                            'pengeluaran',
                            'outcome',
                            'ownership_transfer',
                            'wallet_transfer'
                        ]);
                })->orWhere(function ($query) use ($walletId) {
                    $query->where('destination_wallet_id', $walletId)
                        ->where('type', 'wallet_transfer');
                });
            });
    }

    public function getSaldoAttribute()
    {
        $walletId = (int) $this->wallet_id;
        $userId = (int) $this->user_id;

        $credit = TransactionAllocation::where('user_id', $userId)
            ->where('direction', 'credit')
            ->whereHas('transaction', function ($query) use ($walletId) {
                $query->where('wallet_id', $walletId)
                    ->whereIn('type', ['income', 'pemasukan', 'ownership_transfer']);
            })
            ->sum('amount');

        $transferIn = TransactionAllocation::where('user_id', $userId)
            ->where('direction', 'credit')
            ->whereHas('transaction', function ($query) use ($walletId) {
                $query->where('destination_wallet_id', $walletId)
                    ->where('type', 'wallet_transfer');
            })
            ->sum('amount');

        $debit = TransactionAllocation::where('user_id', $userId)
            ->where('direction', 'debit')
            ->whereHas('transaction', function ($query) use ($walletId) {
                $query->where('wallet_id', $walletId)
                    ->whereIn('type', [
                        'expense',
                        'pengeluaran',
                        'outcome',
                        'ownership_transfer',
                        'wallet_transfer'
                    ]);
            })
            ->sum('amount');

        return (int) $this->saldo_awal
            + (int) $credit
            + (int) $transferIn
            - (int) $debit;
    }
}
