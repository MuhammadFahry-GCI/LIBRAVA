@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
    <section class="welcome-row report-heading">
        <div><span class="eyebrow">RINGKASAN SIRKULASI</span>
            <h1>Laporan transaksi</h1>
            <p>Rekap peminjaman dan pengembalian buku.</p>
        </div>
        <button class="button button-primary no-print" type="button" onclick="window.print()">Cetak laporan
            <span>↗</span></button>
    </section>
    <section class="panel report-filter no-print">
        <form class="date-filter" method="GET" action="{{ route('reports.index') }}">
            <div class="form-field"><label class="field-label" for="start">Dari tanggal</label><input id="start"
                    class="form-input" type="date" name="start" value="{{ $start }}"></div>
            <div class="form-field"><label class="field-label" for="end">Sampai tanggal</label><input id="end"
                    class="form-input" type="date" name="end" value="{{ $end }}"></div><button
                class="button button-dark" type="submit">Terapkan filter</button><a class="text-link"
                href="{{ route('reports.index') }}">Reset</a>
        </form>
    </section>
    <section class="panel">
        <div class="panel-heading">
            <div><span class="eyebrow">DATA TRANSAKSI</span>
                <h2>{{ $loans->count() }} transaksi</h2>
            </div><span class="report-date">Dicetak {{ now()->format('d M Y') }}</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ANGGOTA</th>
                        <th>BUKU</th>
                        <th>TANGGAL PINJAM</th>
                        <th>BATAS KEMBALI</th>
                        <th>TANGGAL KEMBALI</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        @php($overdue = $loan->status === 'borrowed' && $loan->due_date->lt(today()))
                        <tr>
                            <td>{{ $loan->member->name }}</td>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->loan_date->format('d M Y') }}</td>
                            <td>{{ $loan->due_date->format('d M Y') }}</td>
                            <td>{{ $loan->returned_at?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $loan->status === 'returned' ? 'Dikembalikan' : ($overdue ? 'Terlambat' : 'Dipinjam') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
