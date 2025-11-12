@extends('layouts.master')

@section('title', 'Edit Meeting')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <h2>Edit Meeting</h2>
            <!-- Edit Meeting -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('project-meetings.update', $meeting->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Project Inquiry (readonly) -->
                            <div class="mb-3">
                                <label>Project Inquiry</label>
                                <input type="text" class="form-control"
                                       value="{{ $meeting->inquiry->name }}" readonly>
                                <input type="hidden" id="fixed_inquiry_id" name="project_inquiry_id"
                                       value="{{ $meeting->project_inquiry_id }}">
                            </div>

                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $meeting->title }}">
                            </div>

                            <div class="mb-3">
                                <label>Notes</label>
                                <textarea name="notes" class="form-control">{{ $meeting->notes }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Meeting Date</label>
                                <input type="datetime-local" name="meeting_at"
                                       value="{{ \Carbon\Carbon::parse($meeting->meeting_at)->format('Y-m-d\TH:i') }}"
                                       class="form-control" required>
                            </div>

                            <h5>Phases & Participants</h5>
                            <table class="table" id="phases-table-edit">
                                <thead>
                                    <tr>
                                        <th>Phase</th>
                                        <th>Participants</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($meeting->phases as $index => $phase)
                                        <tr data-index="{{ $index }}">
                                            <td>
                                                <select name="phases[{{ $index }}]" class="form-control phase-select" required>
                                                    <option value="">Select Phase</option>
                                                    @foreach ($meeting->inquiry->phases as $ph)
                                                        <option value="{{ $ph->id }}" {{ $phase->phase_id == $ph->id ? 'selected' : '' }}>
                                                            {{ $ph->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="users[{{ $index }}][]" class="form-control participants-select" multiple required>
                                                    @foreach ($phase->participants as $p)
                                                        <option value="{{ $p->user->id }}" selected>{{ $p->user->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-phase">Remove</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <button type="button" id="addPhaseBtnEdit" class="btn btn-outline-primary">+ Add Phase</button>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-success">Update Meeting</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
<script>
    (function ($) {
        const $tbody = $('#phases-table-edit tbody');

        // Add new Phase row
        $('#addPhaseBtnEdit').on('click', function () {
            const inquiryId = $('#fixed_inquiry_id').val();
            if (!inquiryId) {
                alert('No project inquiry linked!');
                return;
            }

            let phaseIndex = $tbody.find('tr').length;

            const row = $(`
                <tr data-index="${phaseIndex}">
                    <td>
                        <select name="phases[${phaseIndex}]" class="form-control phase-select" required>
                            <option value="">Loading phases...</option>
                        </select>
                    </td>
                    <td>
                        <select name="users[${phaseIndex}][]" class="form-control participants-select" multiple required>
                        </select>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-phase">Remove</button>
                    </td>
                </tr>
            `);

            $tbody.append(row);

            // load phases directly from backend
            loadPhasesForInquiry(inquiryId, row.find('.phase-select'));
        });

        // Load participants when phase changes
        $(document).on('change', '.phase-select', function () {
            const $select = $(this);
            const phaseId = $select.val();
            const $row = $select.closest('tr');
            const $participants = $row.find('.participants-select');

            $participants.empty();

            if (!phaseId) return;

            $.get(`/phases/${phaseId}/users`, function (data) {
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(u => {
                        $participants.append(`<option value="${u.id}">${escapeHtml(u.name)}</option>`);
                    });
                } else {
                    $participants.append('<option disabled>No users found</option>');
                }
            }).fail(function () {
                $participants.append('<option disabled>Error loading users</option>');
            });
        });

        // Remove phase row
        $(document).on('click', '.remove-phase', function () {
            $(this).closest('tr').remove();
            reindexPhaseRows();
        });

        // Load phases for a given inquiry
        function loadPhasesForInquiry(inquiryId, $phaseSelect) {
            $phaseSelect.empty().append('<option value="">Loading phases...</option>');
            $.get(`/project-inquiries/${inquiryId}/phases`, function (data) {
                $phaseSelect.empty().append('<option value="">Select Phase</option>');
                if (Array.isArray(data) && data.length > 0) {
                    data.forEach(p => {
                        $phaseSelect.append(`<option value="${p.id}">${escapeHtml(p.name)}</option>`);
                    });
                } else {
                    $phaseSelect.append('<option disabled>No phases found</option>');
                }
            }).fail(function () {
                $phaseSelect.empty().append('<option disabled>Error loading phases</option>');
            });
        }

        // Reindex after remove
        function reindexPhaseRows() {
            let index = 0;
            $tbody.find('tr').each(function () {
                $(this).attr('data-index', index);
                $(this).find('.phase-select').attr('name', `phases[${index}]`);
                $(this).find('.participants-select').attr('name', `users[${index}][]`);
                index++;
            });
        }

        // Escape HTML (for safe rendering)
        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    })(jQuery);
</script>
@endsection
