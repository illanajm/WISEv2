@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">🎓 My Courses</h1>

    @if(count($courses) > 0)
        <div class="row g-4">
            @foreach ($courses as $course)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $course['title'] }}</h5>
                            <p class="card-text text-muted">{{ $course['description'] }}</p>

                            <div class="mt-auto d-flex gap-2 mb-4">
                                <a href="{{ route('courses.exams.upload', $course['id']) }}" class="btn btn-primary btn-sm">
                                    <span class="me-4">➕</span> Create Exam
                                </a>
                                <a href="{{ route('instructor.courses.exams', $course['id']) }}" class="btn btn-outline-secondary btn-sm">
                                    <span class="me-4">📄</span> View Exams
                                </a>
                                <a href="{{ route('courses.students', $course['id']) }}" class="btn btn-success btn-sm">
                                    <span class="me-4">👥</span> Students
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center mt-4" role="alert">
            No courses found.
        </div>
    @endif
</div>
@endsection
