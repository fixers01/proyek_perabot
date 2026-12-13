@extends('layouts.admin')
@section('title','Ubah Artikel')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Konten website</span><h1 class="admin-page-title">Ubah Artikel</h1><p class="admin-page-subtitle">Perbarui artikel “{{ $article->judul }}”.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('artikel.update',$article) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.artikel._form',['article'=>$article])</form></div>
@endsection
