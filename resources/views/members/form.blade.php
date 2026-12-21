@extends('layouts.app')

@section('title', $member->exists ? 'Ubah Anggota' : 'Tambah Anggota')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">KOMUNITAS PEMBACA</span>
            <h1>{{ $member->exists ? 'Ubah data anggota' : 'Tambah anggota baru' }}</h1>
            <p>Informasi akun digunakan untuk masuk ke LIBRAVA.</p>
        </div>
        <a class="button button-outline" href="{{ route('members.index') }}">← Kembali</a>
    </section>
    <section class="panel form-panel">
        <form class="form-grid" method="POST"
            action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}">
            @csrf
            @if ($member->exists)
                @method('PUT')
            @endif
            <div class="form-field form-span"><label class="field-label" for="name">Nama lengkap</label><input
                    id="name" class="form-input" name="name" value="{{ old('name', $member->name) }}" required>
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="username">Username</label><input id="username"
                    class="form-input" name="username" value="{{ old('username', $member->username) }}" required>
                @error('username')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="nim">NIM <span
                        class="muted-copy">(opsional)</span></label><input id="nim" class="form-input" name="nim"
                    value="{{ old('nim', $member->nim) }}">
                @error('nim')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="email">Email</label><input id="email"
                    class="form-input" name="email" type="email" value="{{ old('email', $member->email) }}"></div>
            <div class="form-field"><label class="field-label" for="phone">Nomor telepon</label><input id="phone"
                    class="form-input" name="phone" value="{{ old('phone', $member->phone) }}"></div>
            <div class="form-field form-span"><label class="field-label" for="address">Alamat</label>
                <textarea id="address" class="form-input" name="address" rows="3">{{ old('address', $member->address) }}</textarea>
            </div>
            <div class="form-field"><label class="field-label" for="password">Password
                    {{ $member->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <div class="password-control"><input id="password" class="form-input" name="password" type="password"
                        {{ $member->exists ? '' : 'required' }} autocomplete="new-password"><button class="password-toggle"
                        type="button" data-password-toggle data-password-target="password" aria-label="Tampilkan password"
                        aria-pressed="false">Tampilkan</button></div>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="password_confirmation">Konfirmasi password</label>
                <div class="password-control"><input id="password_confirmation" class="form-input"
                        name="password_confirmation" type="password" {{ $member->exists ? '' : 'required' }}
                        autocomplete="new-password"><button class="password-toggle" type="button" data-password-toggle
                        data-password-target="password_confirmation" aria-label="Tampilkan password"
                        aria-pressed="false">Tampilkan</button></div>
            </div>
            <div class="form-actions form-span"><a class="button button-outline"
                    href="{{ route('members.index') }}">Batal</a><button class="button button-primary"
                    type="submit">{{ $member->exists ? 'Simpan perubahan' : 'Simpan anggota' }} <span>→</span></button>
            </div>
        </form>
    </section>
@endsection
