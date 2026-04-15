<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Immobilier extends Model
{
    protected $fillable = [
        'user_id',
        'asset_type',
        'transaction_type',
        'city',
        'budget',
        'surface',
        'criterias',
        'desc',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
