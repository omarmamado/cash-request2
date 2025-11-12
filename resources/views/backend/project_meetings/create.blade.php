@extends('layouts.master')

@section('title', 'Add Meeting')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <h2>Add New Meeting</h2>
            <!-- List Meetings -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('project-meetings.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label>Project Inquiry</label>
                                <select name="project_inquiry_id" id="inquiry_add" class="form-control" required>
                                    <option value="">Select Inquiry</option>
                                    @foreach ($inquiries as $inq)
                                        <option value="{{ $inq->id }}">{{ $inq->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Notes</label>
                                <textarea name="notes" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Meeting Date</label>
                                <input type="datetime-local" name="meeting_at" class="form-control" required>
                            </div>

                            <h5>Phases & Participants</h5>
                            <table class="table" id="phases-table">
                                <thead>
                                    <tr>
                                        <th>Phase</th>
                                        <th>Participants</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <button type="button" id="addPhaseBtn" class="btn btn-outline-primary">+ Add Phase</button>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-success">Save Meeting</button>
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
    (function($){
        let phaseIndex = 0;
        const $tbody = $('#phases-table tbody');

        // إضافة صف جديد
        $('#addPhaseBtn').on('click', function () {
            const inquiryId = $('#inquiry_add').val();
            if (!inquiryId) {
                alert('Please select a Project Inquiry first.');
                return;
            }

            // بناء صف مبدئي مع phase select فارغ و participants select فارغ
            const row = $(`
                <tr data-index="${phaseIndex}">
                    <td>
                        <select name="phases[${phaseIndex}]" class="form-control phase-select" required>
                            <option value="">Loading phases...</option>
                        </select>
                    </td>
                    <td>
                        <select name="users[${phaseIndex}][]" class="form-control participants-select" multiple required>
                            <!-- users will be loaded here -->
                        </select>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-phase">Remove</button>
                    </td>
                </tr>
            `);

            $tbody.append(row);

            // جلب المراحل وملئ الـ select الخاص بالـ phase
            loadPhasesForInquiry(inquiryId, row.find('.phase-select'));

            phaseIndex++;
        });

        // لو اختارنا phase في أي صف -> نجيب الـ users المرتبطين بالـ phase
        $(document).on('change', '.phase-select', function () {
            const $select = $(this);
            const phaseId = $select.val();
            const $row = $select.closest('tr');
            const $participants = $row.find('.participants-select');

            // إفراغ المشاركين الحاليين
            $participants.empty();

            if (!phaseId) {
                // لا يوجد phase محدد
                return;
            }

            // طلب AJAX لجلب المستخدمين المرتبطين بالـ phase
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

        // ازالة صف
        $(document).on('click', '.remove-phase', function () {
            $(this).closest('tr').remove();
            reindexPhaseRows();
        });

        // لما الـ inquiry يتغير -> نفضي الجدول ونرجع العداد للبداية
        $('#inquiry_add').on('change', function () {
            $tbody.empty();
            phaseIndex = 0;
        });

        // دالة لجلب المراحل وملئ select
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

        // إعادة ترقيم الحقول بعد حذف صف
        function reindexPhaseRows() {
            phaseIndex = 0;
            $tbody.find('tr').each(function () {
                const $tr = $(this);
                $tr.attr('data-index', phaseIndex);

                // تحدث أسماء الفيلدات
                $tr.find('.phase-select').attr('name', `phases[${phaseIndex}]`);
                const participants = $tr.find('.participants-select');
                participants.attr('name', `users[${phaseIndex}][]`);
                phaseIndex++;
            });
        }

        // فنكشن صغير للهروب من الـ HTML داخل النصوص (أمان)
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
