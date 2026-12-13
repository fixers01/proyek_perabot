<nav class="navbar navbar-expand-lg public-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/favicon.jpeg') }}" alt=""><span>Sarris Perabot<small class="d-block text-secondary fw-normal" style="font-size:.68rem;letter-spacing:.02em">FURNITURE & HOME</small></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}">Beranda</a>
                <a class="nav-link {{ request()->routeIs('public.perabot') ? 'active' : '' }}" @if(request()->routeIs('public.perabot')) aria-current="page" @endif href="{{ route('public.perabot') }}">Perabot</a>
                <a class="nav-link {{ request()->routeIs('public.artikel') ? 'active' : '' }}" @if(request()->routeIs('public.artikel')) aria-current="page" @endif href="{{ route('public.artikel') }}">Artikel</a>
                <a class="nav-link {{ request()->routeIs('public.galeri*') ? 'active' : '' }}" @if(request()->routeIs('public.galeri*')) aria-current="page" @endif href="{{ route('public.galeri') }}">Galeri</a>
                @if(isset($profil) && $profil)
                    <a class="nav-link" href="{{ route('home') }}#profil-perusahaan">Profil</a>
                @endif
                @if(session('admin_id'))
                    <a class="nav-link admin-entry ms-lg-2" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a class="nav-link admin-entry ms-lg-2" href="{{ route('login') }}">Masuk Admin</a>
                @endif
            </div>
        </div>
    </div>
</nav>
