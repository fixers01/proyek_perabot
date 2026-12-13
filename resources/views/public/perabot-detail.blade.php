@extends('layouts.app')
@section('title', $perabot->nama_perabot . ' | Sarris Perabot')
@section('content')
<nav aria-label="Breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('public.perabot') }}">Katalog perabot</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $perabot->nama_perabot }}</li>
    </ol>
</nav>

<div class="row g-4 align-items-stretch">
    <div class="col-lg-7">
        <img
            src="{{ str_starts_with($perabot->gambar, 'perabot-placeholder') ? asset('images/'.$perabot->gambar) : asset('storage/'.$perabot->gambar) }}"
            class="product-detail-image"
            alt="{{ $perabot->nama_perabot }}"
        >
    </div>
    <div class="col-lg-5">
        <section class="product-detail-panel" aria-labelledby="product-name">
            <span class="eyebrow text-success">Detail produk</span>
            <h1 id="product-name">{{ $perabot->nama_perabot }}</h1>
            <div class="product-price fs-4">Rp {{ number_format($perabot->harga, 0, ',', '.') }}</div>

            <dl class="product-spec-list" aria-label="Spesifikasi produk">
                <div>
                    <dt>Bahan</dt>
                    <dd>{{ $perabot->bahan }}</dd>
                </div>
                <div>
                    <dt>Ukuran</dt>
                    <dd>{{ $perabot->ukuran }}</dd>
                </div>
            </dl>

            <div>
                <h2 class="h6 fw-bold">Keterangan</h2>
                @if(filled($perabot->keterangan))
                    <p class="product-detail-keterangan mb-0">{{ $perabot->keterangan }}</p>
                @else
                    <p class="product-detail-keterangan mb-0">Belum ada keterangan tambahan untuk produk ini. Bahan dan ukuran produk tercantum di atas.</p>
                @endif
            </div>
        </section>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('public.perabot') }}" class="btn btn-outline-success">Kembali ke katalog perabot</a>
</div>
@endsection
