@extends('layouts.admin')
@section('title','Tambah Inspirasi Ruangan')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Ruang dan inspirasi</span><h1 class="admin-page-title">Tambah Inspirasi Ruangan</h1><p class="admin-page-subtitle">Pilih gambar ruangan dan hubungkan dengan produk perabot yang sesuai.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('galeri.store') }}" enctype="multipart/form-data">@csrf @include('admin.galeri._form')</form></div>
@endsection
