<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransactionAllocation extends Model
{
    protected $table = 'transaction_allocations';

    protected $fillable = [
        'transaction_id',
        'user_id',
        'direction',
        'amount',
        'notes'
    ];

    protected $casts = [
        'transaction_id' => 'integer',
        'user_id' => 'integer',
        'amount' => 'integer'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isDebit()
    {
        return $this->direction === 'debit';
    }

    public function isCredit()
    {
        return $this->direction === 'credit';
    }
}