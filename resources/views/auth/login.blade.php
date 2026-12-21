@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="login-layout">
        <div class="login-intro">
            <span class="eyebrow eyebrow-light">SELAMAT DATANG DI LIBRAVA</span>
            <h1>Setiap buku membuka dunia yang baru.</h1>
            <p>Masuk ke ruang baca digitalmu. Temukan koleksi, kelola peminjaman, dan lanjutkan cerita yang kamu mulai.</p>
            <div class="login-decoration"><span>“</span>
                <p>Books are a uniquely portable magic.</p><small>— Stephen King</small>
            </div>
            <div class="login-orbit orbit-one"></div>
            <div class="login-orbit orbit-two"></div>
        </div>
        <div class="login-panel">
            <a class="brand login-brand" href="{{ route('catalog') }}"><img class="brand-mark"
                    src="{{ asset('images/librava-icon.png') }}" alt="Logo LIBRAVA"><strong>LIBRAVA</strong></a>
            <div class="login-heading"><span class="eyebrow">AKUN PERPUSTAKAAN</span>
                <h2>Senang melihatmu lagi</h2>
                <p>Gunakan username atau NIM untuk melanjutkan.</p>
            </div>
            <form class="form-stack" method="POST" action="{{ route('login.store') }}">
                @csrf
                <label class="field-label" for="identity">Username atau NIM</label>
                <input id="identity" name="identity" class="form-input" value="{{ old('identity') }}"
                    placeholder="Masukkan username / NIM" autocomplete="username" required>
                @error('identity')
                    <span class="field-error">{{ $message }}</span>
                @enderror
                <label class="field-label" for="password">Password</label>
                <div class="password-control">
                    <input id="password" name="password" type="password" class="form-input" placeholder="Masukkan password"
                        autocomplete="current-password" required>
                    <button class="password-toggle" type="button" data-password-toggle data-password-target="password"
                        aria-label="Tampilkan password" aria-pressed="false">Tampilkan</button>
                </div>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
                <label class="remember-row"><input type="checkbox" name="remember" value="1"> <span>Ingat
                        saya</span></label>
                <button class="button button-primary button-wide" type="submit">Masuk ke akun <span>→</span></button>
            </form>
            <p class="login-foot">Belum punya akun? Hubungi administrator perpustakaan.</p>
            <a class="back-link" href="{{ route('catalog') }}">← Kembali ke katalog</a>
        </div>
    </section>
@endsection
