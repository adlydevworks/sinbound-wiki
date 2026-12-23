@extends('layouts.wiki')
@section('title', 'Sinbound Lore Wiki')

@section('content')
<div class="p-4 p-md-5 mb-4 rounded-3 wiki-card">
    <span class="badge text-bg-danger mb-2">OFFICIAL LORE (WIP)</span>
    <h1 class="display-6 fw-bold">SINBOUND Lore Archive</h1>
    <p class="text-secondary mb-3">Ensiklopedia karakter, Demon, kontrak, lokasi segel Heian, dan relasi antar-tokoh.</p>
    <a href="{{ route('wiki.index') }}" class="btn btn-danger">Jelajahi Ensiklopedia</a>
    <a href="{{ route('wiki.timeline') }}" class="btn btn-outline-secondary ms-2">Lihat Timeline</a>
</div>

<h2 class="h5 mb-3">Kategori</h2>
<div class="row g-3 mb-4">
    @foreach($categories as $cat)
        <div class="col-md-3">
            <a href="{{ route('wiki.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                <div class="card wiki-card h-100">
                    <div class="card-body">
                        <div class="fw-semibold">{{ $cat->name }}</div>
                        <small class="text-secondary">{{ $cat->entries_count }} entri</small>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<h2 class="h5 mb-3">Entri Unggulan</h2>
<div class="row g-3">
    @foreach($featured as $entry)
        <div class="col-md-4">
            <div class="card wiki-card h-100">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2">{{ $entry->category->name }}</span>
                    <span class="badge text-bg-warning text-dark mb-2">{{ $entry->status_badge }}</span>
                    <h3 class="h6"><a href="{{ route('wiki.show', $entry->slug) }}" class="text-decoration-none text-light">{{ $entry->title }}</a></h3>
                    <p class="small text-secondary mb-0">{{ $entry->summary }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection