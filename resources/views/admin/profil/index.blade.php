@extends('layouts.admin')
@section('title','Profil Perusahaan')
@section('content')
<header class="mb-4"><span class="eyebrow text-success">Identitas bisnis</span><h1 class="admin-page-title">Profil Perusahaan</h1><p class="admin-page-subtitle">Informasi ini digunakan pada halaman depan website.</p></header>
<div class="admin-card admin-form"><form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="mb-3"><label for="nama_perusahaan" class="form-label">Nama Perusahaan</label><input id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan',$profil->nama_perusahaan ?? '') }}" class="form-control @error('nama_perusahaan') is-invalid @enderror" required>@error('nama_perusahaan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label for="deskripsi" class="form-label">Deskripsi</label><textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi',$profil->deskripsi ?? '') }}</textarea>@error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label for="alamat" class="form-label">Alamat</label><textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat',$profil->alamat ?? '') }}</textarea>@error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="row"><div class="col-md-6 mb-3"><label for="telepon" class="form-label">Telepon</label><input id="telepon" name="telepon" value="{{ old('telepon',$profil->telepon ?? '') }}" class="form-control @error('telepon') is-invalid @enderror">@error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-6 mb-3"><label for="email_perusahaan" class="form-label">Email</label><input id="email_perusahaan" type="email" name="email" value="{{ old('email',$profil->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
<div class="mb-4"><label for="logo" class="form-label">Logo Perusahaan</label><input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="form-control @error('logo') is-invalid @enderror">@error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<button class="btn btn-brand px-4">Simpan Profil</button>
</form></div>
@endsection
