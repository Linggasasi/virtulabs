<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectVideoSession extends Model
{
    use HasUuids;

    protected $fillable = [
        'subject_slug',
        'active_subject_slug',
        'started_by',
        'status',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'ended_at' => 'datetime',
        ];
    }

    public function starter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'started_by');
    }

    public function roomName(): string
    {
        return 'virtulabs-'.$this->subject_slug.'-'.$this->getKey();
    }
}
