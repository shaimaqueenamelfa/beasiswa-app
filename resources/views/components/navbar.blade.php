<nav class="fixed w-full bg-white/90 backdrop-blur-sm border-b border-gray-100 z-50">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center" data-aos="fade-right" data-aos-duration="1000">
            <img src="{{ asset('images/log.png') }}" alt="Edukar Logo" class="h-10">
        </a>

        <button id="menu-btn" class="md:hidden">
            <i class="fas fa-bars text-xl"></i>
        </button>

        <div class="hidden md:flex items-center gap-8" data-aos="fade-left" data-aos-delay="200"
            data-aos-duration="1000">
            <a href="/" class="nav-link text-sm {{ Request::is('/') ? 'active' : '' }}">Beranda</a>
            <a href="/daftar" class="nav-link text-sm {{ Request::is('daftar') ? 'active' : '' }}">Daftar</a>
            <a href="/hasil" class="nav-link text-sm {{ Request::is('hasil') ? 'active' : '' }}">Hasil</a>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu md:hidden border-t border-gray-100">
        <div class="px-6 py-4 space-y-3">
            <a href="/" class="block text-sm py-2 {{ Request::is('/') ? 'font-semibold' : '' }}">Beranda</a>
            <a href="/daftar" class="block text-sm py-2 {{ Request::is('daftar') ? 'font-semibold' : '' }}">Daftar</a>
            <a href="/hasil" class="block text-sm py-2 {{ Request::is('hasil') ? 'font-semibold' : '' }}">Hasil</a>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        position: relative;
        transition: opacity 0.2s;
    }

    .nav-link:hover {
        opacity: 0.6;
    }

    .nav-link.active {
        font-weight: 600;
        opacity: 1;
    }

    .mobile-menu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .mobile-menu.active {
        max-height: 300px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });
        }
    });
</script>
