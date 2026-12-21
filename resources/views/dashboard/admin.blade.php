@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        html {
            overflow-x: hidden;
            overflow-x: clip;
        }

        .admin-dashboard {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .admin-dashboard>* {
            min-width: 0;
        }

        .admin-dashboard .dashboard-grid>.panel,
        .admin-dashboard .popular-panel {
            width: 100%;
            min-width: 0;
        }

        .admin-dashboard .table-wrap {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-x: contain;
        }

        @media (max-width: 600px) {
            .admin-dashboard .data-table {
                min-width: 560px;
            }
        }
    </style>
    <div class="admin-dashboard">
        <section class="welcome-row">
            <div><span class="eyebrow">RINGKASAN PERPUSTAKAAN</span>
                <h1>Selamat datang, {{ auth()->user()->name }} <span class="wave">✦</span></h1>
                <p>Berikut yang sedang terjadi di perpustakaan hari ini.</p>
            </div>
            <a class="button button-primary" href="{{ route('loans.index') }}#new-loan"><span>＋</span> Catat peminjaman</a>
        </section>
        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-top"><span>Total koleksi</span><span class="stat-icon icon-navy">▤</span></div>
                <strong>{{ number_format($bookCount) }}</strong><small>judul buku terdaftar</small><span
                    class="stat-decoration">01</span>
            </article>
            <article class="stat-card">
                <div class="stat-top"><span>Anggota aktif</span><span class="stat-icon icon-cream">♙</span></div>
                <strong>{{ number_format($memberCount) }}</strong><small>anggota perpustakaan</small><span
                    class="stat-decoration">02</span>
            </article>
            <article class="stat-card">
                <div class="stat-top"><span>Sedang dipinjam</span><span class="stat-icon icon-green">⇄</span></div>
                <strong>{{ number_format($activeLoans) }}</strong><small>transaksi berjalan</small><span
                    class="stat-decoration">03</span>
            </article>
            <article class="stat-card stat-card-alert">
                <div class="stat-top"><span>Terlambat</span><span class="stat-icon icon-red">◷</span></div>
                <strong>{{ number_format($overdueCount) }}</strong><small>perlu ditindaklanjuti</small><span
                    class="stat-decoration">04</span>
            </article>
        </section>
        <section class="dashboard-grid">
            <article class="panel panel-large">
                <div class="panel-heading">
                    <div><span class="eyebrow">AKTIVITAS TERBARU</span>
                        <h2>Transaksi peminjaman</h2>
                    </div><a class="text-link" href="{{ route('loans.index') }}">Lihat semua <span>→</span></a>
                </div>
                @if ($recentLoans->isEmpty())
                    <div class="empty-state"><span>▤</span><strong>Belum ada transaksi</strong>
                        <p>Transaksi peminjaman terbaru akan tampil di sini.</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ANGGOTA</th>
                                    <th>JUDUL BUKU</th>
                                    <th>TANGGAL PINJAM</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentLoans as $loan)
                                    <tr>
                                        <td><span class="table-person"><span
                                                    class="avatar avatar-table">{{ strtoupper(substr($loan->member->name, 0, 1)) }}</span><span><strong>{{ $loan->member->name }}</strong><small>{{ $loan->member->nim ?: $loan->member->username }}</small></span></span>
                                        </td>
                                        <td>{{ $loan->book->title }}</td>
                                        <td>{{ $loan->loan_date->format('d M Y') }}</td>
                                        <td><span
                                                class="status {{ $loan->status === 'returned' ? 'status-muted' : ($loan->due_date->isPast() && !$loan->due_date->isToday() ? 'status-danger' : 'status-active') }}">{{ $loan->status === 'returned' ? 'Dikembalikan' : ($loan->due_date->isPast() && !$loan->due_date->isToday() ? 'Terlambat' : 'Dipinjam') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>
            <article class="panel popular-panel">
                <div class="panel-heading">
                    <div><span class="eyebrow">KOLEKSI PILIHAN</span>
                        <h2>Sering dipinjam</h2>
                    </div>
                </div>
                <div class="popular-list">
                    @forelse ($popularBooks as $book)
                        <div class="popular-item"><img class="mini-cover mini-logo"
                                src="{{ asset('images/librava-icon.png') }}" alt="Logo LIBRAVA"><span
                                class="popular-copy"><strong>{{ $book->title }}</strong><small>{{ $book->author }}</small></span><span
                                class="popular-count">{{ $book->loans_count }}</span></div>
                    @empty
                        <div class="empty-state">
                            <p>Data buku akan tampil setelah koleksi ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
                <a class="button button-outline button-wide" href="{{ route('books.index') }}">Kelola koleksi
                    <span>→</span></a>
            </article>
        </section>
        <section class="panel activity-panel">
            <div class="panel-heading">
                <div><span class="eyebrow">7 HARI TERAKHIR</span>
                    <h2>Aktivitas peminjaman</h2>
                </div><span class="muted-copy">Jumlah transaksi per hari</span>
            </div>
            <div class="activity-chart" role="img" aria-label="Grafik jumlah peminjaman dalam tujuh hari terakhir">
                @foreach ($weeklyActivity as $day)
                    <div class="chart-column"><span class="chart-value">{{ $day['total'] }}</span>
                        <div class="chart-track"><span
                                style="height: {{ max(8, (int) round(($day['total'] / $maxActivity) * 100)) }}%"></span>
                        </div><small>{{ $day['date']->translatedFormat('D') }}</small>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="quote-banner"><span class="quote-mark">“</span>
            <div>
                <p>Perpustakaan adalah tempat di mana setiap orang bisa menemukan sesuatu yang bahkan tidak mereka tahu
                    sedang mereka cari.</p><small>RUANG BACA LIBRAVA</small>
            </div><span class="quote-spark">✳</span>
        </section>
    </div>
@endsection
