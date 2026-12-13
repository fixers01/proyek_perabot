@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><span class="eyebrow text-success">Ringkasan sistem</span><h1 class="admin-page-title">Dashboard</h1><p class="admin-page-subtitle">Selamat datang kembali, {{ session('admin_name', 'Administrator') }}.</p></div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary" target="_blank">Lihat Website</a>
</header>
<div class="row g-3">
    <div class="col-sm-6 col-xl-3"><a href="{{ route('perabot.index') }}" class="text-decoration-none"><div class="stat-card"><div class="stat-card-label">Total Perabot</div><div class="stat-card-value">{{ $jumlahPerabot }}</div></div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('artikel.index') }}" class="text-decoration-none"><div class="stat-card"><div class="stat-card-label">Artikel & Berita</div><div class="stat-card-value">{{ $jumlahArtikel }}</div></div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('galeri.index') }}" class="text-decoration-none"><div class="stat-card"><div class="stat-card-label">Foto Galeri</div><div class="stat-card-value">{{ $jumlahGaleri }}</div></div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('profil.index') }}" class="text-decoration-none"><div class="stat-card"><div class="stat-card-label">Profil Perusahaan</div><div class="stat-card-value">{{ $jumlahProfil }}</div></div></a></div>
</div>
<section class="admin-card mt-4">
    <h2 class="admin-card-title">Akses cepat</h2>
    <p class="text-secondary">Kelola informasi yang tampil di halaman website.</p>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('perabot.create') }}" class="btn btn-brand">Tambah Perabot</a>
        <a href="{{ route('artikel.create') }}" class="btn btn-outline-success">Tulis Artikel</a>
        <a href="{{ route('galeri.create') }}" class="btn btn-outline-success">Tambah Foto Galeri</a>
        <a href="{{ route('admin.perabot.report') }}" class="btn btn-outline-secondary" target="_blank" rel="noopener">Preview Laporan PDF</a>
    </div>
</section>
@endsection
