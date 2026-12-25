@extends('layouts.wiki')
@section('title', ($entry->exists ? 'Edit' : 'Tambah') . ' Entri — Sinbound Wiki')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 fw-bold mb-0">{{ $entry->exists ? 'Edit: ' . $entry->title : 'Tambah Entri Lore' }}</h1>
    <a href="{{ route('admin.entries.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $entry->exists ? route('admin.entries.update', $entry) : route('admin.entries.store') }}" class="card sb-card p-4 mb-4">
    @csrf
    @if($entry->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $entry->title) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $entry->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status_badge" class="form-select">
                @foreach(['Canon', 'Draft', 'WIP', 'TBA'] as $st)
                    <option value="{{ $st }}" @selected(old('status_badge', $entry->status_badge ?? 'WIP') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $entry->subtitle) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Aliases (pisah koma)</label>
            <input type="text" name="aliases_text" class="form-control" value="{{ old('aliases_text', is_array($entry->aliases ?? null) ? implode(', ', $entry->aliases) : ($entry->aliases ?? '')) }}">
        </div>
        <div class="col-12">
            <label class="form-label">Summary</label>
            <textarea name="summary" rows="2" class="form-control">{{ old('summary', $entry->summary) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Body Lore (Markdown / Teks)</label>
            <textarea name="body_markdown" rows="7" class="form-control">{{ old('body_markdown', $entry->body_markdown) }}</textarea>
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="featCheck" @checked(old('is_featured', $entry->is_featured))>
                <label class="form-check-label" for="featCheck">Tampilkan di Entri Unggulan (Home)</label>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-danger">{{ $entry->exists ? 'Simpan Perubahan' : 'Buat Entri' }}</button>
    </div>
</form>

@if($entry->exists)
    <div class="card sb-card p-4">
        <h2 class="h6 fw-bold mb-3">Relasi Keluar dari {{ $entry->title }}</h2>
        <form method="POST" action="{{ route('admin.entries.relations.store', $entry) }}" class="row g-2 mb-3">
            @csrf
            <div class="col-md-4">
                <select name="target_entry_id" class="form-select" required>
                    <option value="">Pilih entri tujuan...</option>
                    @foreach(($allEntries ?? collect()) as $target)
                        @continue($target->id === $entry->id)
                        <option value="{{ $target->id }}" @selected(old('target_entry_id') == $target->id)>{{ $target->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="relation_type" class="form-control" value="{{ old('relation_type') }}" placeholder="Contoh: Contracted With" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Catatan singkat (opsional)">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-warning">Tambah</button>
            </div>
        </form>

        <ul class="list-group">
            @forelse($entry->outgoingRelations as $rel)
                <li class="list-group-item sb-card d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-warning">{{ $rel->relation_type }}</span> →
                        <strong>{{ $rel->target->title ?? '-' }}</strong>
                        @if($rel->notes)<small class="text-secondary">({{ $rel->notes }})</small>@endif
                    </div>
                    <form method="POST" action="{{ route('admin.relations.destroy', $rel) }}" onsubmit="return confirm('Hapus relasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </li>
            @empty
                <li class="list-group-item sb-card text-secondary">Belum ada relasi keluar.</li>
            @endforelse
        </ul>
    </div>
@endif
@endsection