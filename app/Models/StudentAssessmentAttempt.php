<?php

namespace App\Models;

use Database\Factories\StudentAssessmentAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAssessmentAttempt extends Model
{
    /** @use HasFactory<StudentAssessmentAttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'module_slug',
        'pretest_score',
        'posttest_score',
        'pretest_submitted_at',
        'posttest_submitted_at',
        'is_reward_claimed',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'pretest_submitted_at' => 'datetime',
            'posttest_submitted_at' => 'datetime',
            'is_reward_claimed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
