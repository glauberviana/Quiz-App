<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['statement', 'options', 'correct_option'];

    // Converte automaticamente o JSON do banco para Array no PHP e vice-versa
    protected $casts = [
        'options' => 'array',
    ];
}