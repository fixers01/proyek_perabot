@extends('layouts.admin')
@section('title', 'Ubah Perabot')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Katalog produk</span><h1 class="admin-page-title">Ubah Perabot</h1><p class="admin-page-subtitle">Perbarui informasi {{ $perabot->nama_perabot }}.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('perabot.update', $perabot) }}" enctype="multipart/form-data">@csrf @method('PUT')
@include('admin.perabot._form', ['perabot' => $perabot])
</form></div>
@endsection
