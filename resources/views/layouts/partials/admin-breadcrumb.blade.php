<nav class="admin-breadcrumb" aria-label="Breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        @if(request()->routeIs('admin.dashboard'))
            <li class="breadcrumb-item active" aria-current="page">Ringkasan</li>
        @elseif(request()->routeIs('perabot.*', 'admin.perabot.*'))
            @if(request()->routeIs('perabot.index'))
                <li class="breadcrumb-item active" aria-current="page">Data Perabot</li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('perabot.index') }}">Data Perabot</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ request()->routeIs('perabot.create') ? 'Tambah Perabot' : (request()->routeIs('perabot.edit') ? 'Ubah Perabot' : 'Laporan PDF') }}</li>
            @endif
        @elseif(request()->routeIs('artikel.*'))
            @if(request()->routeIs('artikel.index'))
                <li class="breadcrumb-item active" aria-current="page">Artikel</li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('artikel.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ request()->routeIs('artikel.create') ? 'Tambah Artikel' : 'Ubah Artikel' }}</li>
            @endif
        @elseif(request()->routeIs('galeri.*'))
            @if(request()->routeIs('galeri.index'))
                <li class="breadcrumb-item active" aria-current="page">Galeri</li>
            @else
                <li class="breadcrumb-item"><a href="{{ route('galeri.index') }}">Galeri</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ request()->routeIs('galeri.create') ? 'Tambah Foto' : 'Ubah Foto' }}</li>
            @endif
        @elseif(request()->routeIs('profil.*'))
            <li class="breadcrumb-item active" aria-current="page">Profil Perusahaan</li>
        @endif
    </ol>
</nav>
