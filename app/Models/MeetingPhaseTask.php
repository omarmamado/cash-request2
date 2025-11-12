<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingPhaseTask extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function meetingPhase()
    {
        return $this->belongsTo(MeetingPhase::class, 'meeting_phase_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
