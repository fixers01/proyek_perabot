@extends('layouts.admin')
@section('title', 'Data Perabot')
@section('content')
<header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><span class="eyebrow text-success">Katalog produk</span><h1 class="admin-page-title">Data Perabot</h1><p class="admin-page-subtitle">Kelola nama, bahan, ukuran, keterangan, harga, dan gambar perabot.</p></div>
    <div class="d-flex flex-wrap gap-2 admin-page-actions"><a href="{{ route('admin.perabot.report') }}" class="btn btn-outline-success" target="_blank" rel="noopener">Preview PDF</a><a href="{{ route('perabot.create') }}" class="btn btn-brand">Tambah Perabot</a></div>
</header>
<form method="GET" action="{{ route('perabot.index') }}" class="listing-toolbar admin-search-toolbar mb-3">
    <label for="admin-product-search" class="visually-hidden">Cari data perabot</label>
    <input id="admin-product-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama, bahan, atau ukuran..." maxlength="100">
    <button class="btn btn-brand" type="submit">Cari</button>
    @if($search !== '')
        <a href="{{ route('perabot.index') }}" class="btn btn-outline-secondary">Reset</a>
    @endif
</form>
<p class="search-summary">Menampilkan {{ $perabot->count() }} dari {{ $perabot->total() }} perabot.</p>
<div class="admin-card p-0">
    <div class="table-responsive">
        <table class="table admin-table">
            <thead><tr><th>ID Perabot</th><th>Gambar</th><th>Nama Perabot</th><th>Bahan</th><th>Ukuran</th><th>Harga</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($perabot as $item)
                    <tr>
                        <td class="text-secondary">#{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td><img src="{{ str_starts_with($item->gambar, 'perabot-placeholder') ? asset('images/'.$item->gambar) : asset('storage/'.$item->gambar) }}" width="58" height="58" class="admin-thumb" alt="{{ $item->nama_perabot }}"></td>
                        <td class="fw-semibold">{{ $item->nama_perabot }}</td>
                        <td>{{ $item->bahan }}</td>
                        <td>{{ $item->ukuran }}</td>
                        <td class="fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('perabot.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                            <form method="POST" action="{{ route('perabot.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus data perabot ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state m-3">{{ $search !== '' ? 'Tidak ada perabot yang cocok dengan pencarian.' : 'Belum ada data perabot. Tambahkan produk pertama Anda.' }}</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $perabot->links() }}</div>
@endsection
