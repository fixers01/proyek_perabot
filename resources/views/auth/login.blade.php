@extends('layouts.app')
@section('title', 'Login Administrator')
@section('content')
<div class="login-wrap">
    <div class="row justify-content-center w-100">
        <div class="col-lg-9 col-xl-8">
            <div class="login-card">
                <div class="row g-0">
                    <div class="col-md-5">
                        <aside class="login-aside d-flex flex-column justify-content-between">
                            <div>
                                <img class="brand-logo login-brand-logo mb-4" src="{{ asset('images/favicon.jpeg') }}" alt="Logo Sarris Perabot">
                                <span class="eyebrow d-block">Ruang admin</span>
                                <h1 class="h2 fw-bold mb-3">Kelola toko dengan lebih mudah.</h1>
                                <p>Masuk untuk mengatur katalog perabot, artikel, galeri, dan profil perusahaan.</p>
                            </div>
                            <small class="text-white-50">Sarris Perabot · Panel Administrator</small>
                        </aside>
                    </div>
                    <div class="col-md-7">
                        <div class="login-form">
                            <span class="eyebrow text-success">Selamat datang kembali</span>
                            <h2 class="h3 fw-bold mb-2">Login administrator</h2>
                            <p class="text-secondary mb-4">Masukkan email dan password akun admin Anda.</p>
                            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                            <form method="POST" action="{{ route('login.process') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <input id="password" type="password" name="password" autocomplete="current-password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <button class="btn btn-brand w-100 py-2">Masuk ke Dashboard</button>
                            </form>
                            <p class="small text-secondary mt-4 mb-0">Demo lokal: <strong>admin@perabot.local</strong> · <strong>admin123</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
