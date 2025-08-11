@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 bg-gradient" style="background: linear-gradient(to right, #667eea, #764ba2);">
    <div class="card shadow-lg border-0 rounded-lg" style="width: 100%; max-width: 450px;">
        <div class="card-header bg-white text-center">
            {{-- <h3 class="fw-bold text-primary">{{ trans('global.register') }}</h3> --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 80px; margin-right: 8px;">

        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                @if(request()->has('team'))
                    <input type="hidden" name="team" id="team" value="{{ request()->query('team') }}">
                @endif

                <!-- Role -->
                <div class="mb-3">
                    <label for="role" class="form-label">
                        <i class="fas fa-user-tag me-1 text-primary"></i> Role
                    </label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="student">Student</option>
                        <option value="instructor">Instructor</option>
                    </select>
                </div>

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-1 text-primary"></i> {{ trans('global.user_name') }}
                    </label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required autofocus>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1 text-primary"></i> {{ trans('global.login_email') }}
                    </label>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1 text-primary"></i> {{ trans('global.login_password') }}
                    </label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror" required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-1 text-primary"></i> {{ trans('global.login_password_confirmation') }}
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" required>
                </div>

                <!-- Submit -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        {{ trans('global.register') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
