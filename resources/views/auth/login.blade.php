@extends('layouts.wiki')
@section('title', 'Login — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-1">Login</h1>
            <p class="text-secondary small mb-4">Opsional untuk pengunjung. Diperlukan untuk akses Admin Lore.</p>

            @if (session('status'))
                <div class="alert alert-success small">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label small text-secondary" for="remember_me">Ingat saya</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-light text-dark fw-semibold">Masuk</button>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 small">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-secondary text-decoration-none">Lupa password?</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-warning text-decoration-none">Daftar akun</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection