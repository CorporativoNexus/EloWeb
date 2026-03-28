<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Painel Admin')</title>

    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Seus assets Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    {{-- resources/views/layouts/admin.blade.php --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --sidebar-w: 220px;
            --topbar-h: 52px;
            --primary: #0056b3;
            --primary-dark: #003d82;
            --primary-light: #eff6ff;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --sidebar-bg: #0f1c2e;
            --sidebar-text: #94a3b8;
            --sidebar-hover: #1e3251;
            --sidebar-active: #0056b3;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 4px 16px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface-2);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ──────────────────────────────────────────── */
        .admin-sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-brand-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            flex-shrink: 0;
        }

        .sidebar-brand-text {
            font-size: 13px;
            font-weight: 700;
            color: white;
            letter-spacing: -.2px;
        }

        .sidebar-brand-sub {
            display: block;
            font-size: 10px;
            color: var(--sidebar-text);
            font-weight: 400;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        /* Nav links */
        .sidebar-nav {
            flex: 1;
            padding: 12px 0;
        }

        .sidebar-section-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(148, 163, 184, .45);
            padding: 12px 16px 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 0;
            transition: background .15s, color .15s;
            position: relative;
        }

        .sidebar-link i {
            font-size: 13px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        /* Link ativo: usa a classe .active ou a diretiva @class do Blade */
        .sidebar-link.active {
            background: var(--sidebar-hover);
            color: white;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 4px;
            bottom: 4px;
            width: 3px;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
        }

        /* Badge de contagem nos links */
        .sidebar-badge {
            margin-left: auto;
            background: var(--primary);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 999px;
            line-height: 16px;
        }

        .sidebar-badge.badge-warn {
            background: var(--warning);
        }

        /* Rodapé do sidebar com info do admin */
        .sidebar-footer {
            padding: 12px 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 12px;
            font-weight: 600;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 110px;
        }

        .sidebar-user-role {
            display: block;
            font-size: 10px;
            color: var(--sidebar-text);
        }

        .sidebar-logout {
            all: unset;
            /* limpa tudo do button */
            cursor: pointer;
            color: var(--sidebar-text);
            font-size: 13px;
            transition: color .15s;
            display: flex;
            align-items: center;
        }

        .sidebar-logout:hover {
            color: var(--danger);
        }

        /* ── TOPBAR ───────────────────────────────────────────── */
        .admin-topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 12px;
            z-index: 99;
            box-shadow: var(--shadow);
        }

        /* Botão hamburguer (mobile) */
        .topbar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: var(--text);
            padding: 4px;
        }

        .topbar-breadcrumb {
            flex: 1;
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .topbar-breadcrumb strong {
            color: var(--text);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: none;
            color: var(--muted);
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .topbar-icon-btn:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .topbar-notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--danger);
            border: 1.5px solid white;
        }

        /* ── CONTEÚDO PRINCIPAL ───────────────────────────────── */
        .admin-main {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            flex: 1;
            min-width: 0;
        }

        /* ── OVERLAY mobile ───────────────────────────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 99;
        }

        /* ── RESPONSIVO ───────────────────────────────────────── */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.open {
                display: block;
            }

            .admin-topbar {
                left: 0;
            }

            .admin-main {
                margin-left: 0;
            }

            .topbar-toggle {
                display: flex;
            }
        }
    </style>
</head>

<body>

    {{-- ─── SIDEBAR ───────────────────────────────────────── --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="fa-solid fa-leaf"></i></div>
            <div>
                <span class="sidebar-brand-text">ELO</span>
                <span class="sidebar-brand-sub">Admin</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="sidebar-section-label">Visão Geral</span>
            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>

            <span class="sidebar-section-label">Moderação</span>
            <a href="{{ route('admin.ongs') }}"
                class="sidebar-link {{ request()->routeIs('admin.ongs*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-ngo"></i> ONGs
                {{-- Exemplo de badge dinâmico --}}
                @if(isset($ongsPendentesCount) && $ongsPendentesCount > 0)
                    <span class="sidebar-badge badge-warn">{{ $ongsPendentesCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.usuarios') }}"
                class="sidebar-link {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Usuários
            </a>

            <a href="{{ route('admin.noticias') }}"
                class="sidebar-link {{ request()->routeIs('admin.noticias*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell"></i> Noticias
            </a>

            <a href="{{ route('admin.mapaOngs') }}" 
                class="sidebar-link {{ request()->routeIs('admin.mapaOngs*') ? 'active' : '' }}">
                <i class="fa-solid fa-map"></i> Mapa
            </a>
            {{-- <a href="{{ route('admin.doacoes') }}" class="sidebar-link ...">Doações</a> --}}
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <span class="sidebar-user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                <span class="sidebar-user-role">Administrador</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout" title="Sair">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- ─── OVERLAY MOBILE ─────────────────────────────────── --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- ─── TOPBAR ─────────────────────────────────────────── --}}
    <header class="admin-topbar">
        <button class="topbar-toggle" id="sidebarToggle" aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="topbar-breadcrumb">
            Admin &rsaquo; <strong>@yield('page-title', 'Dashboard')</strong>
        </div>

        <div class="topbar-actions">
            {{-- Atalho para ir ao site público --}}
            <a href="{{ url('/') }}" class="topbar-icon-btn" title="Ver site público" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>
    </header>

    {{-- ─── CONTEÚDO ───────────────────────────────────────── --}}
    <main class="admin-main">
        @if(session('success'))
            <div
                style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:10px 20px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div
                style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:10px 20px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;">
                <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ─── TOGGLE MOBILE ──────────────────────────────────── --}}
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('open'); }
        function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('open'); }

        toggle?.addEventListener('click', () =>
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
        );
        overlay?.addEventListener('click', closeSidebar);
    </script>

    @stack('scripts')
</body>

</html>