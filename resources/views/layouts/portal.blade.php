@php
    // Portail : d'abord l'URL, sinon la session (pages partagées : notifications, messagerie…)
    if (request()->is('agent', 'agent/*')) {
        $portal = 'agent';
    } elseif (request()->is('equipe', 'equipe/*')) {
        $portal = 'equipe';
    } elseif (request()->is('admin', 'admin/*')) {
        $portal = 'admin';
    } elseif (request()->is('services', 'services/*')) {
        $portal = 'service';
    } elseif (session()->has('admin_nom')) {
        $portal = 'admin';
    } elseif (session()->has('equipe_nom')) {
        $portal = 'equipe';
    } elseif (session()->has('agent_nom')) {
        $portal = 'agent';
    } else {
        $portal = 'service';
    }

    $identity = match ($portal) {
        'agent'  => ['nom' => session('agent_nom', 'Agent'),    'photo' => null,                     'role' => 'Agent · ' . session('agent_matricule')],
        'equipe' => ['nom' => session('equipe_nom', 'Équipe'),  'photo' => session('equipe_photo'),  'role' => session('agent_nom') ? 'Agent : ' . session('agent_nom') : 'Équipe terrain'],
        'admin'  => ['nom' => session('admin_nom', 'Admin'),    'photo' => session('admin_photo'),   'role' => 'Administration'],
        default  => ['nom' => session('service_nom', 'Service'),'photo' => session('service_photo'), 'role' => 'Service'],
    };
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B1E3D">
    <title>@yield('title', 'CongoAssist') — CongoAssist</title>
    <link rel="icon" href="{{ asset('medias/Clogo.jpg') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js" defer></script>

    {{-- Responsive : menu tiroir façon Android (chargé APRÈS design-system.css) --}}
    <style>
        html { -webkit-text-size-adjust: 100%; }
        body.ds-body { overflow-x: clip; }
        body.ds-locked { overflow: hidden; }
        .ds-main-col { min-width: 0; }
        .ds-main { min-width: 0; }
        .ds-main img, .ds-main svg { max-width: 100%; }

        /* Bureau : pas de burger ni de fond sombre */
        @media (min-width: 993px) {
            .ds-burger, .ds-backdrop { display: none !important; }
        }

        /* Tablette + mobile : la sidebar devient un tiroir */
        @media (max-width: 992px) {
            .ds-shell { display: block; }
            .ds-main-col { margin-left: 0 !important; width: 100%; }

            .ds-sidebar {
                position: fixed !important;
                top: 0; left: 0; bottom: 0;
                width: min(82vw, 300px) !important;
                max-width: 100%;
                display: flex; flex-direction: column;
                overflow: hidden;
                height: 100vh; height: 100dvh;
                transform: translateX(-100%);
                transition: transform .28s cubic-bezier(.4, 0, .2, 1);
                z-index: 200;
                padding-top: env(safe-area-inset-top);
                padding-bottom: env(safe-area-inset-bottom);
                -webkit-overflow-scrolling: touch;
            }
            .ds-shell.ds-open .ds-sidebar {
                transform: translateX(0);
                box-shadow: 8px 0 32px rgba(0, 0, 0, .35);
            }

            .ds-backdrop {
                display: block !important;
                position: fixed; inset: 0;
                background: rgba(0, 0, 0, .5);
                opacity: 0; visibility: hidden;
                transition: opacity .25s, visibility .25s;
                z-index: 190;
            }
            .ds-shell.ds-open .ds-backdrop { opacity: 1; visibility: visible; }

            /* Barre du haut collée, avec burger tactile */
            .ds-topbar {
                position: sticky; top: 0; z-index: 150;
                padding-top: env(safe-area-inset-top);
                gap: 8px;
            }
            .ds-topbar > div:first-child { min-width: 0; flex: 1; }
            .ds-topbar-title {
                white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            }
            .ds-burger {
                display: inline-flex !important;
                align-items: center; justify-content: center;
                width: 44px; height: 44px; flex-shrink: 0;
                font-size: 22px; line-height: 1;
                -webkit-tap-highlight-color: transparent;
            }

            /* Tiroir : logo en haut, liens qui défilent, Déconnexion toujours visible en bas */
            .ds-sidebar-stripe, .ds-brand { flex: 0 0 auto; }
            .ds-nav {
                flex: 1 1 auto; min-height: 0;
                overflow-y: auto; -webkit-overflow-scrolling: touch;
                overscroll-behavior: contain;
            }
            .ds-sidebar-foot {
                flex: 0 0 auto; margin-top: 0;
                padding-bottom: calc(12px + env(safe-area-inset-bottom));
                background: inherit;
                border-top: 1px solid rgba(255, 255, 255, .12);
            }
            .ds-sidebar-foot form { margin: 0; }
            .ds-sidebar-foot .ds-nav-link { width: 100%; }

            /* Liens du menu faciles à toucher */
            .ds-nav-link { min-height: 46px; }

            .ds-main { padding: 16px 14px calc(28px + env(safe-area-inset-bottom)); }
            .ds-alert { overflow-wrap: anywhere; }
        }

        @media (max-width: 560px) {
            /* On garde l'avatar, on masque le nom pour gagner de la place */
            .ds-topbar-user span { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .ds-sidebar, .ds-backdrop { transition: none; }
        }
    </style>

    {{-- Responsive du contenu (tableaux en cartes, filtres, formulaires, stabilité Android) --}}
    @include('layouts.partials.responsive')

    @stack('styles')
</head>
<body class="ds-body">
<div class="ds-shell" id="ds-shell">

    <aside class="ds-sidebar" id="ds-sidebar" aria-label="Navigation principale">
        <div class="ds-sidebar-stripe"></div>
        <a class="ds-brand" href="{{ url('/') }}">
            <img src="{{ asset('medias/Clogo.jpg') }}" alt="CongoAssist">
            <div>
                <div class="ds-brand-name">{{ \Illuminate\Support\Str::limit($identity['nom'], 22) }}</div>
                <span class="ds-brand-role">{{ $identity['role'] }}</span>
            </div>
        </a>

        <nav class="ds-nav">
            @include('layouts.partials.nav', ['portal' => $portal])
        </nav>

        <div class="ds-sidebar-foot">
            @php
                $logoutRoute = $portal === 'agent' ? 'agent.logout' : ($portal === 'equipe' ? 'equipe.logout' : (($portal === 'admin' && \Illuminate\Support\Facades\Route::has('admin.logout')) ? 'admin.logout' : null));
            @endphp
            @if($logoutRoute)
                <form method="POST" action="{{ route($logoutRoute) }}">
                    @csrf
                    <button type="submit" class="ds-nav-link"><i data-feather="log-out" style="width:16px;height:16px"></i> Déconnexion</button>
                </form>
            @else
                <a class="ds-nav-link" href="{{ $portal === 'admin' ? route('admin.login') : route('services.logout') }}">
                    <i data-feather="log-out" style="width:16px;height:16px"></i> Déconnexion
                </a>
            @endif
        </div>
    </aside>

    <div class="ds-main-col">
        <header class="ds-topbar">
            <div style="display:flex;align-items:center;gap:8px">
                <button class="ds-burger" id="ds-burger" type="button"
                        aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="ds-sidebar">☰</button>
                <div class="ds-topbar-title">@yield('page-title', 'Tableau de bord')</div>
            </div>
            <div class="ds-topbar-user">
                <span>{{ $identity['nom'] }}</span>
                <div class="ds-avatar">
                    @if($identity['photo'])<img src="{{ str_starts_with($identity['photo'], 'data:') ? $identity['photo'] : asset($identity['photo']) }}" alt="">@else{{ strtoupper(substr($identity['nom'], 0, 1)) }}@endif
                </div>
            </div>
        </header>

        <main class="ds-main">
            @if(session('success'))<div class="ds-alert ds-alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="ds-alert ds-alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="ds-alert ds-alert-error"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @hasSection('page-subtitle')
                <x-page-header :title="View::yieldContent('page-title', 'Tableau de bord')" :subtitle="View::yieldContent('page-subtitle')">
                    @yield('page-actions')
                </x-page-header>
            @endif

            @yield('content')
        </main>
    </div>

    <div class="ds-backdrop" id="ds-backdrop"></div>
</div>

<script>
    window.addEventListener('DOMContentLoaded', function () { if (window.feather) feather.replace(); });

    (function () {
        var shell    = document.getElementById('ds-shell');
        var burger   = document.getElementById('ds-burger');
        var backdrop = document.getElementById('ds-backdrop');
        var sidebar  = document.getElementById('ds-sidebar');

        function setOpen(open) {
            shell.classList.toggle('ds-open', open);
            document.body.classList.toggle('ds-locked', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        }

        burger.addEventListener('click', function () { setOpen(!shell.classList.contains('ds-open')); });
        backdrop.addEventListener('click', function () { setOpen(false); });

        // Fermer en touchant un lien du menu (sauf le bouton Déconnexion qui soumet un formulaire)
        sidebar.addEventListener('click', function (e) {
            if (e.target.closest('a')) setOpen(false);
        });

        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
        window.addEventListener('resize', function () { if (window.innerWidth > 992) setOpen(false); });

        // Glisser vers la gauche pour fermer (geste Android)
        var startX = null;
        sidebar.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
        sidebar.addEventListener('touchend', function (e) {
            if (startX !== null && startX - e.changedTouches[0].clientX > 60) setOpen(false);
            startX = null;
        });
    })();
</script>
@stack('scripts')
@include('partials.notif-widget')
</body>
</html>
