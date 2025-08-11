@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">📝 Exams for Course #{{ $courseId }}</h1>

    @if(count($exams) > 0)
        <div class="row g-4">
            @foreach ($exams as $exam)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Exam #{{ $exam['id'] }}</h5>

                            <img src="http://localhost:5000/uploads/exams/{{ $exam['filename'] }}"
                                alt="Exam Image"
                                class="img-fluid rounded mb-3"
                                style="max-height: 180px; object-fit: cover;">
                                
                            {{-- <button class="btn btn-info btn-sm mt-auto show-scores-btn" data-exam-id="{{ $exam['id'] }}">
                                Show Students & Scores
                            </button> --}}

                            <div class="students-scores mt-3" id="students-scores-{{ $exam['id'] }}" style="display:none;">
                                <!-- Loaded student scores will appear here -->
                                <p>Loading...</p>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center" role="alert">
            No exams uploaded yet.
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('courses.exams.upload', $courseId) }}" class="btn btn-success">
            ➕ Upload New Exam
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.querySelectorAll('.show-scores-btn').forEach(button => {
    button.addEventListener('click', async () => {
        const examId = button.dataset.examId;
        const container = document.getElementById(`students-scores-${examId}`);

        // Toggle display
        if (container.style.display === 'block') {
            container.style.display = 'none';
            return;
        }

        container.style.display = 'block';
        container.innerHTML = '<p>Loading...</p>';

        try {
            const response = await axios.get(`http://127.0.0.1:5000/api/exams/${examId}/students-scores`);
            const data = response.data;

            if (data.length === 0) {
                container.innerHTML = '<p>No students have taken this exam yet.</p>';
                return;
            }

           let html = `<table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Student Email</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>`;

            data.forEach(student => {
                html += `<tr>
                    <td>${student.student_name}</td>
                    <td>${student.score}</td>
                    <td>${student.submitted ? '✅ Submitted' : '❌ Not Submitted'}</td>
                </tr>`;
            });


            html += '</tbody></table>';
            container.innerHTML = html;

            console.log('Student Scores Fetched:', data);
        } catch (error) {
            container.innerHTML = '<p class="text-danger">Failed to load data.</p>';
            console.error(error);
        }
    });
});
</script>
@endsection
