@extends('layouts.wiki')
@section('title', 'Register — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-1">Register</h1>
            <p class="text-secondary small mb-4">Akun standar (bukan admin). Membaca wiki tetap bisa tanpa akun.</p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus autocomplete="name">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">Buat Akun</button>
                </div>

                <div class="text-center mt-3 small">
                    <a href="{{ route('login') }}" class="text-secondary text-decoration-none">Sudah punya akun? Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection