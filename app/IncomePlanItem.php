<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IncomePlanItem extends Model
{
    protected $table = 'income_plan_items';

    protected $fillable = [
        'id_header',
        'category_id',
        'family_id',
        'amount',
        'wallet_id',
        'deskripsi',
    ];

    protected $casts = [
        'id_header' => 'integer',
        'category_id' => 'integer',
        'family_id' => 'integer',
        'amount' => 'integer',
        'wallet_id' => 'integer',
    ];

    public function plan()
    {
        return $this->belongsTo(
            IncomePlan::class,
            'id_header'
        );
    }

    public function category()
    {
        return $this->belongsTo(
            Category::class,
            'category_id'
        );
    }

    public function wallet()
    {
        return $this->belongsTo(
            Wallet::class,
            'wallet_id'
        );
    }

    public function transactions()
    {
        return $this->hasMany(
            Transaction::class,
            'income_plan_item_id'
        );
    }

    public function realizations()
    {
        return $this->transactions()
            ->where('type', 'income');
    }

    public function getRealizedAmountAttribute()
    {
        return (int) $this->realizations()->sum('amount');
    }

    public function getRemainingAmountAttribute()
    {
        return (int) $this->amount - $this->realized_amount;
    }

    public function getRealizationPercentageAttribute()
    {
        if ((int) $this->amount <= 0) {
            return 0;
        }

        return round(
            ($this->realized_amount / $this->amount) * 100,
            1
        );
    }
}
