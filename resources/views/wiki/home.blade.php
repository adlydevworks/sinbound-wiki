@extends('layouts.wiki')
@section('title', 'SINBOUND WIKI — Sin Residue And Hidden Truths')

@section('fullbleed')
<section class="position-relative overflow-hidden" style="min-height: 76vh; background: #0b0d10;">
    <img src="{{ asset('images/sinbound-hero.jpg') }}"
         alt="SINBOUND Investigation Desk"
         class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover opacity-50"
         onerror="this.style.display='none'">
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background: radial-gradient(circle at 75% 45%, rgba(250,204,21,.08), transparent 48%), linear-gradient(90deg, rgba(10,12,15,.95) 0%, rgba(10,12,15,.76) 52%, rgba(10,12,15,.45) 100%);"></div>

    <div class="container position-relative py-5 d-flex align-items-center" style="min-height: 76vh;">
        <div class="row align-items-center g-4 w-100">
            {{-- KIRI: Teks utama --}}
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

            {{-- KANAN: Orbit entity interaktif (selalu gerak + klik transisi) --}}
            <div class="col-lg-6">
                <div class="sb-entity-orbit mx-auto" id="sbEntityOrbit">
                    <div class="sb-entity-ring" id="sbEntityRing"></div>

                    <a href="{{ route('wiki.index') }}" class="sb-entity-core">
                        <i class="bi bi-database fs-4 mb-1"></i>
                        <span>DB CORE</span>
                    </a>

                    <a href="{{ route('wiki.index', ['category' => 'characters']) }}"
                       class="sb-entity-node" style="transform: translate(0, -125px);">
                        <i class="bi bi-person-bounding-box fs-5 text-info"></i>
                        <span class="sb-label">Characters</span>
                        <span class="sb-code">01 // FILE</span>
                    </a>

                    <a href="{{ route('wiki.index', ['category' => 'demons-contracts']) }}"
                       class="sb-entity-node" style="transform: translate(122px, 38px);">
                        <i class="bi bi-flame fs-5 text-danger"></i>
                        <span class="sb-label">Demons</span>
                        <span class="sb-code">07 // PACT</span>
                    </a>

                    <a href="{{ route('wiki.index', ['category' => 'factions-concepts']) }}"
                       class="sb-entity-node" style="transform: translate(-122px, 38px);">
                        <i class="bi bi-folder2-open fs-5 text-success"></i>
                        <span class="sb-label">Case Files</span>
                        <span class="sb-code">09 // SEAL</span>
                    </a>
                </div>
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

<script>
(() => {
    const initEntities = () => {
        const orbit = document.getElementById('sbEntityOrbit');
        if (!orbit || typeof gsap === 'undefined') return;
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        gsap.killTweensOf(['#sbEntityRing', '.sb-entity-node', '.sb-entity-core']);

        gsap.to('#sbEntityRing', {
            rotation: 360,
            duration: 38,
            repeat: -1,
            ease: 'none'
        });

        orbit.querySelectorAll('.sb-entity-node').forEach((node, idx) => {
            gsap.to(node, {
                y: idx % 2 === 0 ? '-=10' : '+=10',
                x: idx === 1 ? '+=6' : (idx === 2 ? '-=6' : 0),
                duration: 2.4 + idx * 0.45,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut'
            });

            node.addEventListener('mousemove', (e) => {
                const r = node.getBoundingClientRect();
                const rx = ((e.clientY - r.top) / r.height - 0.5) * -18;
                const ry = ((e.clientX - r.left) / r.width - 0.5) * 18;
                gsap.to(node, { rotateX: rx, rotateY: ry, scale: 1.07, duration: 0.2, overwrite: 'auto' });
            });
            node.addEventListener('mouseleave', () => {
                gsap.to(node, { rotateX: 0, rotateY: 0, scale: 1, duration: 0.35, ease: 'power2.out', overwrite: 'auto' });
            });
        });

        gsap.to('.sb-entity-core', {
            scale: 1.05,
            duration: 2.2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    };

    initEntities();
    document.addEventListener('sb:page-loaded', initEntities);
})();
</script>
@endsection