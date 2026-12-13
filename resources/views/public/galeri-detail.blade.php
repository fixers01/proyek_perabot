@extends('layouts.app')
@section('title', $gallery->judul)
@section('content')
<div class="mb-4">
    <a href="{{ route('public.galeri') }}" class="btn btn-outline-secondary">Kembali ke inspirasi ruangan</a>
</div>
<header class="page-intro">
    <span class="eyebrow text-success">Inspirasi ruangan</span>
    <h1>{{ $gallery->judul }}</h1>
    <p>{{ $gallery->keterangan }}</p>
</header>
<img src="{{ str_ends_with($gallery->gambar, '.svg') ? asset('images/'.$gallery->gambar) : asset('storage/'.$gallery->gambar) }}" class="room-inspiration-image mb-5" alt="{{ $gallery->judul }}">

<section aria-labelledby="room-products-heading">
    <header class="mb-4">
        <span class="eyebrow text-success">Pilihan produk</span>
        <h2 id="room-products-heading">Perabot untuk ruangan ini</h2>
        <p class="text-secondary">Berikut produk yang dapat digunakan untuk melengkapi ruangan.</p>
    </header>
    <div class="row g-4">
        @forelse($gallery->perabot as $item)
            <div class="col-sm-6 col-lg-4">
                <article class="product-card h-100">
                    <img src="{{ str_starts_with($item->gambar, 'perabot-placeholder') ? asset('images/'.$item->gambar) : asset('storage/'.$item->gambar) }}" class="product-image" alt="{{ $item->nama_perabot }}">
                    <div class="card-body">
                        <div class="product-meta mb-2">ID Perabot #{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</div>
                        <h3>{{ $item->nama_perabot }}</h3>
                        <p class="product-meta mb-2">{{ $item->bahan }} <span class="mx-1">·</span> {{ $item->ukuran }}</p>
                        <div class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="empty-state">Belum ada perabot yang dihubungkan dengan inspirasi ruangan ini.</div></div>
        @endforelse
    </div>
</section>
@endsection
