<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $table = 'debt';

    protected $fillable = [
        'family_id',
        'transaction_id',
        'arah',
        'pihak_nama',
        'pihak_user_id',
        'is_saldo_awal',
        'debitur',
        'kreditur',
        'amount',
        'date',
        'due_date',
        'status',
        'deskripsi'
    ];

    protected $casts = [
        'family_id' => 'integer',
        'transaction_id' => 'integer',
        'pihak_user_id' => 'integer',
        'is_saldo_awal' => 'boolean',
        'debitur' => 'integer',
        'kreditur' => 'integer',
        'amount' => 'integer',
        'date' => 'date',
        'due_date' => 'date'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function payments()
    {
        return $this->hasMany(DebtPayment::class, 'debt_id');
    }

    public function getTotalPaidAttribute()
    {
        return (int) $this->payments()->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        return max(
            0,
            (int) $this->amount - (int) $this->total_paid
        );
    }

    public function isLunas()
    {
        return $this->remaining_amount <= 0;
    }

    public function isBelumLunas()
    {
        return $this->remaining_amount > 0;
    }

    public function isPiutang()
    {
        return $this->arah === 'piutang';
    }

    public function isHutang()
    {
        return $this->arah === 'hutang';
    }

    public function isSaldoAwal()
    {
        return $this->is_saldo_awal === true;
    }
}