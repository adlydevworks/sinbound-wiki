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
            --sb-accent: #e2e8f0;
        }
        body {
            background-color: var(--sb-bg);
            color: #eef2f6;
            overflow-x: hidden;
        }

        /* Layer background per tab */
        #sb-bg-glow,
        #sb-bg-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        #sb-bg-glow {
            transition: background 0.9s ease;
            background: var(--sb-glow, radial-gradient(circle at 50% 0%, rgba(148, 163, 184, 0.08), transparent 60%));
        }

        body.theme-home {
            --sb-accent: #facc15;
            --sb-glow: radial-gradient(circle at 50% 10%, rgba(234, 179, 8, 0.14), transparent 55%),
                       radial-gradient(circle at 80% 80%, rgba(148, 163, 184, 0.08), transparent 50%);
        }
        body.theme-timeline {
            --sb-accent: #7dd3fc;
            --sb-glow: radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.13), transparent 55%),
                       radial-gradient(circle at 80% 70%, rgba(99, 102, 241, 0.10), transparent 50%);
        }
        body.theme-characters {
            --sb-accent: #cbd5e1;
            --sb-glow: radial-gradient(circle at 50% 0%, rgba(203, 213, 225, 0.15), transparent 55%);
        }
        body.theme-demons {
            --sb-accent: #f87171;
            --sb-glow: radial-gradient(circle at 50% 100%, rgba(220, 38, 38, 0.22), transparent 60%),
                       radial-gradient(circle at 50% 10%, rgba(127, 29, 29, 0.15), transparent 50%);
        }
        body.theme-cases {
            --sb-accent: #34d399;
            --sb-glow: radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.13), transparent 50%),
                       repeating-linear-gradient(
                           0deg,
                           rgba(16, 185, 129, 0.03) 0px,
                           rgba(16, 185, 129, 0.03) 1px,
                           transparent 1px,
                           transparent 4px
                       );
        }
        body.theme-admin {
            --sb-accent: #f59e0b;
            --sb-glow: radial-gradient(circle at 85% 10%, rgba(245, 158, 11, 0.12), transparent 55%);
        }
        body.theme-default {
            --sb-accent: #94a3b8;
            --sb-glow: radial-gradient(circle at 50% 0%, rgba(148, 163, 184, 0.08), transparent 55%);
        }

        /* Tirai transisi GSAP */
        #sb-transition {
            position: fixed;
            inset: 0;
            z-index: 9999;
            pointer-events: none;
            display: grid;
            grid-template-rows: 1fr 1fr;
            visibility: hidden;
        }
        .sb-curtain {
            background: #07090c;
            transform: scaleY(0);
            transform-origin: top;
            border-bottom: 1px solid color-mix(in srgb, var(--sb-accent) 35%, transparent);
        }
        .sb-curtain:last-child {
            transform-origin: bottom;
            border-bottom: 0;
            border-top: 1px solid color-mix(in srgb, var(--sb-accent) 35%, transparent);
        }
        #sb-transition-label {
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 10000;
            font-size: .78rem;
            letter-spacing: .32em;
            text-transform: uppercase;
            color: var(--sb-accent);
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
        }

        /* Orbit entity interaktif di Home */
        .sb-entity-orbit {
            position: relative;
            width: 100%;
            max-width: 380px;
            height: 340px;
            display: grid;
            place-items: center;
        }
        .sb-entity-ring {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            border: 1px dashed color-mix(in srgb, var(--sb-accent) 35%, transparent);
            pointer-events: none;
        }
        .sb-entity-node {
            position: absolute;
            width: 104px;
            height: 104px;
            border-radius: 18px;
            border: 1px solid rgba(226, 232, 240, 0.22);
            background: rgba(20, 24, 31, 0.9);
            backdrop-filter: blur(6px);
            color: #eef2f6;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            transition: border-color .25s ease, box-shadow .25s ease;
            cursor: pointer;
            will-change: transform;
        }
        .sb-entity-node:hover {
            border-color: var(--sb-accent);
            box-shadow: 0 0 24px color-mix(in srgb, var(--sb-accent) 35%, transparent);
            color: #fff;
        }
        .sb-entity-node .sb-code {
            font-size: .65rem;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #94a3b8;
        }
        .sb-entity-node .sb-label {
            font-size: .78rem;
            font-weight: 600;
        }
        .sb-entity-core {
            position: relative;
            z-index: 2;
            width: 118px;
            height: 118px;
            border-radius: 999px;
            border: 1px solid color-mix(in srgb, var(--sb-accent) 60%, transparent);
            background: radial-gradient(circle, color-mix(in srgb, var(--sb-accent) 20%, transparent), rgba(12, 14, 17, 0.96) 70%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--sb-accent);
            font-size: .72rem;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        /* Konten di atas layer background */
        .sb-nav,
        #navSearch,
        #sbUpdateBanner,
        #sbFlashWrap,
        #sbPageStage {
            position: relative;
            z-index: 1;
        }

        .sb-nav { background: rgba(15, 17, 21, 0.92); backdrop-filter: blur(8px); border-bottom: 1px solid #1f242d; }
        .sb-nav .nav-link { color: #cbd5e1; position: relative; padding-bottom: .5rem; }
        .sb-nav .nav-link.active, .sb-nav .nav-link:hover { color: #fff; }
        .sb-nav .nav-link.active::after {
            content: ""; position: absolute; left: 0; right: 0; bottom: 0;
            height: 2px; background: var(--sb-accent);
        }
        .sb-card { background: rgba(20, 24, 31, 0.92); border: 1px solid var(--sb-border); }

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

        svg { max-width: 100%; height: auto; }
        .pagination svg,
        main svg,
        .sb-card svg {
            width: 1rem;
            height: 1rem;
        }

        /* Overlay greeting GSAP setelah login / register */
        #sb-auth-greeting {
            position: fixed;
            inset: 0;
            z-index: 10050;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at 50% 45%, rgba(250, 204, 21, 0.14), rgba(7, 9, 12, 0.96) 72%);
            backdrop-filter: blur(8px);
            pointer-events: none;
        }
        .sb-auth-greeting-card {
            text-align: center;
            padding: 2rem 2.5rem;
            border-radius: 18px;
            border: 1px solid color-mix(in srgb, var(--sb-accent) 45%, transparent);
            background: rgba(16, 20, 27, 0.92);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.65);
        }
        .sb-auth-kicker {
            font-size: .72rem;
            letter-spacing: .32em;
            text-transform: uppercase;
            color: var(--sb-accent);
            margin-bottom: .5rem;
        }

        /* Toast logout ala pesan email dari kanan layar */
        #sb-mail-toast-wrap {
            position: fixed;
            top: 76px;
            right: 20px;
            z-index: 10060;
            width: min(360px, calc(100vw - 32px));
            pointer-events: none;
        }
        .sb-mail-toast {
            pointer-events: auto;
            border-radius: 14px;
            border: 1px solid rgba(250, 204, 21, 0.35);
            background: rgba(14, 17, 23, 0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.6);
            padding: .95rem 1.05rem;
            transform: translateX(120%);
            opacity: 0;
        }
        .sb-mail-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: rgba(250, 204, 21, 0.14);
            color: var(--sb-accent);
            flex-shrink: 0;
        }

        /* === OWNER LOGIN: HONOR GUARD SALUTE === */
        #sb-owner-salute {
            position: fixed;
            inset: 0;
            z-index: 10070;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 50% 40%, rgba(245, 158, 11, 0.18), rgba(5, 7, 10, 0.98) 72%);
            backdrop-filter: blur(10px);
            overflow: hidden;
            pointer-events: none;
        }
        .sb-owner-title {
            font-size: clamp(2rem, 5vw, 3.6rem);
            font-weight: 800;
            letter-spacing: 0.06em;
            color: #fef3c7;
            text-shadow: 0 0 28px rgba(245, 158, 11, 0.45);
            opacity: 0;
        }
        .sb-owner-kicker {
            font-size: 0.78rem;
            letter-spacing: 0.4em;
            text-transform: uppercase;
            color: #f59e0b;
            margin-bottom: 0.5rem;
            opacity: 0;
        }
        .sb-owner-sub {
            font-size: 0.9rem;
            color: #cbd5e1;
            margin-top: 0.35rem;
            opacity: 0;
        }
        .sb-salute-line {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: clamp(12px, 3vw, 34px);
            margin-top: 2.2rem;
        }
        .sb-soldier {
            width: clamp(54px, 7vw, 82px);
            height: auto;
            color: #e2e8f0;
            filter: drop-shadow(0 8px 18px rgba(0, 0, 0, 0.8));
            opacity: 0;
        }
        .sb-soldier .arm-salute {
            transform-origin: 24px 36px;
        }

        /* === OWNER LOGOUT: SAD FAREWELL === */
        #sb-owner-farewell {
            position: fixed;
            inset: 0;
            z-index: 10080;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 50% 45%, rgba(30, 41, 59, 0.65), rgba(2, 4, 8, 0.98) 72%);
            backdrop-filter: blur(12px) grayscale(1);
            text-align: center;
            padding: 1.5rem;
            opacity: 0;
        }
        .sb-farewell-title {
            font-size: clamp(1.5rem, 3.8vw, 2.5rem);
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.08em;
        }
        .sb-farewell-sub {
            font-size: 0.92rem;
            color: #64748b;
            max-width: 42ch;
            margin-top: 0.5rem;
        }
    </style>
