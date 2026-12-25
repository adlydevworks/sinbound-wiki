@extends('layouts.wiki')
@section('title', 'Admin Lore — Sinbound Wiki')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">Kelola Entri Lore</h1>
    <a href="{{ route('admin.entries.create') }}" class="btn btn-danger btn-sm">+ Tambah Entri</a>
</div>

<div class="card sb-card">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                    <tr>
                        <td>
                            <a href="{{ route('wiki.show', $entry->slug) }}" class="text-light text-decoration-none fw-semibold">
                                {{ $entry->title }}
                            </a>
                        </td>
                        <td>{{ $entry->category->name ?? '-' }}</td>
                        <td><span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.entries.edit', $entry) }}" class="btn btn-sm btn-outline-light">Edit</a>
                            <form action="{{ route('admin.entries.destroy', $entry) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus entri ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada entri.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $entries->links('pagination::bootstrap-5') }}</div>
@endsection