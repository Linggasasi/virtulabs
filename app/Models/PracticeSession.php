<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PracticeSession extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'subject_slug',
        'active_key',
        'status',
        'started_at',
        'practice_completed_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'practice_completed_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aiPracticeUsage(): HasOne
    {
        return $this->hasOne(AiPracticeUsage::class);
    }

    public function aiPracticeAttempts(): HasMany
    {
        return $this->hasMany(AiPracticeAttempt::class);
    }

    public function aiPracticeMessages(): HasMany
    {
        return $this->hasMany(AiPracticeMessage::class);
    }
}
