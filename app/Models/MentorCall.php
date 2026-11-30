<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorCall extends Model
{
    protected $fillable = [
        'room_code',
        'student_id',
        'mentor_id',
        'student_name',
        'topic',
        'notes',
        'status',
        'offer_sdp',
        'answer_sdp',
        'caller_ice_candidates',
        'callee_ice_candidates',
        'ended_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'caller_ice_candidates' => 'array',
            'callee_ice_candidates' => 'array',
            'ended_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }
}
