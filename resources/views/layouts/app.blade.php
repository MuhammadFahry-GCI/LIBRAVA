<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LIBRAVA') · LIBRAVA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/librava-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="app-shell">
        @auth
            <aside class="sidebar" id="sidebar">
                <a class="brand" href="{{ route('dashboard') }}">
                    <img class="brand-mark" src="{{ asset('images/librava-icon.png') }}" alt="Logo LIBRAVA">
                    <span><strong>LIBRAVA</strong><small>Library management</small></span>
                </a>
                <div class="side-label">MENU UTAMA</div>
                <nav class="side-nav">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}"><span>◫</span>Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('catalog') ? 'active' : '' }}"
                        href="{{ route('catalog') }}"><span>▤</span>Katalog buku</a>
                    @if (auth()->user()->role === 'admin')
                        <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                            href="{{ route('books.index') }}"><span>▥</span>Data buku</a>
                        <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}"
                            href="{{ route('members.index') }}"><span>♙</span>Data anggota</a>
                        <a class="nav-link {{ request()->routeIs('loans.index') ? 'active' : '' }}"
                            href="{{ route('loans.index') }}"><span>⇄</span>Peminjaman</a>
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                            href="{{ route('reports.index') }}"><span>▧</span>Laporan</a>
                    @else
                        <a class="nav-link {{ request()->routeIs('loans.history') ? 'active' : '' }}"
                            href="{{ route('loans.history') }}"><span>◷</span>Riwayat pinjam</a>
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                            href="{{ route('profile.edit') }}"><span>♙</span>Profil saya</a>
                    @endif
                </nav>
                <div class="sidebar-bottom">
                    <div class="sidebar-note"><span class="note-icon">✦</span><strong>Temukan cerita baru</strong>
                        <p>Jelajahi koleksi dan temukan bacaan berikutnya.</p><a href="{{ route('catalog') }}">Jelajahi
                            katalog <span>→</span></a>
                    </div>
                    <div class="user-mini">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span
                            class="user-mini-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Anggota' }}</small></span>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-icon" title="Keluar"
                                aria-label="Keluar">↗</button></form>
                    </div>
                </div>
            </aside>
        @endauth

        <main class="main-area {{ auth()->check() ? '' : 'main-public' }}">
            <header class="topbar">
                <button type="button" class="menu-toggle" data-menu-toggle aria-label="Buka menu">☰</button>
                <div class="breadcrumb"><span>LIBRAVA</span><span
                        class="crumb-separator">/</span><strong>@yield('title', 'Katalog')</strong></div>
                <div class="topbar-actions">
                    @auth
                        <span class="topbar-date">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                        <span class="avatar avatar-small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @else
                        <a class="button button-outline button-small" href="{{ route('login') }}">Masuk <span>→</span></a>
                    @endauth
                </div>
            </header>
            <div class="page-content">
                @include('partials.flash')
                @yield('content')
            </div>
            <footer class="footer">© {{ date('Y') }} LIBRAVA <span>•</span> Ruang untuk tumbuh melalui membaca.
            </footer>
        </main>
    </div>
    <div class="mobile-backdrop" data-menu-close></div>
</body>

</html>
