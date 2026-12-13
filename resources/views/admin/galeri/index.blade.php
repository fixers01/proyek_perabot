@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<header class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div><span class="eyebrow text-success">Ruang dan inspirasi</span><h1 class="admin-page-title">Galeri Ruangan</h1><p class="admin-page-subtitle">Atur inspirasi ruangan dan pilih perabot yang ditampilkan pada detailnya.</p></div>
    <a href="{{ route('galeri.create') }}" class="btn btn-brand">Tambah Inspirasi</a>
</header>
<div class="admin-card p-0"><div class="table-responsive">
    <table class="table admin-table">
        <thead><tr><th>Foto</th><th>Judul</th><th>Keterangan</th><th>Perabot terkait</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($galeri as $item)
                <tr>
                    <td><img src="{{ str_ends_with($item->gambar, '.svg') ? asset('images/'.$item->gambar) : asset('storage/'.$item->gambar) }}" class="admin-thumb" alt="{{ $item->judul }}"></td>
                    <td class="fw-semibold">{{ $item->judul }}</td>
                    <td class="text-secondary">{{ $item->keterangan ?: '—' }}</td>
                    <td>{{ $item->perabot_count }} produk</td>
                    <td class="text-nowrap"><a href="{{ route('galeri.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Ubah</a> <form method="POST" action="{{ route('galeri.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state m-3">Belum ada inspirasi ruangan. Tambahkan inspirasi pertama Anda.</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-4">{{ $galeri->links() }}</div>
@endsection
