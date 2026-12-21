@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">KOLEKSI PERPUSTAKAAN</span>
            <h1>Manajemen buku</h1>
            <p>Kelola koleksi dan ketersediaan buku LIBRAVA.</p>
        </div>
        <a class="button button-primary" href="{{ route('books.create') }}"><span>＋</span> Tambah buku</a>
    </section>
    <section class="panel">
        <div class="panel-heading panel-heading-wrap">
            <div><span class="eyebrow">DAFTAR KOLEKSI</span>
                <h2>{{ $books->total() }} judul buku</h2>
            </div>
            <form class="table-search" method="GET" action="{{ route('books.index') }}"><input name="q"
                    value="{{ $search }}" placeholder="Cari judul atau penulis"><button aria-label="Cari">⌕</button>
            </form>
        </div>
        @if ($books->isEmpty())
            <div class="empty-state"><span>▤</span><strong>Belum ada data buku</strong>
                <p>Tambahkan koleksi buku pertama untuk memulai.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>JUDUL BUKU</th>
                            <th>KATEGORI</th>
                            <th>PENULIS</th>
                            <th>STOK</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td><span class="table-book">
                                        @if ($book->cover_path)
                                            <img class="mini-cover-image" src="{{ asset('storage/' . $book->cover_path) }}"
                                            alt="Cover {{ $book->title }}">@else<img class="mini-cover mini-logo"
                                                src="{{ asset('images/librava-icon.png') }}" alt="Logo LIBRAVA">
                                        @endif
                                        <strong>
                                            {{ $book->title }}</strong>
                                    </span></td>
                                <td>{{ $book->category?->name ?? 'Umum' }}</td>
                                <td>{{ $book->author }}</td>
                                <td><span
                                        class="stock-pill {{ $book->stock < 1 ? 'stock-empty' : '' }}">{{ $book->stock }}
                                        tersedia</span></td>
                                <td>
                                    <div class="row-actions"><a class="action-link"
                                            href="{{ route('books.edit', $book) }}">Ubah</a>
                                        <form method="POST" action="{{ route('books.destroy', $book) }}"
                                            onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button
                                                class="action-link action-danger" type="submit">Hapus</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $books->links() }}</div>
        @endif
    </section>
    <section class="panel category-panel">
        <div class="panel-heading">
            <div><span class="eyebrow">PENGELOMPOKAN KOLEKSI</span>
                <h2>Kategori buku</h2>
            </div>
        </div>
        <form class="category-create" method="POST" action="{{ route('categories.store') }}">@csrf<input
                class="form-input" name="name" placeholder="Nama kategori baru" required><input class="form-input"
                name="description" placeholder="Deskripsi singkat (opsional)"><button class="button button-dark"
                type="submit">Tambah kategori</button></form>
        <div class="category-chips">
            @forelse ($categories as $category)
                <span class="category-chip">{{ $category->name }}<form method="POST"
                        action="{{ route('categories.destroy', $category) }}"
                        onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button
                        aria-label="Hapus {{ $category->name }}">×</button></form></span>@empty<span
                    class="muted-copy">Belum ada kategori.</span>
            @endforelse
        </div>
    </section>
@endsection
