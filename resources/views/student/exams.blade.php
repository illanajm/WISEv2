@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">📝 My Exams</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Exams List --}}
    @if(count($exams) > 0)
        <div class="row g-5">
            @foreach ($exams as $exam)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title">📘 Exam ID: {{ $exam['exam_id'] }}</h5>
        
                            <img src="http://localhost:5000/uploads/exams/{{ $exam['filename'] }}"
                                alt="Exam Image"
                                class="img-fluid rounded mb-3"
                                style="max-height: 180px; object-fit: cover;">
        
                            @if (!$exam['answered'])
                                <a href="{{ route('student.exams.answerForm', ['examId' => $exam['exam_id']]) }}" class="btn btn-primary mt-auto">
                                    Answer Exam
                                </a>
                            @else
                                <p class="mt-2 text-success fw-bold">✅ Answered</p>
                                <p>Score:
                                    <strong>
                                        {{ $exam['comparison_score'] !== null ? $exam['comparison_score'] . '%' : 'N/A' }}
                                    </strong>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center mt-4" role="alert">
            No exams available for your courses.
        </div>
    @endif
</div>
@endsection
