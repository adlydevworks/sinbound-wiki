@extends('layouts.wiki')
@section('title', 'Konfirmasi Password — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-1">Konfirmasi Password</h1>
            <p class="text-secondary small mb-4">
                Ini area sensitif aplikasi. Masukkan password lo dulu sebelum lanjut.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label small">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-light text-dark fw-semibold">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection