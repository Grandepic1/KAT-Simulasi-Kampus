<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'description',
    'option_a',
    'option_b',
    'effect_a',
    'effect_b',
])]
class CampusEvent extends Model
{
    protected function casts(): array
    {
        return [
            'effect_a' => 'array',
            'effect_b' => 'array',
        ];
    }
}
