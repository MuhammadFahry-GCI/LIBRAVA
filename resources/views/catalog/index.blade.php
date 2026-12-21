@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
    <section class="catalog-hero">
        <div class="catalog-copy"><span class="eyebrow eyebrow-light">TEMUKAN BACAAN BERIKUTNYA</span>
            <h1>Jelajahi dunia,<br>lewat halaman buku.</h1>
            <p>Koleksi cerita, gagasan, dan pengetahuan untuk menemani setiap langkahmu.</p>
            <form class="catalog-search" action="{{ route('catalog') }}" method="GET"><span>⌕</span><input type="search"
                    name="q" value="{{ $search }}" placeholder="Cari judul, penulis, atau kategori..."><button
                    type="submit">Cari buku</button></form>
        </div>
        <div class="catalog-art"><span class="catalog-art-circle"></span><span
                class="floating-book floating-book-back">IDEAS<br><b>TO LIVE BY</b></span><span
                class="floating-book floating-book-front">THE ART<br><b>OF READING</b></span><span class="art-caption">a
                good story<br>stays with you</span></div>
    </section>
    <section class="catalog-section">
        <div class="catalog-heading">
            <div><span class="eyebrow">KOLEKSI PERPUSTAKAAN</span>
                <h2>Buku pilihan untukmu</h2>
                <p>{{ $books->total() }} judul tersedia di katalog</p>
            </div>
            <form method="GET" action="{{ route('catalog') }}" class="category-filter"><input type="hidden"
                    name="q" value="{{ $search }}"><label for="category">Kategori</label><select id="category"
                    name="category" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        @if ($books->isEmpty())
            <div class="panel empty-state"><span>⌕</span><strong>Buku belum ditemukan</strong>
                <p>Coba kata kunci atau kategori lain.</p><a class="text-link" href="{{ route('catalog') }}">Hapus filter
                    <span>→</span></a>
            </div>
        @else
            <div class="book-grid">
                @foreach ($books as $book)
                    <article class="book-card">
                        <div
                            class="book-cover cover-{{ $loop->index % 4 }} {{ $book->cover_path ? 'book-cover-photo' : '' }}">
                            @if ($book->cover_path)
                                <img class="book-cover-image" src="{{ asset('storage/' . $book->cover_path) }}"
                                    alt="Cover {{ $book->title }}" loading="lazy">
                            @else
                                <span class="cover-brand">LIBRAVA <i>EDISI PILIHAN</i></span>
                                <div class="cover-title">{{ $book->title }}</div><span
                                    class="cover-author">{{ $book->author }}</span><span class="cover-lines"></span>
                            @endif
                        </div>
                        <div class="book-card-info"><span
                                class="book-category">{{ $book->category?->name ?? 'Koleksi umum' }}</span>
                            <h3>{{ $book->title }}</h3>
                            <p>{{ $book->author }}@if ($book->published_year)
                                    <span>·</span> {{ $book->published_year }}
                                @endif
                            </p>
                            <details class="book-synopsis">
                                <summary><span aria-hidden="true">✦</span> Baca sinopsis <span class="synopsis-chevron"
                                        aria-hidden="true">⌄</span></summary>
                                <p>{{ $book->synopsis ?: 'Sinopsis belum tersedia untuk buku ini.' }}</p>
                            </details>
                            <div class="book-card-bottom"><span
                                    class="{{ $book->stock > 0 ? 'availability' : 'availability unavailable' }}"><i></i>{{ $book->stock > 0 ? 'Tersedia' : 'Sedang dipinjam' }}</span><span
                                    class="stock-count">{{ $book->stock }} buku</span></div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $books->links() }}</div>
        @endif
    </section>
@endsection
