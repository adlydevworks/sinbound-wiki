@extends('layouts.wiki')
@section('title', 'Reset Password — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-1">Reset Password</h1>
            <p class="text-secondary small mb-4">Buat password baru untuk akun lo.</p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label for="email" class="form-label small">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" required autofocus autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small">Password Baru</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-warning text-dark fw-semibold">Simpan Password Baru</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection