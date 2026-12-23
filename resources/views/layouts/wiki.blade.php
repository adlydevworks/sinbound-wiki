<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SINBOUND WIKI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sb-bg: #0c0e11;
            --sb-surface: #14181f;
            --sb-border: #262e3a;
        }
        body { background-color: var(--sb-bg); color: #eef2f6; }
        .sb-nav { background: #0f1115; border-bottom: 1px solid #1f242d; }
        .sb-nav .nav-link { color: #cbd5e1; position: relative; padding-bottom: .5rem; }
        .sb-nav .nav-link.active, .sb-nav .nav-link:hover { color: #fff; }
        .sb-nav .nav-link.active::after {
            content: ""; position: absolute; left: 0; right: 0; bottom: 0;
            height: 2px; background: #fff;
        }
        .sb-card { background: var(--sb-surface); border: 1px solid var(--sb-border); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sb-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('wiki.home') }}">
            SINBOUND <span class="fw-normal text-secondary">WIKI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sbNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="sbNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('wiki.home') ? 'active' : '' }}" href="{{ route('wiki.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('wiki.timeline') ? 'active' : '' }}" href="{{ route('wiki.timeline') }}">Lore &amp; History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('category') === 'characters' ? 'active' : '' }}" href="{{ route('wiki.index', ['category' => 'characters']) }}">Characters</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('category') === 'demons-contracts' ? 'active' : '' }}" href="{{ route('wiki.index', ['category' => 'demons-contracts']) }}">The Seven Demons</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('category') === 'factions-concepts' ? 'active' : '' }}" href="{{ route('wiki.index', ['category' => 'factions-concepts']) }}">Case Files</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('wiki.index') && !request('category') ? 'active' : '' }}" href="{{ route('wiki.index') }}">Wiki Database</a>
                </li>
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('admin.entries.index') }}">Admin</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <button class="btn btn-link text-light p-0" data-bs-toggle="collapse" data-bs-target="#navSearch" aria-label="Search">
                <i class="bi bi-search fs-5"></i>
            </button>
        </div>
    </div>
</nav>

<div class="collapse border-bottom border-secondary-subtle bg-dark" id="navSearch">
    <div class="container py-2">
        <form action="{{ route('wiki.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari karakter, Demon, kontrak, atau lokasi segel...">
            <button class="btn btn-sm btn-light text-dark fw-semibold">Cari</button>
        </form>
    </div>
</div>

@hasSection('fullbleed')
    @yield('fullbleed')
@else
    <main class="container py-4">
        @yield('content')
    </main>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>