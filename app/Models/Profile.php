<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'avatar_url',
        'company_name',
        'headline',
        'location',
        'hourly_rate',
        'portfolio_url',
        'rating_avg',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}