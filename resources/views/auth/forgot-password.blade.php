@extends('layouts.wiki')
@section('title', 'Lupa Password — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-1">Lupa Password</h1>
            <p class="text-secondary small mb-4">
                Masukkan email akun lo. Kalau terdaftar, link reset password bakal dikirim ke sana.
            </p>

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

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">Kirim Link Reset</button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection