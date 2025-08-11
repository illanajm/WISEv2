@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4"></h2>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(count($courses) === 0)
        <div class="alert alert-info">
            You are not enrolled in any courses yet.
        </div>
    @else
        <div class="row">
            @foreach ($courses as $course)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow">
                        <div class="card-body d-flex flex-column">
                            <p class="card-title" style="font: bold">{{ $course['title'] }}</p>
                            <p class="card-text text-truncate" style="max-height: 4.5em; overflow: hidden;">
                                {{ $course['description'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
