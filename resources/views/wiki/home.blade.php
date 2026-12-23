@extends('layouts.wiki')
@section('title', 'SINBOUND WIKI — Sin Residue And Hidden Truths')

@section('fullbleed')
<section class="position-relative overflow-hidden" style="min-height: 76vh; background: #0b0d10;">
    <img src="{{ asset('images/sinbound-hero.jpg') }}"
         alt="SINBOUND Investigation Desk"
         class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover opacity-75">
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: linear-gradient(90deg, rgba(10,12,15,.94) 0%, rgba(10,12,15,.72) 52%, rgba(10,12,15,.25) 100%);"></div>

    <div class="container position-relative py-5 d-flex flex-column justify-content-center" style="min-height: 76vh;">
        <div class="col-lg-6">
            <h1 class="display-3 fw-bold lh-1 mb-3">
                Sin Residue<br>And Hidden Truths
            </h1>
            <p class="text-light-emphasis fs-6 mb-4" style="max-width: 46ch;">
                The comprehensive player-maintained wiki database for SINBOUND, the psychological horror murder investigation game.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('wiki.index') }}" class="btn btn-light text-dark fw-semibold px-4 py-2 rounded-1">
                    Explore Lore
                </a>
                <a href="{{ route('wiki.index', ['category' => 'characters']) }}" class="btn btn-outline-light px-4 py-2 rounded-1">
                    Character Database
                </a>
            </div>
            <div class="d-flex gap-2">
                <span class="rounded-circle bg-light d-inline-block" style="width:8px;height:8px;"></span>
                <span class="rounded-circle bg-secondary d-inline-block" style="width:8px;height:8px;"></span>
                <span class="rounded-circle bg-secondary d-inline-block" style="width:8px;height:8px;"></span>
                <span class="rounded-circle bg-secondary d-inline-block" style="width:8px;height:8px;"></span>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Featured Entries</h2>
        <a href="{{ route('wiki.index') }}" class="small text-decoration-none text-secondary">Lihat semua →</a>
    </div>
    <div class="row g-3 mb-5">
        @foreach($featured as $entry)
            <div class="col-md-4">
                <a href="{{ route('wiki.show', $entry->slug) }}" class="text-decoration-none">
                    <div class="card sb-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge text-bg-dark border">{{ $entry->category->name }}</span>
                                <span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span>
                            </div>
                            <h3 class="h6 text-light fw-semibold">{{ $entry->title }}</h3>
                            <p class="small text-secondary mb-0">{{ $entry->summary }}</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="border-top border-secondary-subtle pt-4 text-center">
        <h2 class="h4 fw-bold mb-2">Our Contact</h2>
        <p class="small text-secondary mb-0">SINBOUND Lore Wiki • Archive &amp; Admin managed via Laravel</p>
    </div>
</section>
@endsection