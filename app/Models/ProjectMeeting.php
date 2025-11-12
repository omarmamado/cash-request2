<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMeeting extends Model
{
    use HasFactory;
    protected $fillable = ['project_inquiry_id','title','notes','meeting_at','created_by'];

       public function inquiry()
    {
        return $this->belongsTo(ProjectInquiry::class, 'project_inquiry_id');
    }

    public function phases()
    {
        return $this->hasMany(MeetingPhase::class, 'meeting_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tasks()
{
    return $this->hasManyThrough(
        MeetingPhaseTask::class,
        MeetingPhase::class,
        'meeting_id',      
        'meeting_phase_id',
        'id',              
        'id'               
    );

}
   public function participants()
{
    return $this->hasMany(MeetingPhaseParticipant::class, 'meeting_id');
}
}

