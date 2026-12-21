@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">SIRKULASI BUKU</span>
            <h1>Peminjaman & pengembalian</h1>
            <p>Catat transaksi dan pantau status pengembalian buku.</p>
        </div>
        <a class="button button-outline" href="{{ route('reports.index') }}">▧ Laporan transaksi</a>
    </section>
    <section class="panel loan-form-panel" id="new-loan">
        <div class="panel-heading">
            <div><span class="eyebrow">TRANSAKSI BARU</span>
                <h2>Catat peminjaman buku</h2>
            </div><span class="stat-icon icon-cream">＋</span>
        </div>
        @if ($members->isEmpty() || $books->isEmpty())
            <div class="notice">Pastikan sudah ada anggota dan buku dengan stok tersedia sebelum mencatat peminjaman. <a
                    href="{{ route('books.index') }}">Kelola koleksi</a></div>
        @else
            <form class="loan-form" method="POST" action="{{ route('loans.store') }}">@csrf
                <div class="form-field"><label class="field-label" for="user_id">Anggota</label><select id="user_id"
                        name="user_id" class="form-input" required>
                        <option value="">Pilih anggota</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('user_id') == $member->id)>
                                {{ $member->name }}{{ $member->nim ? ' · ' . $member->nim : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field"><label class="field-label" for="book_id">Buku</label><select id="book_id"
                        name="book_id" class="form-input" required>
                        <option value="">Pilih buku tersedia</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>{{ $book->title }} · stok
                                {{ $book->stock }}</option>
                        @endforeach
                    </select></div>
                <div class="form-field"><label class="field-label" for="due_date">Batas pengembalian</label><input
                        id="due_date" class="form-input" type="date" name="due_date" min="{{ today()->toDateString() }}"
                        value="{{ old('due_date', today()->addDays(7)->toDateString()) }}" required></div>
                <button type="submit" class="button button-primary">Simpan transaksi <span>→</span></button>
            </form>
        @endif
    </section>
    <section class="panel">
        <div class="panel-heading panel-heading-wrap">
            <div><span class="eyebrow">SEMUA TRANSAKSI</span>
                <h2>Riwayat sirkulasi</h2>
            </div>
            <form class="table-search" method="GET" action="{{ route('loans.index') }}"><input name="q"
                    value="{{ $search }}" placeholder="Cari nama / judul buku"><button aria-label="Cari">⌕</button>
            </form>
        </div>
        @if ($loans->isEmpty())
            <div class="empty-state"><span>⇄</span><strong>Belum ada transaksi</strong>
                <p>Transaksi yang dicatat akan ditampilkan di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ANGGOTA</th>
                            <th>BUKU</th>
                            <th>TGL. PINJAM</th>
                            <th>BATAS KEMBALI</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            @php($overdue = $loan->status === 'borrowed' && $loan->due_date->lt(today()))
                            <tr>
                                <td><span class="table-person"><span
                                            class="avatar avatar-table">{{ strtoupper(substr($loan->member->name, 0, 1)) }}</span><span><strong>{{ $loan->member->name }}</strong><small>{{ $loan->member->nim ?: $loan->member->username }}</small></span></span>
                                </td>
                                <td>{{ $loan->book->title }}</td>
                                <td>{{ $loan->loan_date->format('d M Y') }}</td>
                                <td>{{ $loan->due_date->format('d M Y') }}</td>
                                <td><span
                                        class="status {{ $loan->status === 'returned' ? 'status-muted' : ($overdue ? 'status-danger' : 'status-active') }}">{{ $loan->status === 'returned' ? 'Dikembalikan' : ($overdue ? 'Terlambat' : 'Dipinjam') }}</span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="action-link" href="{{ route('loans.receipt', $loan) }}">Bukti</a>
                                        @if ($loan->status === 'borrowed')
                                            <form id="return-form-{{ $loan->id }}" method="POST"
                                                action="{{ route('loans.return', $loan) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="button button-return" type="button" data-return-confirm-open
                                                    aria-haspopup="dialog"
                                                    aria-controls="return-confirm-{{ $loan->id }}"><span
                                                        aria-hidden="true">↩</span>Kembalikan</button>
                                            </form>
                                        @else
                                            <span class="muted-copy">{{ $loan->returned_at?->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                    @if ($loan->status === 'borrowed')
                                        <dialog class="return-confirm" id="return-confirm-{{ $loan->id }}"
                                            data-return-confirm aria-labelledby="return-confirm-title-{{ $loan->id }}">
                                            <div class="return-confirm-heading">
                                                <span class="return-confirm-icon" aria-hidden="true">↩</span>
                                                <div><span class="eyebrow">KONFIRMASI PENGEMBALIAN</span>
                                                    <h2 id="return-confirm-title-{{ $loan->id }}">Kembalikan buku?</h2>
                                                </div>
                                            </div>
                                            <p>Catat pengembalian <strong>{{ $loan->book->title }}</strong> dari anggota
                                                <strong>{{ $loan->member->name }}</strong>?</p>
                                            <div class="return-confirm-actions">
                                                <button class="button button-outline" type="button"
                                                    data-return-confirm-cancel>Batal</button>
                                                <button class="button button-return" type="submit"
                                                    form="return-form-{{ $loan->id }}"><span
                                                        aria-hidden="true">↩</span>Ya, kembalikan</button>
                                            </div>
                                            <button class="return-confirm-close" type="button" data-return-confirm-cancel
                                                aria-label="Tutup konfirmasi">×</button>
                                        </dialog>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $loans->links() }}</div>
        @endif
    </section>
@endsection
