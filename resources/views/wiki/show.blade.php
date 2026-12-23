@extends('layouts.wiki')
@section('title', $entry->title . ' — Sinbound Wiki')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-2">
            <span class="badge text-bg-secondary">{{ $entry->category->name }}</span>
            <span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span>
        </div>
        <h1 class="fw-bold mb-1">{{ $entry->title }}</h1>
        @if($entry->subtitle)<p class="text-secondary">{{ $entry->subtitle }}</p>@endif
        <p class="lead">{{ $entry->summary }}</p>
        <hr>
        <div class="wiki-card p-4 rounded-3 mb-4" style="white-space: pre-line;">{{ $entry->body_markdown }}</div>

        <h2 class="h5 mb-3">Relasi</h2>
        <div class="row g-2">
            @foreach($entry->outgoingRelations as $rel)
                <div class="col-md-6">
                    <div class="p-3 rounded wiki-card">
                        <div class="small text-warning">{{ $rel->relation_type }} →</div>
                        <a href="{{ route('wiki.show', $rel->target->slug) }}" class="fw-semibold text-light text-decoration-none">{{ $rel->target->title }}</a>
                        @if($rel->notes)<div class="small text-secondary">{{ $rel->notes }}</div>@endif
                    </div>
                </div>
            @endforeach
            @foreach($entry->incomingRelations as $rel)
                <div class="col-md-6">
                    <div class="p-3 rounded wiki-card">
                        <div class="small text-info">← {{ $rel->relation_type }}</div>
                        <a href="{{ route('wiki.show', $rel->source->slug) }}" class="fw-semibold text-light text-decoration-none">{{ $rel->source->title }}</a>
                        @if($rel->notes)<div class="small text-secondary">{{ $rel->notes }}</div>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="infobox p-3 rounded-3">
            <h2 class="h6 text-uppercase text-secondary border-bottom pb-2">Infobox</h2>
            @if(!empty($entry->aliases))
                <div class="mb-2">
                    <div class="small text-secondary">Aliases</div>
                    <div>{{ implode(', ', $entry->aliases) }}</div>
                </div>
            @endif
            @if(!empty($entry->metadata))
                @foreach($entry->metadata as $k => $v)
                    <div class="d-flex justify-content-between border-top py-1 small">
                        <span class="text-secondary text-capitalize">{{ str_replace('_', ' ', $k) }}</span>
                        <span class="text-end">{{ is_array($v) ? implode(', ', $v) : $v }}</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection 