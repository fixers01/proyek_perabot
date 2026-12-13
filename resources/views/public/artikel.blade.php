@extends('layouts.app')
@section('title', 'Artikel & Berita')
@section('content')
<header class="page-intro">
    <span class="eyebrow text-success">Inspirasi dan informasi</span>
    <h1>Artikel & berita</h1>
    <p>Ide, tips, dan informasi untuk membantu Anda membuat rumah terasa lebih nyaman.</p>
</header>
<form method="GET" action="{{ route('public.artikel') }}" class="listing-toolbar mb-4">
    <label for="article-search" class="visually-hidden">Cari artikel</label>
    <input id="article-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul atau isi artikel..." maxlength="100">
    <button class="btn btn-brand" type="submit">Cari Artikel</button>
    @if($search !== '')
        <a href="{{ route('public.artikel') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>
@if($search !== '')
    <p class="search-summary">Hasil pencarian untuk <strong>“{{ $search }}”</strong>: {{ $artikel->total() }} artikel.</p>
@endif
<div class="row g-4">
    @forelse($artikel as $item)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('public.artikel.show', ['article' => $item->slug]) }}" class="content-card-link">
                <article class="content-card h-100">
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}" class="article-image" alt="{{ $item->judul }}">
                    @else
                        <div class="article-image d-flex align-items-center justify-content-center text-success fw-semibold">Sarris Perabot</div>
                    @endif
                    <div class="card-body">
                        <span class="eyebrow text-success">Inspirasi rumah</span>
                        <h3>{{ $item->judul }}</h3>
                        <p class="text-secondary">{{ $item->ringkasan }}</p>
                        <span class="content-card-cta">Baca artikel <span aria-hidden="true">&rarr;</span></span>
                    </div>
                </article>
            </a>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">{{ $search !== '' ? 'Tidak ada artikel yang cocok. Coba kata pencarian lain.' : 'Belum ada artikel untuk ditampilkan.' }}</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $artikel->links() }}</div>
@endsection
