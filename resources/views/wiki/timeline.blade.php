@extends('layouts.wiki')
@section('title', 'Timeline — Sinbound Wiki')

@section('content')
<h1 class="h3 fw-bold mb-4">Kronologi SINBOUND</h1>
@foreach($timelines as $era => $items)
    <h2 class="h5 text-warning mt-4 mb-3">{{ $era }}</h2>
    <div class="list-group mb-3">
        @foreach($items as $item)
            <div class="list-group-item wiki-card">
                <div class="d-flex justify-content-between">
                    <strong>{{ $item->title }}</strong>
                    <span class="badge text-bg-dark border">{{ $item->year_label ?? 'WIP' }}</span>
                </div>
                <p class="mb-1 small text-secondary">{{ $item->summary }}</p>
                @if($item->relatedEntry)
                    <a href="{{ route('wiki.show', $item->relatedEntry->slug) }}" class="small">Entri terkait: {{ $item->relatedEntry->title }}</a>
                @endif
            </div>
        @endforeach
    </div>
@endforeach
@endsection