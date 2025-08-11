@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 bg-gradient" style="background: linear-gradient(to right, #667eea, #764ba2);">
    <div class="card shadow-lg border-0 rounded-lg" style="width: 100%; max-width: 400px;">
        <div class="card-header bg-white text-center">
            {{-- <h3 class="fw-bold text-primary">{{ trans('global.login') }}</h3> --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 80px; margin-right: 8px;">

        </div>
        <div class="card-body">
            @if(session()->has('message'))
                <div class="alert alert-info">
                    {{ session()->get('message') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1 text-primary"></i> {{ trans('global.login_email') }}
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required autofocus>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1 text-primary"></i> {{ trans('global.login_password') }}
                    </label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember">{{ trans('global.remember_me') }}</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        {{ trans('global.login') }}
                    </button>
                </div>
            </form>

            <div class="mt-3 text-center">
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="d-block text-decoration-none">
                        {{ trans('global.forgot_password') }}
                    </a>
                @endif

                <a href="{{ route('register') }}" class="d-block text-decoration-none mt-2">
                    {{ trans('global.register') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
