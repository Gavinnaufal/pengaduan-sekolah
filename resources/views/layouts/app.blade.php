<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Sistem Pengaduan Sarana Sekolah')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="theme-color" content="#7b1e3a">
</head>

<body class="@hasSection('sidebar') has-sidebar @else no-sidebar @endif">
    <div class="app-shell container-xxl">

        {{-- NAVBAR --}}
        <header class="main-navbar" data-aos="fade-down">
            <div class="container-fluid px-0">
                <a href="{{ route('landing') }}" class="brand-block">
                    <img src="{{ asset('images/Logo-Skaju.png') }}" alt="Logo Sekolah">
                    <span class="brand-copy">
                        <strong>LAPORSKAJ</strong>
                        <small>Pelaporan sarana sekolah SMK Negeri 7 Batam</small>
                    </span>
                </a>

                <button class="navbar-toggler custom-toggler" type="button" id="navToggler" aria-label="Menu">
                    <i class="fa-solid fa-bars" style="color: var(--primary);"></i>
                </button>

                <nav class="navbar-nav ms-auto" id="topNavbar">
                    <a href="{{ route('landing') }}" class="tautan-nav"><i class="fa-solid fa-house"></i><span>Beranda</span></a>
                    <a href="{{ route('landing') }}#tentang" class="tautan-nav"><i class="fa-solid fa-circle-info"></i><span>Tentang</span></a>
                    <a href="{{ route('landing') }}#tata-cara" class="tautan-nav"><i class="fa-solid fa-list-ol"></i><span>Tata Cara</span></a>
                    {{-- ── REVISI 1: Tambah link Laporan Pengaduan di navbar ── --}}
                    <a href="{{ route('landing') }}#laporan" class="tautan-nav"><i class="fa-solid fa-table-list"></i><span>Laporan</span></a>

                    @if(session('role') === 'siswa')
                    <a href="{{ route('siswa.dashboard') }}" class="tautan-nav"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
                    <span class="user-tag"><i class="fa-solid fa-user-graduate"></i>{{ session('siswa_nama') }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="tombol tombol-gelap" style="font-size:0.82rem; padding:8px 16px;">
                            <i class="fa-solid fa-right-from-bracket"></i>Keluar
                        </button>
                    </form>
                    @elseif(session('role') === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="tautan-nav"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
                    <span class="user-tag"><i class="fa-solid fa-user-shield"></i>{{ session('admin_username') }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="tombol tombol-gelap" style="font-size:0.82rem; padding:8px 16px;">
                            <i class="fa-solid fa-right-from-bracket"></i>Keluar
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="tombol" style="font-size:0.84rem; padding:9px 18px; margin-left:8px;">
                        <i class="fa-solid fa-right-to-bracket"></i>Masuk
                    </a>
                    @endif
                </nav>
            </div>
        </header>

        @hasSection('sidebar')
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka sidebar">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>
        @endif

        <div class="app-layout @hasSection('sidebar') @else no-sidebar @endif">
            @hasSection('sidebar')
            <aside class="sidebar" id="sidebarPanel" data-aos="fade-right">
                @yield('sidebar')
            </aside>
            @endif

            <main class="page-stack">
                @include('komponen.flash')
                @yield('konten')
            </main>
        </div>

        <footer class="app-footer" data-aos="fade-up">
            <p>&copy; {{ date('Y') }} Sistem Pengaduan Sarana Sekolah &mdash; Semua hak dilindungi.</p>
        </footer>
    </div>

    {{-- Back to top --}}
    <button type="button" id="backToTop" class="back-to-top" aria-label="Kembali ke atas">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        (function() {
            /* AOS */
            if (window.AOS) {
                AOS.init({
                    duration: 650,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 30
                });
            }

            /* Back to top */
            const btn = document.getElementById('backToTop');
            if (btn) {
                window.addEventListener('scroll', function() {
                    btn.classList.toggle('show', window.scrollY > 240);
                }, {
                    passive: true
                });
                btn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            /* Mobile nav toggle */
            const navToggler = document.getElementById('navToggler');
            const topNav = document.getElementById('topNavbar');
            const togglerIcon = navToggler ? navToggler.querySelector('i') : null;

            function closeNav() {
                if (!topNav) return;
                topNav.classList.remove('nav-open');
                if (togglerIcon) togglerIcon.className = 'fa-solid fa-bars';
            }

            if (navToggler && topNav) {
                navToggler.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const open = topNav.classList.toggle('nav-open');
                    if (togglerIcon) togglerIcon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
                });

                /* Close when clicking outside */
                document.addEventListener('click', function(e) {
                    if (!topNav.classList.contains('nav-open')) return;
                    if (!topNav.contains(e.target) && !navToggler.contains(e.target)) {
                        closeNav();
                    }
                });

                /* Close when a nav link inside topNav is clicked (smooth UX) */
                topNav.querySelectorAll('a.tautan-nav').forEach(function(link) {
                    link.addEventListener('click', closeNav);
                });
            }

            /* Sidebar toggle + overlay */
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarPanel = document.getElementById('sidebarPanel');

            /* Create overlay element */
            let sidebarOverlay = null;
            if (sidebarToggle && sidebarPanel) {
                sidebarOverlay = document.createElement('div');
                sidebarOverlay.id = 'sidebarOverlay';
                sidebarOverlay.style.cssText = [
                    'display:none',
                    'position:fixed',
                    'inset:0',
                    'background:rgba(0,0,0,0.35)',
                    'z-index:940',
                    'backdrop-filter:blur(2px)',
                    '-webkit-backdrop-filter:blur(2px)',
                    'transition:opacity 0.3s ease',
                    'opacity:0',
                ].join(';');
                document.body.appendChild(sidebarOverlay);

                function openSidebar() {
                    sidebarPanel.classList.add('open');
                    sidebarOverlay.style.display = 'block';
                    requestAnimationFrame(function() {
                        sidebarOverlay.style.opacity = '1';
                    });
                }

                function closeSidebar() {
                    sidebarPanel.classList.remove('open');
                    sidebarOverlay.style.opacity = '0';
                    setTimeout(function() {
                        sidebarOverlay.style.display = 'none';
                    }, 300);
                }

                sidebarToggle.addEventListener('click', function() {
                    if (sidebarPanel.classList.contains('open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });

                sidebarOverlay.addEventListener('click', closeSidebar);

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeSidebar();
                        closeNav();
                    }
                });
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>