</head>
@php
    $sbTheme = match (true) {
        request()->routeIs('admin.*') => 'theme-admin',
        request()->routeIs('wiki.home') => 'theme-home',
        request()->routeIs('wiki.timeline') => 'theme-timeline',
        request('category') === 'characters' => 'theme-characters',
        request('category') === 'demons-contracts' => 'theme-demons',
        request('category') === 'factions-concepts' => 'theme-cases',
        default => 'theme-default',
    };

    $sbUser = auth()->user();
    $sbIsOwner = $sbUser && $sbUser->is_admin && (
        strtolower($sbUser->email) === 'owner@sinbound.wiki' // <-- ganti sesuai email owner lo
        || str_contains(strtolower($sbUser->name), 'adly')
    );
@endphp
<body class="{{ $sbTheme }}">
<div id="sb-bg-glow" aria-hidden="true"></div>
<canvas id="sb-bg-canvas" aria-hidden="true"></canvas>

<div id="sb-transition" aria-hidden="true">
    <div class="sb-curtain"></div>
    <div class="sb-curtain"></div>
</div>
<div id="sb-transition-label" aria-hidden="true">SINBOUND // ARCHIVE</div>

@if(session('sb_auth_greeting'))
    @if(session('sb_auth_greeting.type') === 'owner')
        <div id="sb-owner-salute" aria-hidden="true">
            <div class="sb-owner-kicker">COMMANDER ARRIVAL // CLEARANCE OMEGA</div>
            <div class="sb-owner-title">{{ session('sb_auth_greeting.title') }}</div>
            <div class="sb-owner-sub">{{ session('sb_auth_greeting.subtitle') }}</div>

            <div class="sb-salute-line">
                @for($i = 0; $i < 5; $i++)
                    <svg class="sb-soldier" viewBox="0 0 64 96" fill="currentColor" aria-hidden="true">
                        <path d="M22 18 C22 10, 42 10, 42 18 Z" />
                        <rect x="20" y="18" width="24" height="4" rx="2" />
                        <circle cx="32" cy="24" r="6" />
                        <path d="M22 32 L42 32 L45 64 L19 64 Z" />
                        <rect x="23" y="64" width="7" height="28" rx="2" />
                        <rect x="34" y="64" width="7" height="28" rx="2" />
                        <rect x="42" y="34" width="6" height="26" rx="3" />
                        <g class="arm-salute">
                            <rect x="16" y="34" width="6" height="24" rx="3" />
                        </g>
                    </svg>
                @endfor
            </div>
        </div>
    @else
        <div id="sb-auth-greeting"
             data-type="{{ session('sb_auth_greeting.type') }}"
             aria-hidden="true">
            <div class="sb-auth-greeting-card">
                <div class="sb-auth-kicker">SINBOUND // {{ strtoupper(session('sb_auth_greeting.type')) }}</div>
                <div class="h2 fw-bold text-light mb-1">{{ session('sb_auth_greeting.title') }}</div>
                <div class="small text-secondary">{{ session('sb_auth_greeting.subtitle') }}</div>
            </div>
        </div>
    @endif
