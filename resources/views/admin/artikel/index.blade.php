@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
<header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><span class="eyebrow text-success">Konten website</span><h1 class="admin-page-title">Artikel & Berita</h1><p class="admin-page-subtitle">Bagikan tips, informasi, dan kabar terbaru.</p></div>
    <a href="{{ route('artikel.create') }}" class="btn btn-brand">Tulis Artikel</a>
</header>
<form method="GET" action="{{ route('artikel.index') }}" class="listing-toolbar admin-search-toolbar mb-3">
    <label for="admin-article-search" class="visually-hidden">Cari artikel admin</label>
    <input id="admin-article-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul atau isi artikel..." maxlength="100">
    <button class="btn btn-brand" type="submit">Cari</button>
    @if($search !== '')
        <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>
<p class="search-summary">Menampilkan {{ $artikel->count() }} dari {{ $artikel->total() }} artikel.</p>
<div class="admin-card p-0"><div class="table-responsive">
    <table class="table admin-table">
        <thead><tr><th>Judul Artikel</th><th>Status</th><th>Tanggal dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($artikel as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->judul }}<div class="small text-secondary fw-normal mt-1">{{ $item->ringkasan }}</div></td>
                    <td><span class="badge rounded-pill {{ $item->aktif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-secondary">{{ $item->created_at->format('d M Y') }}</td>
                    <td class="text-nowrap"><a href="{{ route('artikel.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a> <form method="POST" action="{{ route('artikel.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="4"><div class="empty-state m-3">{{ $search !== '' ? 'Tidak ada artikel yang cocok dengan pencarian.' : 'Belum ada artikel. Buat artikel pertama untuk halaman website Anda.' }}</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-4">{{ $artikel->links() }}</div>
@endsection
