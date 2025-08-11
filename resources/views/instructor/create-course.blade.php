@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-center">🎓 Create New Course</h2>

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
            <form method="POST" action="{{ route('create.course') }}" enctype="multipart/form-data">
                @csrf

                {{-- Course Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Course Title</label>
                    <input type="text" class="form-control" name="title" id="title" required>
                </div>

                {{-- Course Description --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="4"></textarea>
                </div>

                {{-- Optional: Course Image --}}
                {{-- 
                <div class="mb-3">
                    <label for="image" class="form-label">Course Image</label>
                    <input type="file" class="form-control" name="image" id="image">
                </div>
                --}}

                <button type="submit" class="btn btn-success">Create Course</button>
            </form>
        </div>
    </div>
</div>
@endsection