@endif

@if($sbIsOwner)
    <div id="sb-owner-farewell" data-owner-logout="1" aria-hidden="true">
        <div class="sb-owner-kicker" style="color:#64748b; opacity:1;">STANDING DOWN // END OF WATCH</div>
        <div class="sb-farewell-title">The Archive falls silent…</div>
        <div class="sb-farewell-sub">
            All units salute in sorrow as you depart. We will wait for your return, Sir Adly.
        </div>
        <div class="sb-salute-line mt-4">
            @for($i = 0; $i < 3; $i++)
                <svg class="sb-soldier" style="opacity:.45; color:#64748b;" viewBox="0 0 64 96" fill="currentColor" aria-hidden="true">
                    <path d="M22 18 C22 10, 42 10, 42 18 Z" />
                    <rect x="20" y="18" width="24" height="4" rx="2" />
                    <circle cx="32" cy="24" r="6" />
                    <path d="M22 32 L42 32 L45 64 L19 64 Z" />
                    <rect x="23" y="64" width="7" height="28" rx="2" />
                    <rect x="34" y="64" width="7" height="28" rx="2" />
                    <rect x="42" y="34" width="6" height="26" rx="3" />
                    <g class="arm-salute" style="transform: rotate(-118deg);">
                        <rect x="16" y="34" width="6" height="24" rx="3" />
                    </g>
                </svg>
            @endfor
        </div>
    </div>
