@extends('layouts.admin')

@section('content')
<div class="container">
    {{-- <h2 class="mb-4 text-center">📚 Available Courses</h2> --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
   
    <div class="row">
        @forelse ($courses as $course)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="card-title">{{ $course['title'] }}</h5>
                            <p class="card-text">{{ $course['description'] }}</p>
                            <form action="{{ route('course.register', $course['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">Register</button>
                            </form>
                        </div>
                    </div>
                </div>
        @empty
            <div class="alert alert-warning text-center" role="alert">
                No available courses to register.
            </div>
        @endforelse
    </div>
    
</div>
@endsection
