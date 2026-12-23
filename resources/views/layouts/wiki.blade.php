<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sinbound Lore Wiki')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0d1015; }
        .wiki-card { background: #141922; border: 1px solid #263042; }
        .infobox { background: #121720; border: 1px solid #2d394f; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg border-bottom border-secondary-subtle sticky-top bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('wiki.home') }}">SINBOUND WIKI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navWiki">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navWiki">
            <ul class="navbar-nav me-auto gap-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('wiki.index') }}">Ensiklopedia</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('wiki.timeline') }}">Timeline</a></li>
                @auth
                    @if(auth()->user()->is_admin)
                        <li class="nav-item"><a class="nav-link text-warning" href="{{ route('admin.entries.index') }}">Admin Panel</a></li>
                    @endif
                @endauth
            </ul>
            <form class="d-flex" action="{{ route('wiki.index') }}" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="q" value="{{ request('q') }}" placeholder="Cari karakter, demon, lore...">
                <button class="btn btn-sm btn-outline-light" type="submit">Cari</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>