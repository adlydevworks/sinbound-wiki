@extends('layouts.wiki')
@section('title', 'Verifikasi Email — SINBOUND WIKI')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6">
        <div class="card sb-card p-4">
            <h1 class="h5 fw-bold mb-2">Verifikasi Email</h1>
            <p class="text-secondary small mb-3">
                Sebelum lanjut, cek inbox email lo buat klik link verifikasi. Kalau belum masuk, kirim ulang aja di bawah.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success small">
                    Link verifikasi baru sudah dikirim ke alamat email yang dipakai saat daftar.
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-warning text-dark fw-semibold btn-sm">
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 