@extends('layouts.wiki')
@section('title', 'Ensiklopedia — Sinbound Wiki')

@section('content')
<form class="row g-2 mb-4" method="GET" action="{{ route('wiki.index') }}">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Keyword (Elizabeth, Mia, Defamation...)">
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['Canon', 'Draft', 'WIP', 'TBA'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<div class="row g-3">
    @forelse($entries as $entry)
        <div class="col-md-4">
            <div class="card wiki-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge text-bg-dark border">{{ $entry->category->name }}</span>
                        <span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span>
                    </div>
                    <h2 class="h6"><a href="{{ route('wiki.show', $entry->slug) }}" class="text-decoration-none text-light">{{ $entry->title }}</a></h2>
                    <p class="small text-secondary mb-0">{{ $entry->summary }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Tidak ada entri yang cocok.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $entries->links() }}</div>
@endsection