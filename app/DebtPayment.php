<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DebtPayment extends Model
{
    protected $table = 'debt_payments';

    protected $fillable = [
        'debt_id',
        'transaction_id',
        'amount',
        'date',
        'notes'
    ];

    protected $casts = [
        'debt_id' => 'integer',
        'transaction_id' => 'integer',
        'amount' => 'integer',
        'date' => 'date'
    ];

    public function debt()
    {
        return $this->belongsTo(Debt::class, 'debt_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}