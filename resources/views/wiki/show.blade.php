@extends('layouts.wiki')
@section('title', $entry->title . ' — SINBOUND WIKI')

@section('content')
<div class="mb-3">
    <a href="{{ route('wiki.index') }}" class="small text-secondary text-decoration-none">← Kembali ke Database</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-2">
            <span class="badge text-bg-dark border">{{ $entry->category->name ?? 'Uncategorized' }}</span>
            <span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span>
        </div>
        <h1 class="fw-bold mb-1">{{ $entry->title }}</h1>
        @if($entry->subtitle)
            <p class="text-secondary">{{ $entry->subtitle }}</p>
        @endif
        @if($entry->summary)
            <p class="lead">{{ $entry->summary }}</p>
        @endif

        <hr class="border-secondary-subtle">

        <div class="card sb-card mb-4">
            <div class="card-body" style="white-space: pre-line;">{{ $entry->body_markdown }}</div>
        </div>

        <h2 class="h5 fw-bold mb-3">Relasi</h2>
        <div class="row g-2">
            @forelse($entry->outgoingRelations as $rel)
                <div class="col-md-6">
                    <div class="card sb-card h-100">
                        <div class="card-body py-3">
                            <div class="small text-warning">{{ $rel->relation_type }} →</div>
                            <a href="{{ route('wiki.show', $rel->target->slug) }}" class="fw-semibold text-light text-decoration-none">
                                {{ $rel->target->title }}
                            </a>
                            @if($rel->notes)
                                <div class="small text-secondary mt-1">{{ $rel->notes }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
            @endforelse

            @forelse($entry->incomingRelations as $rel)
                <div class="col-md-6">
                    <div class="card sb-card h-100">
                        <div class="card-body py-3">
                            <div class="small text-info">← {{ $rel->relation_type }}</div>
                            <a href="{{ route('wiki.show', $rel->source->slug) }}" class="fw-semibold text-light text-decoration-none">
                                {{ $rel->source->title }}
                            </a>
                            @if($rel->notes)
                                <div class="small text-secondary mt-1">{{ $rel->notes }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
            @endforelse

            @if($entry->outgoingRelations->isEmpty() && $entry->incomingRelations->isEmpty())
                <div class="col-12">
                    <div class="text-secondary small">Belum ada relasi tercatat untuk entri ini.</div>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card sb-card">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-secondary border-bottom border-secondary-subtle pb-2">Infobox</h2>

                @if(!empty($entry->aliases))
                    <div class="mb-3">
                        <div class="small text-secondary">Aliases</div>
                        <div class="small">{{ implode(', ', $entry->aliases) }}</div>
                    </div>
                @endif

                @if(!empty($entry->metadata))
                    @foreach($entry->metadata as $key => $val)
                        <div class="d-flex justify-content-between gap-2 border-top border-secondary-subtle py-2 small">
                            <span class="text-secondary text-capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="text-end">{{ is_array($val) ? implode(', ', $val) : $val }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection