<?php

namespace App\Enums;

enum JitsiCallStatus: string
{
    case Ringing = 'ringing';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';
    case Missed = 'missed';
    case Ended = 'ended';
}
