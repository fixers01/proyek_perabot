<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Sarris Perabot')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav class="admin-topbar navbar">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}"><img class="brand-logo" src="{{ asset('images/favicon.jpeg') }}" alt=""><span>Panel Admin<small class="d-block text-secondary fw-normal" style="font-size:.68rem">Sarris Perabot</small></span></a>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavigation" aria-expanded="false" aria-controls="adminNavigation">Menu</button>
            <span class="d-none d-sm-inline text-secondary small">Halo, {{ session('admin_name', 'Administrator') }}</span>
            <a href="{{ route('home') }}" class="btn btn-outline-success btn-sm d-none d-sm-inline-flex" target="_blank" rel="noopener">Lihat Website</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary btn-sm px-3">Keluar</button></form>
        </div>
    </div>
</nav>
<div class="container-fluid admin-shell">
    <div class="row">
        <aside class="col-lg-2 px-0 admin-sidebar">
            <div id="adminNavigation" class="collapse d-lg-block admin-sidebar-collapse">
                <div class="sidebar-label">Menu utama</div>
                <nav class="admin-sidebar-nav" aria-label="Navigasi administrator">
                    <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('profil.*') ? 'active' : '' }}" @if(request()->routeIs('profil.*')) aria-current="page" @endif href="{{ route('profil.index') }}">Profil Perusahaan</a>
                    <a class="{{ request()->routeIs('perabot.*', 'admin.perabot.*') ? 'active' : '' }}" @if(request()->routeIs('perabot.*', 'admin.perabot.*')) aria-current="page" @endif href="{{ route('perabot.index') }}">Data Perabot</a>
                    <a class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}" @if(request()->routeIs('artikel.*')) aria-current="page" @endif href="{{ route('artikel.index') }}">Artikel</a>
                    <a class="{{ request()->routeIs('galeri.*') ? 'active' : '' }}" @if(request()->routeIs('galeri.*')) aria-current="page" @endif href="{{ route('galeri.index') }}">Galeri</a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener">Buka Website Publik</a>
                </nav>
            </div>
        </aside>
        <main class="col-lg-10 admin-content">
            @include('layouts.partials.admin-breadcrumb')
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger" role="alert">Mohon periksa kembali data yang dimasukkan.</div>@endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
