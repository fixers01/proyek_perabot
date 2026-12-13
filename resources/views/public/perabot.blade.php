@extends('layouts.app')
@section('title', 'Katalog Perabot')
@section('content')
<header class="page-intro">
    <span class="eyebrow text-success">Katalog produk</span>
    <h1>Perabot untuk setiap ruang</h1>
    <p>Pilihan perabot rumah tangga dengan bahan dan ukuran yang bisa disesuaikan dengan kebutuhan Anda.</p>
</header>
<form method="GET" action="{{ route('public.perabot') }}" class="listing-toolbar mb-4">
    <label for="product-search" class="visually-hidden">Cari perabot</label>
    <input id="product-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama, bahan, atau ukuran perabot..." maxlength="100">
    <button class="btn btn-brand" type="submit">Cari Perabot</button>
    @if($search !== '')
        <a href="{{ route('public.perabot') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>
@if($search !== '')
    <p class="search-summary">Hasil pencarian untuk <strong>“{{ $search }}”</strong>: {{ $perabot->total() }} perabot.</p>
@endif
<div class="row g-4">
    @forelse($perabot as $item)
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('public.perabot.show', $item) }}" class="product-card-link">
                <article class="product-card h-100">
                    <img src="{{ str_starts_with($item->gambar, 'perabot-placeholder') ? asset('images/'.$item->gambar) : asset('storage/'.$item->gambar) }}" class="product-image" alt="{{ $item->nama_perabot }}">
                    <div class="card-body">
                        <div class="product-meta mb-2">{{ $item->bahan }} <span class="mx-1">·</span> {{ $item->ukuran }}</div>
                        <h3>{{ $item->nama_perabot }}</h3>
                        <div class="product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        <span class="product-card-cta">Lihat detail <span aria-hidden="true">&rarr;</span></span>
                    </div>
                </article>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">{{ $search !== '' ? 'Tidak ada perabot yang cocok. Coba kata pencarian lain.' : 'Belum ada produk perabot yang tersedia.' }}</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $perabot->links() }}</div>
@endsection
