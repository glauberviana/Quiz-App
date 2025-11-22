<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    protected $fillable = ['user_id', 'score', 'total_questions', 'time_taken'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}