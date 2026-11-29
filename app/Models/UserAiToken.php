<?php

namespace App\Models;

use Database\Factories\UserAiTokenFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAiToken extends Model
{
    /** @use HasFactory<UserAiTokenFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_earned',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
