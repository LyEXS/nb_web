<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Informatique extends Model
{
    protected $fillable = [
        'user_id',
        'prestation_type',
        'project_name',
        'budget',
        'functionnalities',
        'desc',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
