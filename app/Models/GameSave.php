<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'player_name',
    'major',
    'week',
    'gpa',
    'energy',
    'stress',
    'money',
    'relation',
    'action_points',
    'assignments',
    'achievements',
    'history',
    'is_finished',
    'ending_key',
    'ending_text',
    'final_score',
])]
class GameSave extends Model
{
    protected $table = 'saves';

    protected function casts(): array
    {
        return [
            'gpa' => 'decimal:2',
            'assignments' => 'array',
            'achievements' => 'array',
            'history' => 'array',
            'is_finished' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
