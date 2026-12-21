@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">AKUN LIBRAVA</span>
            <h1>Profil saya</h1>
            <p>Perbarui informasi kontak dan keamanan akunmu.</p>
        </div>
    </section>
    <section class="panel profile-panel">
        <div class="profile-heading"><span
                class="avatar avatar-profile">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <div>
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ auth()->user()->nim ?: auth()->user()->username }} · Anggota LIBRAVA</p>
            </div>
        </div>
        <form class="form-grid" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
            <div class="form-field form-span"><label class="field-label" for="name">Nama lengkap</label><input
                    id="name" class="form-input" name="name" value="{{ old('name', auth()->user()->name) }}"
                    required>
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="phone">Nomor telepon</label><input id="phone"
                    class="form-input" name="phone" value="{{ old('phone', auth()->user()->phone) }}"></div>
            <div class="form-field form-span"><label class="field-label" for="address">Alamat</label>
                <textarea id="address" class="form-input" name="address" rows="3">{{ old('address', auth()->user()->address) }}</textarea>
            </div>
            <div class="form-field"><label class="field-label" for="password">Password baru <span
                        class="muted-copy">(opsional)</span></label>
                <div class="password-control"><input id="password" class="form-input" name="password" type="password"
                        autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle
                        data-password-target="password" aria-label="Tampilkan password"
                        aria-pressed="false">Tampilkan</button></div>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="password_confirmation">Konfirmasi password</label>
                <div class="password-control"><input id="password_confirmation" class="form-input"
                        name="password_confirmation" type="password" autocomplete="new-password"><button
                        class="password-toggle" type="button" data-password-toggle
                        data-password-target="password_confirmation" aria-label="Tampilkan password"
                        aria-pressed="false">Tampilkan</button></div>
            </div>
            <div class="form-actions form-span"><button class="button button-primary" type="submit">Simpan profil
                    <span>→</span></button></div>
        </form>
    </section>
@endsection
