<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — La Perle Immobilière</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:ital,wght@0,400..800;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        :root {
            --kh-sidebar: #17423a;
            --kh-sidebar-hover: #1e5950;
            --kh-brass: #d6a04a;
        }

        body {
            background: #f4f4f0;
            font-family: 'Figtree', sans-serif;
        }

        .admin-shell {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        .admin-sidebar {
            background: var(--kh-sidebar);
            color: #e8e8e0;
            padding: 1.5rem 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 0;
            color: #fff;
            text-decoration: none;
            margin-bottom: 2rem;
            padding: 0 .5rem;
        }

        .admin-brand strong {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            display: block;
            line-height: 1.2;
        }

        .admin-brand small {
            display: block;
            font-size: .7rem;
            opacity: .65;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .admin-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            flex: 1;
        }

        .admin-nav a {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .6rem .75rem;
            color: #cdd6d1;
            text-decoration: none;
            border-radius: 6px;
            font-size: .92rem;
            margin-bottom: .15rem;
            transition: all .15s;
        }

        .admin-nav a:hover {
            background: var(--kh-sidebar-hover);
            color: #fff;
        }

        .admin-nav a.active {
            background: var(--kh-brass);
            color: #1a1a1a;
            font-weight: 600;
        }

        .admin-nav svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .admin-nav .nav-section {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #7a8880;
            padding: 1.25rem .75rem .4rem;
            font-weight: 600;
        }

        /* Logout button — matches link styling */
        .admin-nav button.logout-btn {
            display: flex;
            align-items: center;
            gap: .65rem;
            width: 100%;
            background: transparent;
            border: 0;
            padding: .6rem .75rem;
            color: #cdd6d1;
            border-radius: 6px;
            font-size: .92rem;
            text-align: left;
            transition: all .15s;
            cursor: pointer;
        }

        .admin-nav button.logout-btn:hover {
            background: var(--kh-sidebar-hover);
            color: #fff;
        }

        .admin-main {
            padding: 2rem 2.5rem;
            max-width: 1400px;
            width: 100%;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .admin-topbar h1 {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.6rem;
            margin: 0;
            color: #17423a;
        }

        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
            border: 1px solid #e8e8e2;
        }

        .stat-card .label {
            font-size: .8rem;
            color: #6b6b60;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: .35rem;
            font-weight: 600;
        }

        .stat-card .value {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.9rem;
            line-height: 1;
            color: #17423a;
        }

        .stat-card .sub {
            font-size: .8rem;
            color: #8a8a7e;
            margin-top: .5rem;
        }

        .admin-table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        }

        .admin-table table {
            margin: 0;
        }

        .admin-table th {
            background: #f9f9f5;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b6b60;
            font-weight: 600;
            border: 0;
            padding: .9rem 1rem;
        }

        .admin-table td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-top: 1px solid #f0f0ea;
        }

        .admin-table tr:hover td {
            background: #fdfdf9;
        }

        .admin-table img.thumb {
            width: 56px;
            height: 42px;
            object-fit: cover;
            border-radius: 6px;
        }

        .btn-admin-primary {
            background: var(--kh-sidebar);
            color: #fff;
            border: 0;
            padding: .6rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            transition: background .15s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-admin-primary:hover {
            background: #0f2f29;
            color: #fff;
        }

        .form-section {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
            border: 1px solid #e8e8e2;
        }

        .form-section h2 {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b6b60;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .gallery-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: .75rem;
            margin-top: .75rem;
        }

        .gallery-preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 4/3;
            background: #eee;
        }

        .gallery-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .existing-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: .75rem;
        }

        .existing-gallery .item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 4/3;
            background: #eee;
        }

        .existing-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .existing-gallery .delete-form {
            position: absolute;
            top: 4px;
            right: 4px;
        }

        .existing-gallery .delete-form button {
            background: rgba(0, 0, 0, .7);
            color: #fff;
            border: 0;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .existing-gallery .delete-form button:hover {
            background: #c33;
        }

        @media (max-width: 900px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                position: static;
                height: auto;
                padding: 1rem;
            }

            .admin-main {
                padding: 1rem;
            }
        }
    </style>
    @stack('head')
</head>

<body>
    <div class="admin-shell">

        <!-- ============================ SIDEBAR ============================ -->
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="brand-mark" src="{{ asset('img/logo.png') }}" alt=""
                    style="width:99px;height:89px;object-fit:contain;object-position:center;">
                <div>
                    <strong>La Perle</strong>
                    <small>Immobilière</small>
                </div>
            </a>

            <ul class="admin-nav">
                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="@if (request()->routeIs('admin.dashboard')) active @endif">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9" rx="1" />
                            <rect x="14" y="3" width="7" height="5" rx="1" />
                            <rect x="14" y="12" width="7" height="9" rx="1" />
                            <rect x="3" y="16" width="7" height="5" rx="1" />
                        </svg>
                        Tableau de bord
                    </a>
                </li>

                {{-- Listings --}}
                <li class="nav-section">Biens</li>
                <li>
                    <a href="{{ route('admin.listings.index') }}"
                        class="@if (request()->routeIs('admin.listings.index')) active @endif">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 11 12 4l9 7" />
                            <path d="M5 10v10h14V10" />
                        </svg>
                        Tous les biens
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.listings.create') }}"
                        class="@if (request()->routeIs('admin.listings.create')) active @endif">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Nouveau bien
                    </a>
                </li>

                {{-- Messages --}}
                <li class="nav-section">Messages</li>
                <li>
                    <a href="{{ route('admin.reservations.index') }}"
                        class="@if (request()->routeIs('admin.reservations.*')) active @endif"
                        style="display:flex;align-items:center;gap:.65rem;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        <span style="flex:1;">Réservations</span>
                        @php $unread = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                        @if ($unread > 0)
                            <span
                                style="background:#d6a04a;color:#1a1a1a;font-size:.7rem;font-weight:700;padding:.15rem .45rem;border-radius:999px;">{{ $unread }}</span>
                        @endif
                    </a>
                </li>

                {{-- Public site --}}
                <li class="nav-section">Site public</li>
                <li>
                    <a href="{{ route('properties.index') }}" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20" />
                        </svg>
                        Voir le site
                    </a>
                </li>

                {{-- Account / Logout --}}
                <li class="nav-section">Compte</li>
                <li>
                    <a href="{{ route('admin.profile.edit') }}"
                        class="@if (request()->routeIs('admin.profile.*')) active @endif">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        Mot de passe &amp; sécurité
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- ============================ MAIN CONTENT ============================ -->
        <main class="admin-main">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert"
                    style="border-radius:10px;">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script src="{{ asset('js/vendor/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
