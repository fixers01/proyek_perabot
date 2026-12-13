@extends('layouts.app')
@section('title', 'Sarris Perabot | Perabot Rumah Tangga')
@section('content')
<section class="hero-panel d-flex align-items-center">
    <div class="hero-content">
        <span class="eyebrow">Ruang nyaman, dimulai dari rumah</span>
        <h1>{{ $profil->nama_perusahaan ?? 'Sarris Perabot' }}</h1>
        <p>{{ $profil->deskripsi ?? 'Temukan pilihan perabot yang fungsional dan nyaman untuk melengkapi setiap sudut rumah.' }}</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="{{ route('public.perabot') }}" class="btn btn-light px-4 py-2 fw-semibold">Jelajahi Perabot</a>
            <a href="{{ route('public.galeri') }}" class="btn btn-light-outline px-4 py-2">Lihat Galeri</a>
        </div>
    </div>
</section>

<section>
    <div class="section-heading">
        <div><span class="eyebrow text-success">Pilihan untuk rumah</span><h2>Perabot terbaru</h2><p>Temukan produk pilihan untuk ruang yang lebih nyaman.</p></div>
        <a href="{{ route('public.perabot') }}" class="btn btn-outline-success d-none d-sm-inline-flex">Lihat semua</a>
    </div>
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
            <div class="col-12"><div class="empty-state">Produk perabot akan segera ditambahkan.</div></div>
        @endforelse
    </div>
</section>

@if($artikel->isNotEmpty())
    <section>
        <div class="section-heading">
            <div><span class="eyebrow text-success">Inspirasi & informasi</span><h2>Cerita seputar rumah</h2><p>Tips dan kabar terbaru dari Sarris Perabot.</p></div>
            <a href="{{ route('public.artikel') }}" class="btn btn-outline-success d-none d-sm-inline-flex">Baca artikel</a>
        </div>
        <div class="row g-4">
            @foreach($artikel as $item)
                <div class="col-md-4">
                    <a href="{{ route('public.artikel.show', ['article' => $item->slug]) }}" class="content-card-link">
                        <article class="content-card h-100">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="article-image" alt="{{ $item->judul }}">
                            @else
                                <div class="article-image d-flex align-items-center justify-content-center text-success fw-semibold">Sarris Perabot</div>
                            @endif
                            <div class="card-body">
                                <span class="eyebrow text-success">Artikel</span>
                                <h3>{{ $item->judul }}</h3>
                                <p class="text-secondary">{{ $item->ringkasan }}</p>
                                <span class="content-card-cta">Baca artikel <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </article>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endif

@if($profil)
    @php
        $whatsAppNumber = preg_replace('/\D+/', '', $profil->telepon ?? '');
        if (str_starts_with($whatsAppNumber, '0')) {
            $whatsAppNumber = '62' . substr($whatsAppNumber, 1);
        } elseif (str_starts_with($whatsAppNumber, '8')) {
            $whatsAppNumber = '62' . $whatsAppNumber;
        }
    @endphp
    <section id="profil-perusahaan" class="company-profile-section mt-5" aria-labelledby="company-profile-heading">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-4">
                <div class="company-profile-identity">
                    @if(filled($profil->logo))
                        <img src="{{ asset('storage/'.$profil->logo) }}" class="company-profile-logo" alt="Logo {{ $profil->nama_perusahaan }}">
                    @else
                        <span class="brand-mark company-profile-mark" aria-hidden="true">SP</span>
                    @endif
                    <span class="eyebrow text-success mb-0">Tentang kami</span>
                    <h2 id="company-profile-heading">{{ $profil->nama_perusahaan }}</h2>
                </div>
            </div>
            <div class="col-lg-8">
                <p class="company-profile-description">{{ $profil->deskripsi }}</p>
                @if(filled($profil->alamat) || filled($profil->telepon) || filled($profil->email))
                    <ul class="company-profile-details list-unstyled mb-4">
                        @if(filled($profil->alamat))
                            <li class="company-profile-contact-row">
                                <svg class="company-profile-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-11a7 7 0 1 0-14 0c0 5.75 7 11 7 11Z" />
                                    <circle cx="12" cy="10" r="2.25" />
                                </svg>
                                <div>
                                    <strong class="company-profile-contact-label">Alamat</strong>
                                    <address class="mb-0">{{ $profil->alamat }}</address>
                                </div>
                            </li>
                        @endif
                        @if(filled($profil->telepon))
                            <li class="company-profile-contact-row">
                                <svg class="company-profile-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 5.5A2.5 2.5 0 0 1 5 3h2.25a1 1 0 0 1 .97.76l1.02 4.1a1 1 0 0 1-.5 1.12l-1.6.9a11.05 11.05 0 0 0 5.98 5.98l.9-1.6a1 1 0 0 1 1.12-.5l4.1 1.02a1 1 0 0 1 .76.97V18a2.5 2.5 0 0 1-2.5 2.5h-.75C9.02 20.5 2.5 13.98 2.5 6.25V5.5Z" />
                                </svg>
                                <div>
                                    <strong class="company-profile-contact-label">Telepon</strong>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil->telepon) }}">{{ $profil->telepon }}</a>
                                </div>
                            </li>
                        @endif
                        @if(filled($profil->email))
                            <li class="company-profile-contact-row">
                                <svg class="company-profile-contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
                                </svg>
                                <div>
                                    <strong class="company-profile-contact-label">Email</strong>
                                    <a href="mailto:{{ $profil->email }}">{{ $profil->email }}</a>
                                </div>
                            </li>
                        @endif
                    </ul>
                @endif
                @if($whatsAppNumber !== '')
                    <a href="https://wa.me/{{ $whatsAppNumber }}" class="btn btn-brand company-profile-cta" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 11.5a8 8 0 0 1-11.9 6.96L4 20l1.54-3.77A8 8 0 1 1 20 11.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 9.25c.2-.45.42-.46.65-.46h.37c.12 0 .3.05.4.3l.55 1.35c.07.18.04.32-.08.48l-.4.47c-.13.15-.1.28-.02.42.35.6.88 1.12 1.5 1.47.14.08.27.1.42-.03l.55-.5c.14-.13.29-.16.47-.08l1.26.6c.2.1.3.2.3.35 0 .2-.13.83-.55 1.2-.38.34-.88.5-1.46.38-.6-.12-1.36-.4-2.3-1.22-.95-.82-1.57-1.82-1.76-2.45-.2-.63-.02-1.3.1-1.6Z" />
                        </svg>
                        Hubungi Kami via WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>
@endif
@endsection
