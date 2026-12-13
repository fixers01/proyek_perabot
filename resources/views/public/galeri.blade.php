@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<header class="page-intro">
    <span class="eyebrow text-success">Ruang dan inspirasi</span>
    <h1>Galeri Sarris Perabot</h1>
    <p>Pilih inspirasi ruangan untuk melihat perabot yang dapat melengkapinya.</p>
</header>
<div class="row g-4">
    @forelse($galeri as $item)
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('public.galeri.show', $item) }}" class="content-card h-100 d-block text-decoration-none text-reset">
                <img src="{{ str_ends_with($item->gambar, '.svg') ? asset('images/'.$item->gambar) : asset('storage/'.$item->gambar) }}" class="gallery-image" alt="{{ $item->judul }}">
                <div class="card-body"><h3>{{ $item->judul }}</h3><p class="text-secondary mb-0">{{ $item->keterangan }}</p></div>
                <div class="px-3 pb-3"><span class="btn btn-outline-success btn-sm">Lihat perabot ruangan</span></div>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Belum ada foto di galeri.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $galeri->links() }}</div>
@endsection
