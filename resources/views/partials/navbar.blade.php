
<link rel="stylesheet" href="{{ ('css/style.css') }}">

<nav class="navbar-top" id="topNav">
    <div class="navbar-brand">H. Abdullah M.Pd.</div>

    <button class="navbar-toggler" type="button" id="navToggler">
        <span></span><span></span><span></span>
    </button>

    <ul class="navbar-nav" id="navMenu">
        <li>
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
               href="{{ route('home') }}">
                Beranda
            </a>
        </li>

        <li>
            <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
               href="{{ route('tentang') }}">
                Tentang
            </a>
        </li>

        <li>
            <a class="nav-link {{ request()->routeIs('berita') ? 'active' : '' }}"
               href="{{ route('berita') }}">
                Berita
            </a>
        </li>

        <li>
            <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
               href="{{ route('galeri') }}">
                Galeri
            </a>
        </li>

        <li>
            <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
               href="{{ route('kontak') }}">
                Kontak
            </a>
        </li>

       
    </ul>
</nav>
