@extends('layouts.admin')
@section('title','Tambah Artikel')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Konten website</span><h1 class="admin-page-title">Tulis Artikel</h1><p class="admin-page-subtitle">Buat artikel atau berita untuk pengunjung website.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('artikel.store') }}" enctype="multipart/form-data">@csrf @include('admin.artikel._form')</form></div>
@endsection
