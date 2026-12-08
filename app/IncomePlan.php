<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IncomePlan extends Model
{
    protected $table = 'income_plans';

    protected $fillable = [
        'family_id',
        'nama',
        'periode',
        'status',
    ];

    protected $casts = [
        'family_id' => 'integer',
        'periode' => 'date',
        'status' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(
            IncomePlanItem::class,
            'id_header'
        );
    }
}
