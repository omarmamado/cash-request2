@extends('layouts.master')

@section('title', 'Project Meetings')

@section('breadcrumb-title')
    <h3>Project Meetings</h3>
@endsection

@section('breadcrumb-items')
    <li class="breadcrumb-item">Project</li>
    <li class="breadcrumb-item active">Meetings</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- List Meetings -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Add Meeting Button -->

                        <a href="{{ route('project-meetings.create') }}" class="mb-3 btn btn-primary">
                            <i class="icon-plus"></i> Add Meeting
                        </a>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Inquiry</th>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>Phases & Participants</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($meetings as $index => $meeting)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $meeting->inquiry->name ?? '-' }}</td>
                                            <td>{{ $meeting->title }}</td>
                                            <td>{{ $meeting->meeting_at }}</td>
                                            <td>
                                                @foreach ($meeting->phases as $meetingPhase)
                                                    <div>
                                                        <strong>{{ $meetingPhase->phase ? $meetingPhase->phase->name : 'No Phase' }}</strong>
                                                        :
                                                        @foreach ($meetingPhase->participants as $p)
                                                            <span class="badge bg-info">{{ $p->user->name }}</span>
                                                        @endforeach
                                                    </div>
                                                @endforeach


                                            </td>
                                            <td>
                                                <a href="{{ route('project-meetings.edit', $meeting->id) }}"
                                                    class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('project-meetings.destroy', $meeting->id) }}"
                                                    method="POST" style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Delete meeting?')">Delete</button>
                                                </form>
    <a href="{{ route('project-meetings.tasks', $meeting->id) }}" class="btn btn-sm btn-secondary">
        Manage Tasks
    </a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- End Add Modal -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
