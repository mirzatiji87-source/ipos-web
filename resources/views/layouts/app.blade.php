<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'iPos Web')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f1f3f6;
            color: #263445;
        }

        a {
            text-decoration: none;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            min-width: 255px;
            background: #17283e;
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        .brand {
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 23px;
            font-size: 21px;
            font-weight: 700;
            border-bottom: 1px solid #304158;
        }

        .brand span {
            color: #58a6ff;
        }

        .sidebar-content {
            padding: 18px 12px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-heading {
            color: #8496ad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 13px 12px 9px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 6px;
            color: #bdc9d9;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: #28558d;
        }

        .nav-group {
            margin-bottom: 4px;
        }

        .nav-group summary {
            list-style: none;
            cursor: pointer;
            position: relative;
        }

        .nav-group summary::-webkit-details-marker {
            display: none;
        }

        .nav-group summary::after {
            content: "+";
            position: absolute;
            right: 13px;
            font-size: 17px;
            color: #91a7c0;
        }

        .nav-group[open] summary::after {
            content: "−";
        }

        .nav-group.active-group>summary {
            background: #243f60;
            color: white;
        }

        .sub-menu {
            padding: 5px 0 5px 15px;
        }

        .sub-menu a {
            display: block;
            color: #aebed1;
            padding: 9px 12px;
            font-size: 12px;
            border-left: 1px solid #40536b;
        }

        .sub-menu a:hover {
            color: white;
            border-left: 2px solid #60a5fa;
        }

        .sidebar-footer {
            border-top: 1px solid #304158;
            padding: 17px 20px;
            color: #93a4b9;
            font-size: 11px;
        }

        /* MAIN CONTENT */

        .main {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            height: 68px;
            background: white;
            border-bottom: 1px solid #e1e6ed;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .breadcrumb {
            font-size: 11px;
            color: #91a0b1;
            margin-bottom: 4px;
        }

        .topbar h1 {
            font-size: 19px;
            font-weight: 600;
        }

        .topbar-status {
            font-size: 11px;
            color: #2563eb;
            background: #eff6ff;
            padding: 8px 12px;
            border-radius: 20px;
        }

        .content {
            padding: 28px 30px;
        }

        .page-description {
            color: #78889a;
            font-size: 13px;
            margin-top: 7px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            margin: 25px 0 14px;
        }

        .panel {
            background: white;
            border: 1px solid #e3e8ef;
            border-radius: 8px;
            padding: 20px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .module-card {
            background: white;
            border: 1px solid #e1e7ef;
            padding: 20px;
            border-radius: 8px;
            transition: .2s;
        }

        .module-card:hover {
            border-color: #76a8e7;
            transform: translateY(-2px);
        }

        .module-card h3 {
            font-size: 14px;
            color: #263b53;
            margin-bottom: 8px;
        }

        .module-card p {
            font-size: 12px;
            color: #8291a3;
            line-height: 1.6;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .feature-item {
            background: white;
            border: 1px solid #e4e9f0;
            padding: 15px;
            border-radius: 7px;
            font-size: 13px;
            color: #405268;
        }

        .feature-item small {
            display: block;
            color: #9aa8b8;
            font-size: 10px;
            margin-top: 7px;
        }

        .notice {
            padding: 14px 16px;
            border-radius: 7px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #28558d;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 20px;
        }

        .mobile-menu-btn {
            display: none;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: white;
            color: #263445;
            font-size: 21px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-backdrop {
            display: none;
        }

        body.menu-open {
            overflow: hidden;
        }


        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            text-align: right;
            gap: 3px;
        }

        .user-meta strong {
            color: #263445;
            font-size: 12px;
        }

        .user-meta span {
            color: #64748b;
            font-size: 10px;
        }

        .logout-button {
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            color: #334155;
            background: white;
            font-size: 12px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #f1f5f9;
        }

        @media (max-width: 680px) {
            .user-meta {
                display: none;
            }

            .logout-button {
                padding: 8px 10px;
            }
        }


        @media(max-width: 900px) {
            .card-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }


        @media (max-width: 680px) {

            /* Sidebar menjadi drawer */

            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;

                width: 270px;
                min-width: 270px;
                height: 100vh;
                height: 100dvh;

                z-index: 1001;

                transform: translateX(-105%);
                transition: transform .25s ease;

                box-shadow: 5px 0 25px rgba(0, 0, 0, .12);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            /* Background ketika drawer terbuka */

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, .5);
                z-index: 1000;
            }

            .sidebar-backdrop.show {
                display: block;
            }

            /* Kembalikan seluruh navigasi */

            .brand {
                padding: 0 23px;
                justify-content: flex-start;
                font-size: 21px;
            }

            .sidebar-content {
                padding: 18px 12px;
                overflow-y: auto;
            }

            .nav-heading {
                display: block;
            }

            .nav-group {
                display: block;
            }

            .sidebar-footer {
                display: block;
            }

            .nav-link {
                justify-content: flex-start;
                padding: 11px 13px;
                font-size: 13px;
            }

            /* Tombol hamburger */

            .mobile-menu-btn {
                display: inline-flex;
            }

            .topbar {
                padding: 0 15px;
                gap: 12px;
                justify-content: flex-start;
            }

            .topbar-status {
                display: none;
            }

            .main {
                width: 100%;
                min-width: 0;
            }

            .content {
                padding: 20px 15px;
            }

            /* Layout konten */

            .card-grid,
            .feature-list,
            .inventory-stats {
                grid-template-columns: 1fr;
            }

            .inventory-heading {
                align-items: flex-start;
            }

            .inventory-toolbar {
                align-items: stretch;
            }

            .inventory-toolbar input,
            .inventory-toolbar select {
                width: 100%;
            }

            .table-wrapper {
                max-width: 100%;
                overflow-x: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar {
                transition: none;
            }
        }

        .nav-subheading {
            padding: 12px 12px 6px;
            color: #7f96b1;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .nav-subheading:not(:first-child) {
            border-top: 1px solid #304158;
            margin-top: 5px;
        }



        /* MOBILE NAVIGATION */
    </style>
</head>

<body>

    @php
        $modules = config('ipos', []);
        $currentSlug = request()->route('slug');
        $currentModule = $currentSlug ? ($modules[$currentSlug] ?? null) : null;
    @endphp


    <div class="app">

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <aside class="sidebar">


            <div class="brand">
                iPos<span>Web.</span>
            </div>

            <div class="sidebar-content">

                <div class="nav-heading">MENU UTAMA</div>

                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <div class="nav-heading">MODUL TRANSAKSI</div>

                @foreach($modules as $slug => $module)

                    <details class="nav-group {{ $currentSlug === $slug ? 'active-group' : '' }}" {{ $currentSlug === $slug ? 'open' : '' }}>

                        <summary class="nav-link">
                            {{ $module['title'] }}
                        </summary>

                        <div class="sub-menu">

                            @if($slug === 'master-data' && isset($module['groups']))

                                @foreach($module['groups'] as $groupTitle => $groupItems)

                                    @php
                                        $groupIndex = $loop->index;
                                    @endphp

                                    <div class="nav-subheading">
                                        {{ $groupTitle }}
                                    </div>

                                    @foreach($groupItems as $index => $item)

                                        @php
                                            $link = (config('ipos_links', []))[
                                                $slug . '|' . $item
                                            ] ?? null;

                                            $action = $link['action'] ?? 'view';

                                            $featureId = 'feature-' . $groupIndex . '-' . $index;
                                        @endphp

                                        @if($link && auth()->user()->hasPermission($link['permission'], $action))

                                            <a href="{{ route($link['route']) }}">
                                                {{ $item }}
                                            </a>

                                        @else

                                            <a href="{{ route('module.show', $slug) }}#{{ $featureId }}">
                                                {{ $item }}
                                            </a>

                                        @endif

                                    @endforeach

                                @endforeach

                            @else

                                {{-- Menu modul lain tetap menggunakan pola sebelumnya --}}
                                @foreach($module['items'] as $index => $item)

                                    @php
                                        $link = (config('ipos_links', []))[
                                            $slug . '|' . $item
                                        ] ?? null;
                                    @endphp

                                    @if(
                                            $link && auth()->user()->hasPermission(
                                                $link['permission'],
                                                $link['action'] ?? 'view'
                                            )
                                        )

                                        <a href="{{ route($link['route']) }}">
                                            {{ $item }}
                                        </a>

                                    @else

                                        <a href="{{ route('module.show', $slug) }}#feature-{{ $index }}">
                                            {{ $item }}
                                        </a>

                                    @endif

                                @endforeach

                            @endif

                        </div>

                    </details>

                @endforeach

            </div>

            <div class="sidebar-footer">
                iPos Web Development<br>
                Laravel 12
            </div>

        </aside>


        <main class="main">

            <header class="topbar">

                <button type="button" class="mobile-menu-btn" id="mobileMenuToggle" aria-label="Buka navigasi"
                    aria-expanded="false">
                    ☰
                </button>


                <div>
                    <div class="breadcrumb">
                        iPos Web / @yield('breadcrumb', 'Dashboard')
                    </div>

                    <h1>@yield('page_heading', 'Dashboard')</h1>
                </div>


                <div class="topbar-actions">

                    <div class="user-meta">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-button">
                            Keluar
                        </button>
                    </form>

                </div>


            </header>

            <div class="content">
                @yield('content')
            </div>

        </main>

    </div>
    <script>
        const menuToggle = document.getElementById('mobileMenuToggle');
        const drawer = document.querySelector('.sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function closeMobileMenu() {
            drawer.classList.remove('is-open');
            backdrop.classList.remove('show');
            document.body.classList.remove('menu-open');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

        menuToggle.addEventListener('click', () => {
            const isOpen = drawer.classList.toggle('is-open');

            backdrop.classList.toggle('show', isOpen);
            document.body.classList.toggle('menu-open', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        backdrop.addEventListener('click', closeMobileMenu);

        drawer.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeMobileMenu();
        });


    </script>


</body>

</html>