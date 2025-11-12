<?php

namespace App\Http\Controllers\Meeting;

use DB;
use App\Models\User;
use App\Models\MeetingPhase;
use Illuminate\Http\Request;
use App\Models\ProjectInquiry;
use App\Models\ProjectMeeting;
use App\Models\MeetingPhaseTask;
use App\Models\ProjectInquiryPhase;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\MeetingPhaseParticipant;


class ProjectMeetingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inquiries = ProjectInquiry::with('phases')->get();
        $meetings = ProjectMeeting::with([
            'inquiry',
            'phases.phase',
            'phases.participants.user'
        ])->latest()->get();

        $users = User::all();

        return view('backend.project_meetings.index', compact('inquiries', 'meetings', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $inquiries = ProjectInquiry::with('phases')->get();
        return view('backend.project_meetings.create', compact('inquiries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_inquiry_id' => 'required|exists:project_inquiries,id',
            'title'              => 'required|string|max:255',
            'notes'              => 'nullable|string',
            'meeting_at'         => 'required|date',
            'phases'             => 'required|array|min:1',
            'phases.*'           => 'exists:project_inquiry_phases,id',
            'users'              => 'required|array|min:1',
            'users.*'            => 'array|min:1',
            'users.*.*'          => 'exists:users,id',
        ]);

        DB::transaction(function () use ($request) {
            $meeting = ProjectMeeting::create([
                'project_inquiry_id' => $request->project_inquiry_id,
                'title'              => $request->title,
                'notes'              => $request->notes,
                'meeting_at'         => $request->meeting_at,
                'created_by'         => auth()->id(),
            ]);

            foreach ($request->phases as $index => $phaseId) {
                $meetingPhase = MeetingPhase::create([
                    'meeting_id' => $meeting->id,
                    'phase_id'   => $phaseId,
                ]);

                if (!empty($request->users[$index])) {
                    foreach ($request->users[$index] as $userId) {
                        MeetingPhaseParticipant::create([
                            'meeting_phase_id' => $meetingPhase->id,
                            'user_id'          => $userId,
                            'attended'         => false,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('project-meetings.index')
            ->with('success', 'Meeting created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $meeting = ProjectMeeting::with(['phases.phase', 'phases.participants.user'])->findOrFail($id);
        $inquiries = ProjectInquiry::with('phases')->get();
        $users = User::all();

        return view('backend.project_meetings.edit', compact('meeting', 'inquiries', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'project_inquiry_id' => 'required|exists:project_inquiries,id',
            'title'              => 'required|string|max:255',
            'notes'              => 'nullable|string',
            'meeting_at'         => 'required|date',
            'phases'             => 'required|array|min:1',
            'phases.*'           => 'exists:project_inquiry_phases,id',
            'users'              => 'required|array|min:1',
            'users.*'            => 'array|min:1',
            'users.*.*'          => 'exists:users,id',
        ]);

        DB::transaction(function () use ($request, $id) {
            $meeting = ProjectMeeting::findOrFail($id);

            $meeting->update([
                'project_inquiry_id' => $request->project_inquiry_id,
                'title'              => $request->title,
                'notes'              => $request->notes,
                'meeting_at'         => $request->meeting_at,
            ]);

            // مسح القديم
            $meeting->phases()->delete();

            // إضافة الجديد
            foreach ($request->phases as $index => $phaseId) {
                $meetingPhase = MeetingPhase::create([
                    'meeting_id' => $meeting->id,
                    'phase_id'   => $phaseId,
                ]);

                if (!empty($request->users[$index])) {
                    foreach ($request->users[$index] as $userId) {
                        MeetingPhaseParticipant::create([
                            'meeting_phase_id' => $meetingPhase->id,
                            'user_id'          => $userId,
                            'attended'         => false,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('project-meetings.index')
            ->with('success', 'Meeting updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $meeting = ProjectMeeting::findOrFail($id);
        $meeting->delete();

        return redirect()->route('project-meetings.index')
            ->with('success', 'Meeting deleted successfully!');
    }

    /**
     * Get Phases for an inquiry (AJAX).
     */
    public function getPhases($inquiryId)
    {
        $phases = ProjectInquiryPhase::where('project_inquiry_id', $inquiryId)
            ->select('id', 'name', 'start_date', 'end_date')
            ->get();

        return response()->json($phases);
    }

    /**
     * Get users for a phase (AJAX).
     */
    public function getPhaseUsers($phaseId)
    {
        $users = DB::table('phase_user')
            ->join('users', 'phase_user.user_id', '=', 'users.id')
            ->where('phase_user.phase_id', $phaseId)
            ->select('users.id', 'users.name', 'users.email')
            ->get();

        return response()->json($users);
    }

    //
 public function tasksForm(ProjectMeeting $meeting)
{
    // نجيب phases + participants + users
$meeting->load(['phases.phase', 'phases.participants.user']);

    return view('backend.project_meetings.tasks_form', compact('meeting'));
}
public function getPhaseParticipants($phaseId)
{
    $participants = DB::table('meeting_phase_participants')
        ->join('users', 'users.id', '=', 'meeting_phase_participants.user_id')
        ->where('meeting_phase_participants.meeting_phase_id', $phaseId)
        ->select('users.id', 'users.name')
        ->get();

    return response()->json($participants);
}




// public function storeTasks(Request $request, ProjectMeeting $meeting)
// {
//     $request->validate([
//         'tasks'                        => 'required|array',
//         'tasks.*.meeting_phase_id'     => 'required|exists:meeting_phases,id',
//         'tasks.*.title'                => 'required|string|max:255',
//         'tasks.*.due_date'             => 'nullable|date',
//         'tasks.*.assigned_to'          => 'nullable|exists:users,id',
//     ]);

//  foreach ($request->tasks as $taskData) {
//     Log::info('Saving Task', $taskData);

//     MeetingPhaseTask::create([
//         'meeting_phase_id' => $taskData['meeting_phase_id'],
//         'title'            => $taskData['title'],
//         'due_date'         => $taskData['due_date'] ?? null,
//         'assigned_to'      => $taskData['assigned_to'] ?? null,
//     ]);
// }

// return back()->with('success', 'Tasks saved successfully!');
// }
public function storeTasks(Request $request, ProjectMeeting $meeting)
{
    $request->validate([
        'tasks'                        => 'required|array',
        'tasks.*.meeting_phase_id'     => 'required|exists:meeting_phases,id',
        'tasks.*.title'                => 'required|string|max:255',
        'tasks.*.due_date'             => 'nullable|date',
        'tasks.*.assigned_to'          => 'nullable|exists:users,id',
        'tasks.*.id'                   => 'nullable|exists:meeting_phase_tasks,id',
    ]);

    // 1️⃣ هات IDs اللي جاي من الفورم
    $submittedIds = collect($request->tasks)->pluck('id')->filter()->toArray();

    // 2️⃣ امسح أي Task تخص الاجتماع مش موجودة في الفورم
    $meeting->tasks()
        ->whereNotIn('meeting_phase_tasks.id', $submittedIds) // 👈 حل المشكلة هنا
        ->delete();

    // 3️⃣ عدّل أو أضف Tasks
    foreach ($request->tasks as $taskData) {
        if (!empty($taskData['id'])) {
            $task = MeetingPhaseTask::find($taskData['id']);
            $task->update([
                'meeting_phase_id' => $taskData['meeting_phase_id'],
                'title'            => $taskData['title'],
                'due_date'         => $taskData['due_date'] ?? null,
                'assigned_to'      => $taskData['assigned_to'] ?? null,
            ]);
        } else {
            MeetingPhaseTask::create([
                'meeting_phase_id' => $taskData['meeting_phase_id'],
                'title'            => $taskData['title'],
                'due_date'         => $taskData['due_date'] ?? null,
                'assigned_to'      => $taskData['assigned_to'] ?? null,
            ]);
        }
    }

    return back()->with('success', '✅ Tasks saved successfully!');
}


}

