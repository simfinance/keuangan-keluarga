<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SavingGoalTransaction extends Model
{
    protected $table = 'saving_goal_transactions';

    protected $fillable = [
        'saving_goal_id',
        'transaction_id',
    ];

    protected $casts = [
        'saving_goal_id' => 'integer',
        'transaction_id' => 'integer',
    ];

    public function savingGoal()
    {
        return $this->belongsTo(SavingGoal::class, 'saving_goal_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
