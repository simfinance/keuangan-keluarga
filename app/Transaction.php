<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'wallet_id',
        'destination_wallet_id',
        'category_id',
        'type',
        'family_id',
        'amount',
        'date',
        'notes',
        'is_hutang',
        'debitur'
    ];

    protected $casts = [
        'wallet_id' => 'integer',
        'destination_wallet_id' => 'integer',
        'category_id' => 'integer',
        'family_id' => 'integer',
        'amount' => 'integer',
        'date' => 'date',
        'is_hutang' => 'boolean',
        'debitur' => 'integer'
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function destinationWallet()
    {
        return $this->belongsTo(Wallet::class, 'destination_wallet_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function debt()
    {
        return $this->hasOne(Debt::class, 'transaction_id');
    }

    public function debtPayment()
    {
        return $this->hasOne(DebtPayment::class, 'transaction_id');
    }

    public function allocations()
    {
        return $this->hasMany(TransactionAllocation::class);
    }

    public function debitAllocations()
    {
        return $this->allocations()->where('direction', 'debit');
    }

    public function creditAllocations()
    {
        return $this->allocations()->where('direction', 'credit');
    }

    public function incomePlanItem()
    {
        return $this->belongsTo(
            IncomePlanItem::class,
            'income_plan_item_id'
        );
    }
}