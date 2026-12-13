@extends('layouts.admin')
@section('title', 'Tambah Perabot')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Katalog produk</span><h1 class="admin-page-title">Tambah Perabot</h1><p class="admin-page-subtitle">Lengkapi detail produk di bawah ini.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('perabot.store') }}" enctype="multipart/form-data">@csrf
@include('admin.perabot._form')
</form></div>
@endsection
