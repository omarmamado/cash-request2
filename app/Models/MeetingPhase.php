<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingPhase extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function meeting()
    {
        return $this->belongsTo(ProjectMeeting::class, 'meeting_id');
    }

    public function phase()
    {
        return $this->belongsTo(ProjectInquiryPhase::class, 'phase_id');
    }

    public function participants()
    {
        return $this->hasMany(MeetingPhaseParticipant::class, 'meeting_phase_id');
    }
   
    public function tasks()
    {
        return $this->hasMany(MeetingPhaseTask::class, 'meeting_phase_id');
    }
    
}

