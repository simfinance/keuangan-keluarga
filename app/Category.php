<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'family_id',
        'nama',
        'type'
    ];

    protected $casts = [
        'family_id' => 'integer'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}