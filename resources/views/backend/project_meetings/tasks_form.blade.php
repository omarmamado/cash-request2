@extends('layouts.master')

@section('title', 'Meeting Tasks')

@section('content')
<div class="container">
    <h3 class="mb-4">Manage Tasks for Meeting: {{ $meeting->title }}</h3>

    <form action="{{ route('project-meetings.tasks.store', $meeting->id) }}" method="POST">
        @csrf

        <div id="tasks-container">
            @forelse ($meeting->tasks as $index => $task)
                <div class="mb-3 task-row d-flex align-items-center">
                    <!-- Select Phase -->
                    <select name="tasks[{{ $index }}][meeting_phase_id]" 
                            class="form-select me-2 phase-select" style="width: 25%;" required>
                        <option value="">-- Select Phase --</option>
                        @foreach ($meeting->phases as $phase)
                            <option value="{{ $phase->id }}" 
                                {{ $phase->id == $task->meeting_phase_id ? 'selected' : '' }}>
                                {{ $phase->phase->name ?? 'Unnamed Phase' }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Task Title -->
                    <input type="text" name="tasks[{{ $index }}][title]" 
                           value="{{ $task->title }}" 
                           class="form-control me-2" style="width: 25%;" placeholder="Task Title" required>

                    <!-- Due Date -->
                    <input type="date" name="tasks[{{ $index }}][due_date]" 
                           value="{{ $task->due_date }}" 
                           class="form-control me-2" style="width: 20%;">

                    <!-- Select Participant -->
                    <select name="tasks[{{ $index }}][assigned_to]" 
                            class="form-select me-2 participant-select" style="width: 20%;">
                        <option value="">-- Select Participant --</option>
                        @if($task->meetingPhase && $task->meetingPhase->participants)
                            @foreach($task->meetingPhase->participants as $participant)
                                @if($participant->user)
                                    <option value="{{ $participant->user->id }}" 
                                        {{ $participant->user->id == $task->assigned_to ? 'selected' : '' }}>
                                        {{ $participant->user->name }}
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>

                    <!-- Hidden Task ID -->
                    <input type="hidden" name="tasks[{{ $index }}][id]" value="{{ $task->id }}">

                    <!-- Delete Button -->
                    <button type="button" class="btn btn-danger remove-task">X</button>
                </div>
            @empty
                {{-- If no tasks exist, start with an empty row --}}
                <div class="mb-3 task-row d-flex align-items-center">
                    <select name="tasks[0][meeting_phase_id]" 
                            class="form-select me-2 phase-select" style="width: 25%;" required>
                        <option value="">-- Select Phase --</option>
                        @foreach ($meeting->phases as $phase)
                            <option value="{{ $phase->id }}">{{ $phase->phase->name ?? 'Unnamed Phase' }}</option>
                        @endforeach
                    </select>

                    <input type="text" name="tasks[0][title]" class="form-control me-2" 
                           style="width: 25%;" placeholder="Task Title" required>

                    <input type="date" name="tasks[0][due_date]" class="form-control me-2" style="width: 20%;">

                    <select name="tasks[0][assigned_to]" class="form-select me-2 participant-select" style="width: 20%;">
                        <option value="">-- Select Participant --</option>
                    </select>

                    <button type="button" class="btn btn-danger remove-task">X</button>
                </div>
            @endforelse
        </div>

        <button type="button" id="add-task" class="mt-2 btn btn-secondary">+ Add Task</button>
        <button type="submit" class="mt-2 btn btn-primary">Save Tasks</button>
    </form>
</div>
@endsection

@section('script')
<script>
    let taskIndex = {{ count($meeting->tasks) ? count($meeting->tasks) : 1 }};

    // ✅ Add new row
    document.getElementById('add-task').addEventListener('click', function () {
        let container = document.getElementById('tasks-container');

        let newRow = document.createElement('div');
        newRow.classList.add('task-row', 'd-flex', 'align-items-center', 'mb-3');

        newRow.innerHTML = `
            <select name="tasks[${taskIndex}][meeting_phase_id]" 
                    class="form-select me-2 phase-select" style="width: 25%;" required>
                <option value="">-- Select Phase --</option>
                @foreach ($meeting->phases as $phase)
                    <option value="{{ $phase->id }}">{{ $phase->phase->name ?? 'Unnamed Phase' }}</option>
                @endforeach
            </select>

            <input type="text" name="tasks[${taskIndex}][title]" class="form-control me-2" 
                   style="width: 25%;" placeholder="Task Title" required>

            <input type="date" name="tasks[${taskIndex}][due_date]" class="form-control me-2" style="width: 20%;">

            <select name="tasks[${taskIndex}][assigned_to]" 
                    class="form-select me-2 participant-select" style="width: 20%;">
                <option value="">-- Select Participant --</option>
            </select>

            <button type="button" class="btn btn-danger remove-task">X</button>
        `;

        container.appendChild(newRow);
        taskIndex++;
    });

    // ✅ Remove row
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-task')) {
            e.target.closest('.task-row').remove();
        }
    });

    // ✅ Load participants dynamically when selecting a phase
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('phase-select')) {
            let phaseId = e.target.value;
            let participantSelect = e.target.closest('.task-row').querySelector('.participant-select');

            if (phaseId) {
                fetch(`/meeting-phases/${phaseId}/participants`)
                    .then(res => res.json())
                    .then(data => {
                        participantSelect.innerHTML = `<option value="">-- Select Participant --</option>`;
                        data.forEach(item => {
                            participantSelect.innerHTML += `<option value="${item.id}">${item.name}</option>`;
                        });
                    })
                    .catch(err => {
                        console.error('Error fetching participants:', err);
                        participantSelect.innerHTML = `<option value="">Error loading</option>`;
                    });
            } else {
                participantSelect.innerHTML = `<option value="">-- Select Participant --</option>`;
            }
        }
    });
</script>
@endsection
