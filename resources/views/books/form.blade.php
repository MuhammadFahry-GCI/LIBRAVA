@extends('layouts.app')

@section('title', $book->exists ? 'Ubah Buku' : 'Tambah Buku')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">KOLEKSI PERPUSTAKAAN</span>
            <h1>{{ $book->exists ? 'Ubah data buku' : 'Tambah buku baru' }}</h1>
            <p>Lengkapi detail buku di bawah ini.</p>
        </div>
        <a class="button button-outline" href="{{ route('books.index') }}">← Kembali</a>
    </section>
    <section class="panel form-panel">
        <form class="form-grid" method="POST" enctype="multipart/form-data"
            action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
            @csrf
            @if ($book->exists)
                @method('PUT')
            @endif
            <div class="form-field form-span"><label class="field-label" for="title">Judul buku</label><input
                    id="title" class="form-input" name="title" value="{{ old('title', $book->title) }}" required>
                @error('title')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="author">Penulis</label><input id="author"
                    class="form-input" name="author" value="{{ old('author', $book->author) }}" required>
                @error('author')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="category_id">Kategori</label><select id="category_id"
                    class="form-input" name="category_id">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-field form-span"><label class="field-label" for="synopsis">Sinopsis buku <span
                        class="muted-copy">(opsional · tampil sebagai cuplikan di katalog)</span></label>
                <textarea id="synopsis" class="form-input synopsis-input" name="synopsis" rows="5" maxlength="5000"
                    placeholder="Ceritakan gambaran singkat dan hal menarik dari buku ini...">{{ old('synopsis', $book->synopsis) }}</textarea>
                @error('synopsis')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field"><label class="field-label" for="publisher">Penerbit</label><input id="publisher"
                    class="form-input" name="publisher" value="{{ old('publisher', $book->publisher) }}"></div>
            <div class="form-field"><label class="field-label" for="published_year">Tahun terbit</label><input
                    id="published_year" class="form-input" name="published_year" type="number" min="1000"
                    max="{{ now()->year }}" value="{{ old('published_year', $book->published_year) }}"></div>
            <div class="form-field"><label class="field-label" for="stock">Stok tersedia</label><input id="stock"
                    class="form-input" name="stock" type="number" min="0"
                    value="{{ old('stock', $book->stock ?? 0) }}" required>
                @error('stock')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-field form-span">
                <label class="field-label" for="cover">Cover buku <span class="muted-copy">(opsional · JPG, PNG, atau
                        WebP · maks. 2 MB)</span></label>
                <input id="cover" class="form-input file-input" name="cover" type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-cover-input>
                @error('cover')
                    <span class="field-error">{{ $message }}</span>
                @enderror
                <div class="cover-preview-wrap" data-cover-preview-wrap @if (!$book->cover_path) hidden @endif>
                    <img class="cover-preview" data-cover-preview
                        src="{{ $book->cover_path ? asset('storage/' . $book->cover_path) : '' }}"
                        alt="Pratinjau cover buku">
                    <span>Pratinjau cover</span>
                </div>
            </div>
            <div class="form-actions form-span"><a class="button button-outline"
                    href="{{ route('books.index') }}">Batal</a><button class="button button-primary"
                    type="submit">{{ $book->exists ? 'Simpan perubahan' : 'Simpan buku' }} <span>→</span></button></div>
        </form>
    </section>
@endsection
