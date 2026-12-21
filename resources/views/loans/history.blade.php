@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
    <section class="welcome-row">
        <div><span class="eyebrow">JEJAK BACAANMU</span>
            <h1>Riwayat peminjaman</h1>
            <p>Semua cerita yang pernah kamu bawa pulang ada di sini.</p>
        </div>
        <a class="button button-primary" href="{{ route('catalog') }}">Jelajahi katalog <span>→</span></a>
    </section>
    <section class="panel">
        <div class="panel-heading">
            <div><span class="eyebrow">DAFTAR PEMINJAMAN</span>
                <h2>{{ $loans->total() }} transaksi</h2>
            </div>
        </div>
        @if ($loans->isEmpty())
            <div class="empty-state"><span>◷</span><strong>Belum ada riwayat</strong>
                <p>Buku yang kamu pinjam akan muncul di sini.</p><a class="button button-outline"
                    href="{{ route('catalog') }}">Lihat katalog</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>BUKU</th>
                            <th>TANGGAL PINJAM</th>
                            <th>BATAS PENGEMBALIAN</th>
                            <th>TANGGAL KEMBALI</th>
                            <th>STATUS</th>
                            <th>BUKTI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            @php($overdue = $loan->status === 'borrowed' && $loan->due_date->lt(today()))
                            <tr>
                                <td><span class="table-book"><img class="mini-cover mini-logo"
                                            src="{{ asset('images/librava-icon.png') }}"
                                            alt="Logo LIBRAVA"><span><strong>{{ $loan->book->title }}</strong><small>{{ $loan->book->author }}</small></span></span>
                                </td>
                                <td>{{ $loan->loan_date->format('d M Y') }}</td>
                                <td>{{ $loan->due_date->format('d M Y') }}</td>
                                <td>{{ $loan->returned_at?->format('d M Y') ?? '—' }}</td>
                                <td><span
                                        class="status {{ $loan->status === 'returned' ? 'status-muted' : ($overdue ? 'status-danger' : 'status-active') }}">{{ $loan->status === 'returned' ? 'Dikembalikan' : ($overdue ? 'Terlambat' : 'Dipinjam') }}</span>
                                </td>
                                <td><a class="action-link" href="{{ route('loans.member-receipt', $loan) }}">Cetak
                                        bukti</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $loans->links() }}</div>
        @endif
    </section>
@endsection
