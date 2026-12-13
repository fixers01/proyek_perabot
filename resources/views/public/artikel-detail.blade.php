@extends('layouts.app')
@section('title', $artikel->judul . ' | Sarris Perabot')
@section('content')
<article class="article-detail">
    <nav aria-label="Breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('public.artikel') }}">Artikel</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $artikel->judul }}</li>
        </ol>
    </nav>

    <header class="article-detail-header mb-4">
        <span class="eyebrow text-success">Inspirasi rumah</span>
        <h1>{{ $artikel->judul }}</h1>
        <p class="article-detail-summary">{{ $artikel->ringkasan }}</p>
        <p class="text-secondary mb-0">
            <time datetime="{{ $artikel->created_at->toIso8601String() }}">
                Dipublikasikan {{ $artikel->created_at->isoFormat('D MMMM Y') }}
            </time>
        </p>
    </header>

    @if($artikel->gambar)
        <img
            src="{{ asset('storage/'.$artikel->gambar) }}"
            class="article-detail-image mb-5"
            alt="{{ $artikel->judul }}"
        >
    @endif

    <section class="article-detail-body" aria-label="Isi artikel">
        {!! nl2br(e($artikel->isi)) !!}
    </section>

    <div class="mt-5 pt-4 border-top">
        <a href="{{ route('public.artikel') }}" class="btn btn-outline-success">Kembali ke daftar artikel</a>
    </div>
</article>
@endsection
