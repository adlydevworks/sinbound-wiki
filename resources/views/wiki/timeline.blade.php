@extends('layouts.wiki')
@section('title', 'Lore & History — SINBOUND WIKI')

@section('content')
<h1 class="h3 fw-bold mb-4">Lore &amp; History Timeline</h1>

@forelse($timelines as $era => $items)
    <h2 class="h5 text-warning mt-4 mb-3">{{ $era }}</h2>
    <div class="list-group mb-3">
        @foreach($items as $item)
            <div class="list-group-item sb-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <strong>{{ $item->title }}</strong>
                    <span class="badge text-bg-dark border">{{ $item->year_label ?? 'WIP' }}</span>
                </div>
                <p class="mb-1 small text-secondary mt-1">{{ $item->summary }}</p>
                @if($item->relatedEntry)
                    <a href="{{ route('wiki.show', $item->relatedEntry->slug) }}" class="small text-decoration-none">
                        Entri terkait: {{ $item->relatedEntry->title }} →
                    </a>
                @endif
            </div>
        @endforeach
    </div>
@empty
    <div class="alert sb-card text-secondary">Belum ada data timeline.</div>
@endforelse
@endsection