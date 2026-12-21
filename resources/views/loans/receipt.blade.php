@extends('layouts.app')

@section('title', 'Bukti Peminjaman')

@section('content')
    <section class="welcome-row no-print">
        <div><span class="eyebrow">DOKUMEN TRANSAKSI</span>
            <h1>Bukti peminjaman</h1>
            <p>Simpan atau cetak bukti transaksi ini.</p>
        </div>
        <div class="row-actions"><a class="button button-outline" href="{{ url()->previous() }}">← Kembali</a><button
                class="button button-primary" type="button" onclick="window.print()">Cetak bukti <span>↗</span></button></div>
    </section>
    <article class="receipt-card">
        <header class="receipt-head"><a class="brand" href="{{ route('catalog') }}"><img class="brand-mark"
                    src="{{ asset('images/librava-icon.png') }}" alt="Logo LIBRAVA"><strong>LIBRAVA</strong></a><span
                class="receipt-label">BUKTI TRANSAKSI</span></header>
        <div class="receipt-intro"><span class="eyebrow">PERPUSTAKAAN LIBRAVA</span>
            <h2>{{ $loan->status === 'returned' ? 'Bukti pengembalian buku' : 'Bukti peminjaman buku' }}</h2>
            <p>Nomor transaksi <strong>#LIB-{{ str_pad((string) $loan->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
        </div>
        <div class="receipt-book"><img class="mini-cover mini-logo" src="{{ asset('images/librava-icon.png') }}"
                alt="Logo LIBRAVA">
            <div><span class="eyebrow">JUDUL BUKU</span>
                <h3>{{ $loan->book->title }}</h3>
                <p>{{ $loan->book->author }}@if ($loan->book->publisher)
                        · {{ $loan->book->publisher }}
                    @endif
                </p>
            </div>
        </div>
        <div class="receipt-details">
            <div><small>Nama anggota</small><strong>{{ $loan->member->name }}</strong></div>
            <div><small>NIM / Username</small><strong>{{ $loan->member->nim ?: $loan->member->username }}</strong></div>
            <div><small>Tanggal
                    peminjaman</small><strong>{{ $loan->loan_date->locale('id')->translatedFormat('d F Y') }}</strong>
            </div>
            <div><small>Batas
                    pengembalian</small><strong>{{ $loan->due_date->locale('id')->translatedFormat('d F Y') }}</strong>
            </div>
            <div><small>Tanggal
                    pengembalian</small><strong>{{ $loan->returned_at?->locale('id')->translatedFormat('d F Y') ?? 'Belum dikembalikan' }}</strong>
            </div>
            <div><small>Petugas</small><strong>{{ $loan->admin?->name ?? 'Petugas LIBRAVA' }}</strong></div>
        </div>
        <footer class="receipt-foot"><span>Terima kasih telah membaca bersama
                LIBRAVA.</span><span>{{ now()->format('d M Y') }}</span></footer>
    </article>
@endsection
