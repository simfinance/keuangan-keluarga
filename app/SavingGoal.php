<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavingGoal extends Model
{
    protected $table = 'saving_goals';

    protected $fillable = [
        'family_id',
        'nama',
        'amount',
        'target_date',
        'status',
    ];

    protected $casts = [
        'family_id' => 'integer',
        'amount' => 'integer',
        'target_date' => 'date',
        'status' => 'boolean',
    ];

    public function savingGoalTransactions()
    {
        return $this->hasMany(SavingGoalTransaction::class, 'saving_goal_id');
    }

    public function transactions()
    {
        return $this->belongsToMany(
            Transaction::class,
            'saving_goal_transactions',
            'saving_goal_id',
            'transaction_id'
        )->withTimestamps();
    }

    public function getRealizedAmountAttribute()
    {
        return (int) $this->transactions()->sum('transactions.amount');
    }
}
