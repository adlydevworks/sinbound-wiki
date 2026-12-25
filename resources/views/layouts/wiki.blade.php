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

        .pagination .page-link {
            background-color: var(--sb-surface);
            border-color: var(--sb-border);
            color: #cbd5e1;
        }
        .pagination .page-link:hover {
            background-color: #1e242e;
            border-color: #3a4658;
            color: #fff;
        }
        .pagination .page-item.active .page-link {
            background-color: #f8f9fa;
            border-color: #f8f9fa;
            color: #0c0e11;
            font-weight: 600;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #0f1217;
            border-color: #1c222b;
            color: #64748b;
        }

        /* Cegah SVG pagination / ikon melar raksasa */
        svg { max-width: 100%; height: auto; }
        .pagination svg,
        main svg,
        .sb-card svg {
            width: 1rem;
            height: 1rem;
        }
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

            {{-- Taruh di sini: Auth opsional (pengunjung tetap bebas baca wiki) --}}
            <div class="d-flex align-items-center gap-2 ms-lg-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-secondary">Register</a>
                    @endif
                @else
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.entries.index') }}" class="btn btn-sm btn-warning text-dark fw-semibold">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Logout</button>
                    </form>
                @endguest
            </div>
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

<div id="sbUpdateBanner" class="alert alert-warning rounded-0 mb-0 py-2 d-none" role="alert">
    <div class="container d-flex justify-content-between align-items-center gap-2">
        <span class="small text-dark fw-semibold">Data lore baru saja di-update dari admin.</span>
        <button type="button" class="btn btn-sm btn-dark" onclick="window.location.reload()">Muat ulang</button>
    </div>
</div>

@if(session('status'))
    <div class="container pt-3">
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

@hasSection('fullbleed')
    @yield('fullbleed')
@else
    <main class="container py-4">
        @yield('content')
    </main>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const banner = document.getElementById('sbUpdateBanner');
    const pulseUrl = "{{ route('wiki.pulse') }}";
    let baseline = null;

    const checkPulse = async () => {
        if (document.hidden) return;
        try {
            const res = await fetch(pulseUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const { latest_updated_at } = await res.json();
            if (!latest_updated_at) return;

            if (baseline === null) {
                baseline = latest_updated_at;
                return;
            }
            if (latest_updated_at !== baseline && banner) {
                banner.classList.remove('d-none');
            }
        } catch (_) {}
    };

    checkPulse();
    setInterval(checkPulse, 15000);
})();
</script>
</body>
</html>