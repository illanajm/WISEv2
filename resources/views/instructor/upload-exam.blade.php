@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-center">📤 Upload Exam for: <span class="text-primary">{{ $course['title'] }}</span></h1>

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

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('courses.storeExam', $course['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Exam File Upload --}}
                <div class="mb-3">
                    <label for="exam_image" class="form-label">Select Exam Image</label>
                    <input type="file" class="form-control" name="exam_image" id="exam_image" required>
                </div>

                <button type="submit" class="btn btn-success">Upload Exam</button>
            </form>
        </div>
    </div>
</div>
@endsection
