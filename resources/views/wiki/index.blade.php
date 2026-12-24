@extends('layouts.wiki')
@section('title', 'Wiki Database — SINBOUND WIKI')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Wiki Database</h1>
        <p class="text-secondary small mb-0">Arsip karakter, Demon, kontrak, faksi, dan lokasi segel berdasarkan lore WIP.</p>
    </div>
    <span id="wikiTotalBadge" class="badge text-bg-dark border">{{ $entries->total() }} entri</span>
</div>

<form id="wikiFilterForm" class="row g-2 mb-4" method="GET" action="{{ route('wiki.index') }}">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari Elizabeth, Mia, Defamation, Akihiko...">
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
        <button class="btn btn-light text-dark fw-semibold">Filter</button>
    </div>
</form>

<div id="wikiGrid" class="row g-3">
    @forelse($entries as $entry)
        <div class="col-md-4">
            <a href="{{ route('wiki.show', $entry->slug) }}" class="text-decoration-none">
                <div class="card sb-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge text-bg-dark border">{{ $entry->category->name ?? 'Uncategorized' }}</span>
                            <span class="badge text-bg-warning text-dark">{{ $entry->status_badge }}</span>
                        </div>
                        <h2 class="h6 text-light fw-semibold mb-1">{{ $entry->title }}</h2>
                        @if($entry->subtitle)
                            <div class="small text-secondary mb-2">{{ $entry->subtitle }}</div>
                        @endif
                        <p class="small text-secondary mb-0">{{ $entry->summary }}</p>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="alert sb-card text-secondary mb-0">Tidak ada entri yang cocok dengan filter lo.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $entries->links('pagination::bootstrap-5') }}</div>

<script>
(() => {
    const form = document.getElementById('wikiFilterForm');
    const grid = document.getElementById('wikiGrid');
    const badge = document.getElementById('wikiTotalBadge');
    if (!form || !grid) return;

    let timer = null;
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));

    const runLiveFilter = async () => {
        const params = new URLSearchParams(new FormData(form));
        const url = `{{ route('wiki.search.json') }}?${params.toString()}`;

        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            if (badge) badge.textContent = `${data.total} entri`;
            if (!data.entries.length) {
                grid.innerHTML = `<div class="col-12"><div class="alert sb-card text-secondary mb-0">Tidak ada entri yang cocok.</div></div>`;
                return;
            }

            grid.innerHTML = data.entries.map((e) => `
                <div class="col-md-4">
                    <a href="${esc(e.url)}" class="text-decoration-none">
                        <div class="card sb-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge text-bg-dark border">${esc(e.category_name)}</span>
                                    <span class="badge text-bg-warning text-dark">${esc(e.status_badge)}</span>
                                </div>
                                <h2 class="h6 text-light fw-semibold mb-1">${esc(e.title)}</h2>
                                ${e.subtitle ? `<div class="small text-secondary mb-2">${esc(e.subtitle)}</div>` : ''}
                                <p class="small text-secondary mb-0">${esc(e.summary)}</p>
                            </div>
                        </div>
                    </a>
                </div>
            `).join('');

            history.replaceState(null, '', `?${params.toString()}`);
        } catch (_) {}
    };

    form.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(runLiveFilter, 220);
    });
    form.addEventListener('change', runLiveFilter);
    form.addEventListener('submit', (ev) => {
        ev.preventDefault();
        runLiveFilter();
    });
})();
</script>
@endsection