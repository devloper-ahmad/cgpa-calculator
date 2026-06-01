<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'title',
        'credit_hours',
    ];

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}