@endif

<div id="sb-mail-toast-wrap" aria-live="polite" aria-atomic="true">
    <div id="sbLogoutMailToast" class="sb-mail-toast">
        <div class="d-flex align-items-start gap-3">
            <div class="sb-mail-badge">
                <i class="bi bi-envelope-paper-heart fs-5"></i>
            </div>
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="small fw-bold text-light">Sinbound Archive Mail</span>
                    <span class="text-secondary" style="font-size: .7rem;">just now</span>
                </div>
                <div class="text-secondary" style="font-size: .74rem;">From: dispatch@sinbound.wiki</div>
                <div class="small text-warning fw-semibold mt-1">goodbye we will miss you</div>
            </div>
        </div>
    </div>
</div>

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
                            <a class="nav-link text-warning {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.entries.index') }}">Admin</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <button class="btn btn-link text-light p-0" data-bs-toggle="collapse" data-bs-target="#navSearch" aria-label="Search">
                <i class="bi bi-search fs-5"></i>
            </button>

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

<div id="sbFlashWrap">
    @if(session('status'))
        <div class="container pt-3">
            <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>

<div id="sbPageStage">
    @hasSection('fullbleed')
        <div data-fullbleed>
            @yield('fullbleed')
        </div>
    @else
        <main class="container py-4">
            @yield('content')
        </main>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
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
<script>
(() => {
    const canvas = document.getElementById('sb-bg-canvas');
    if (!canvas) return;
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return;

    const ctx = canvas.getContext('2d');
    const presets = {
        'theme-demons':     { color: 'rgba(248, 113, 113, 0.58)', count: 55, speedY: -0.85, drift: 0.48 },
        'theme-timeline':   { color: 'rgba(125, 211, 252, 0.38)', count: 40, speedY: -0.22, drift: 0.20 },
        'theme-cases':      { color: 'rgba(52, 211, 153, 0.34)',  count: 32, speedY: 0.16,  drift: 0.15 },
        'theme-home':       { color: 'rgba(250, 204, 21, 0.38)',  count: 42, speedY: -0.35, drift: 0.24 },
        'theme-admin':      { color: 'rgba(245, 158, 11, 0.30)',  count: 25, speedY: -0.15, drift: 0.16 },
        'theme-characters': { color: 'rgba(226, 232, 240, 0.35)', count: 35, speedY: -0.25, drift: 0.20 },
        'theme-default':    { color: 'rgba(226, 232, 240, 0.30)', count: 30, speedY: -0.20, drift: 0.18 },
    };

    let w = 0, h = 0, particles = [];
    let activePreset = presets['theme-default'];

    const makeParticles = (cfg) => {
        particles = Array.from({ length: cfg.count }, () => ({
            x: Math.random() * w,
            y: Math.random() * h,
            r: Math.random() * 2.2 + 0.6,
            vx: (Math.random() - 0.5) * cfg.drift,
            vy: cfg.speedY * (Math.random() * 0.8 + 0.4),
            a: Math.random() * 0.65 + 0.2
        }));
    };

    const resize = () => {
        w = canvas.width = window.innerWidth;
        h = canvas.height = window.innerHeight;
        makeParticles(activePreset);
    };

    window.sbApplyTheme = (themeName) => {
        const themes = Object.keys(presets);
        document.body.classList.remove(...themes);
        const nextTheme = presets[themeName] ? themeName : 'theme-default';
        document.body.classList.add(nextTheme);
        activePreset = presets[nextTheme];
        makeParticles(activePreset);
    };

    window.addEventListener('resize', resize);
    resize();
    window.sbApplyTheme(document.body.className.split(/\s+/).find(c => c.startsWith('theme-')) || 'theme-default');

    const animate = () => {
        ctx.clearRect(0, 0, w, h);
        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
            if (p.y > h + 10) { p.y = -10; p.x = Math.random() * w; }
            if (p.x < -10) p.x = w + 10;
            if (p.x > w + 10) p.x = -10;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = activePreset.color;
            ctx.globalAlpha = p.a;
            ctx.fill();
        }
        ctx.globalAlpha = 1;
        requestAnimationFrame(animate);
    };
    animate();
})();
</script>
<script>
(() => {
    if (typeof gsap === 'undefined') return;
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return;

    const wrap = document.getElementById('sb-transition');
    const curtains = wrap ? wrap.querySelectorAll('.sb-curtain') : [];
    const label = document.getElementById('sb-transition-label');
    const stage = document.getElementById('sbPageStage');
    let busy = false;

    const enterStage = () => {
        if (!stage) return;
        gsap.fromTo(stage, { opacity: 0, y: 18 }, { opacity: 1, y: 0, duration: 0.45, ease: 'power3.out', clearProps: 'transform' });
        const cards = stage.querySelectorAll('.sb-card');
        if (cards.length) {
            gsap.fromTo(cards, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.4, stagger: 0.04, ease: 'power2.out', clearProps: 'transform' });
        }
    };

    const syncNavbar = (doc, targetUrl) => {
        const nextNav = doc.querySelector('.sb-nav');
        const curNav = document.querySelector('.sb-nav');
        if (nextNav && curNav) curNav.innerHTML = nextNav.innerHTML;

        const collapseEl = document.getElementById('sbNav');
        if (collapseEl && collapseEl.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
        }

        const parsed = new URL(targetUrl, window.location.origin);
        document.querySelectorAll('.sb-nav .nav-link').forEach((a) => {
            const href = a.getAttribute('href');
            if (!href) return;
            const u = new URL(href, window.location.origin);
            const match = u.pathname === parsed.pathname && (u.searchParams.get('category') || null) === (parsed.searchParams.get('category') || null);
            a.classList.toggle('active', match);
        });
    };

    const navigateSmooth = async (url, pushState = true) => {
        if (busy) return;
        busy = true;

        if (label) label.textContent = 'SINBOUND // SHIFTING';
        gsap.set(wrap, { autoAlpha: 1 });
        await gsap.to(curtains, { scaleY: 1, duration: 0.32, ease: 'power3.inOut', stagger: 0.03 });
        if (label) gsap.to(label, { opacity: 1, duration: 0.18 });

        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok || (res.redirected && res.url.includes('/login'))) {
                window.location.href = res.url || url;
                return;
            }
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');

            const nextStage = doc.getElementById('sbPageStage');
            const nextFlash = doc.getElementById('sbFlashWrap');
            if (!nextStage || !stage) {
                window.location.href = url;
                return;
            }

            document.title = doc.title || document.title;
            stage.innerHTML = nextStage.innerHTML;
            const flashWrap = document.getElementById('sbFlashWrap');
            if (flashWrap && nextFlash) flashWrap.innerHTML = nextFlash.innerHTML;

            const nextTheme = Array.from(doc.body.classList).find(c => c.startsWith('theme-')) || 'theme-default';
            if (window.sbApplyTheme) window.sbApplyTheme(nextTheme);
            if (label) label.textContent = 'SINBOUND // ' + nextTheme.replace('theme-', '').toUpperCase();

            syncNavbar(doc, res.url || url);
            if (pushState) window.history.pushState({ sbUrl: res.url || url }, '', res.url || url);
            window.scrollTo({ top: 0, behavior: 'instant' });

            if (label) await gsap.to(label, { opacity: 0, duration: 0.15 });
            await gsap.to(curtains, { scaleY: 0, duration: 0.36, ease: 'power3.inOut', stagger: 0.03 });
            gsap.set(wrap, { autoAlpha: 0 });
            enterStage();
            document.dispatchEvent(new Event('sb:page-loaded'));
        } catch (_) {
            window.location.href = url;
        } finally {
            busy = false;
        }
    };

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || a.target === '_blank' || a.hasAttribute('download')) return;

        const url = new URL(a.href, window.location.origin);
        if (url.origin !== window.location.origin) return;
        if (url.pathname.startsWith('/admin') || url.pathname === '/login' || url.pathname === '/register' || url.pathname === '/logout') return;
        if (url.href === window.location.href) return;

        e.preventDefault();
        navigateSmooth(url.href, true);
    });

    window.addEventListener('popstate', () => {
        if (window.location.pathname.startsWith('/admin')) {
            window.location.reload();
            return;
        }
        navigateSmooth(window.location.href, false);
    });

    enterStage();
})();
</script>
<script>
(() => {
    if (typeof gsap === 'undefined') return;
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. OWNER LOGIN: Pasukan Hormat + "Welcome Sir Adly."
    const ownerSalute = document.getElementById('sb-owner-salute');
    if (ownerSalute) {
        if (reduced) {
            ownerSalute.remove();
        } else {
            const tl = gsap.timeline({ onComplete: () => ownerSalute.remove() });
            tl.to('#sb-owner-salute .sb-soldier', {
                opacity: 1,
                y: -8,
                duration: 0.45,
                stagger: 0.08,
                ease: 'power3.out'
            })
            .to('#sb-owner-salute .arm-salute', {
                rotation: -128,
                duration: 0.42,
                stagger: 0.05,
                ease: 'back.out(1.4)'
            }, '-=0.1')
            .to('#sb-owner-salute .sb-owner-kicker', { opacity: 1, y: -4, duration: 0.35 }, '-=0.25')
            .fromTo('#sb-owner-salute .sb-owner-title',
                { opacity: 0, scale: 0.9, y: 12 },
                { opacity: 1, scale: 1, y: 0, duration: 0.6, ease: 'power3.out' },
                '-=0.15'
            )
            .to('#sb-owner-salute .sb-owner-sub', { opacity: 1, duration: 0.4 }, '-=0.2')
            .to(ownerSalute, { opacity: 0, duration: 0.65, ease: 'power2.inOut', delay: 1.8 });
        }
    }

    // 2. ADMIN / USER LOGIN & REGISTER GREETING
    const greeting = document.getElementById('sb-auth-greeting');
    if (greeting) {
        const card = greeting.querySelector('.sb-auth-greeting-card');
        if (reduced) {
            greeting.remove();
        } else {
            const tl = gsap.timeline({ onComplete: () => greeting.remove() });
            tl.fromTo(card,
                { opacity: 0, y: 26, scale: 0.94 },
                { opacity: 1, y: 0, scale: 1, duration: 0.55, ease: 'power3.out' }
            )
            .to(card, { duration: 1.35 })
            .to(greeting, { opacity: 0, duration: 0.45, ease: 'power2.inOut' });
        }
    }

    // 3. LOGOUT: Owner (sedih/farewell) vs Admin/User (email toast)
    const ownerFarewell = document.getElementById('sb-owner-farewell');
    const toast = document.getElementById('sbLogoutMailToast');
    let loggingOut = false;

    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form[action*="/logout"]');
        if (!form || loggingOut) return;

        e.preventDefault();
        loggingOut = true;

        if (reduced) {
            form.submit();
            return;
        }

        if (ownerFarewell) {
            ownerFarewell.style.display = 'flex';
            gsap.to(ownerFarewell, {
                opacity: 1,
                duration: 0.9,
                ease: 'power2.out',
                onComplete: () => {
                    gsap.to(ownerFarewell.querySelectorAll('.sb-soldier'), {
                        y: 10,
                        opacity: 0.25,
                        duration: 1.1,
                        ease: 'power1.inOut',
                        onComplete: () => setTimeout(() => form.submit(), 700)
                    });
                }
            });
            return;
        }

        if (toast) {
            gsap.to(toast, {
                x: 0,
                opacity: 1,
                duration: 0.48,
                ease: 'power3.out',
                onComplete: () => setTimeout(() => form.submit(), 1100)
            });
            return;
        }

        form.submit();
    });
})();
</script>
</body>
</html>