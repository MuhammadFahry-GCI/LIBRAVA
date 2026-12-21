@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">KOMUNITAS PEMBACA</span>
            <h1>Manajemen anggota</h1>
            <p>Kelola akun dan informasi anggota perpustakaan.</p>
        </div>
        <a class="button button-primary" href="{{ route('members.create') }}"><span>＋</span> Tambah anggota</a>
    </section>
    <section class="panel">
        <div class="panel-heading panel-heading-wrap">
            <div><span class="eyebrow">DAFTAR ANGGOTA</span>
                <h2>{{ $members->total() }} anggota terdaftar</h2>
            </div>
            <form class="table-search" method="GET" action="{{ route('members.index') }}"><input name="q"
                    value="{{ $search }}" placeholder="Cari nama atau NIM"><button aria-label="Cari">⌕</button></form>
        </div>
        @if ($members->isEmpty())
            <div class="empty-state"><span>♙</span><strong>Belum ada anggota</strong>
                <p>Tambahkan anggota untuk mencatat peminjaman.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ANGGOTA</th>
                            <th>NIM / USERNAME</th>
                            <th>KONTAK</th>
                            <th>BERGABUNG</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td><span class="table-person"><span
                                            class="avatar avatar-table">{{ strtoupper(substr($member->name, 0, 1)) }}</span><span><strong>{{ $member->name }}</strong><small>{{ $member->email ?: 'Belum ada email' }}</small></span></span>
                                </td>
                                <td>{{ $member->nim ?: $member->username }}</td>
                                <td>{{ $member->phone ?: '—' }}</td>
                                <td>{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="row-actions"><a class="action-link"
                                            href="{{ route('members.edit', $member) }}">Ubah</a>
                                        <form method="POST" action="{{ route('members.destroy', $member) }}"
                                            onsubmit="return confirm('Hapus anggota ini?')">@csrf @method('DELETE')<button
                                                class="action-link action-danger" type="submit">Hapus</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $members->links() }}</div>
        @endif
    </section>
@endsection
