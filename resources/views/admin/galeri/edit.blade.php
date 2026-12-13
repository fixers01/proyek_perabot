@extends('layouts.admin')
@section('title','Ubah Inspirasi Ruangan')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Ruang dan inspirasi</span><h1 class="admin-page-title">Ubah Inspirasi Ruangan</h1><p class="admin-page-subtitle">Perbarui gambar dan pilihan perabot untuk “{{ $gallery->judul }}”.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('galeri.update',$gallery) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.galeri._form',['gallery'=>$gallery])</form></div>
@endsection
