@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="member-hero">
        <div><span class="eyebrow eyebrow-light">RUANG BACA PRIBADIMU</span>
            <h1>Halo, {{ auth()->user()->name }} <span>✦</span></h1>
            <p>Selalu ada cerita baru menunggu untuk ditemukan.</p><a class="button button-cream"
                href="{{ route('catalog') }}">Jelajahi koleksi <span>→</span></a>
        </div>
        <div class="hero-book-art"><span class="hero-book book-art-one">READ<br><b>MORE</b></span><span
                class="hero-book book-art-two">STAY<br><b>CURIOUS</b></span><span
                class="hero-book book-art-three">NEW<br><b>CHAPTER</b></span></div>
    </section>
    <section class="member-summary">
        <article class="panel member-summary-card"><span class="stat-icon icon-cream">◷</span>
            <div><small>Total buku pernah dipinjam</small><strong>{{ $loanCount }}</strong></div><a class="text-link"
                href="{{ route('loans.history') }}">Riwayat <span>→</span></a>
        </article>
        <article class="panel member-summary-card"><span class="stat-icon icon-green">▤</span>
            <div><small>Sedang kamu pinjam</small><strong>{{ $activeLoans->count() }}</strong></div><a class="text-link"
                href="{{ route('loans.history') }}">Lihat status <span>→</span></a>
        </article>
    </section>
    @if ($reminderLoans->isNotEmpty())
        <section class="reminder-banner"><span class="reminder-icon">◷</span>
            <div><strong>Pengingat pengembalian</strong>
                <p>
                    @foreach ($reminderLoans as $loan)
                        {{ $loan->book->title }} —
                        {{ $loan->due_date->lt(today()) ? 'terlambat' : ($loan->due_date->isToday() ? 'jatuh tempo hari ini' : 'jatuh tempo ' . $loan->due_date->locale('id')->diffForHumans()) }}
                        @if (!$loop->last)
                            ;
                        @endif
                    @endforeach
                </p>
            </div><a href="{{ route('loans.history') }}">Lihat <span>→</span></a>
        </section>
    @endif
    <section class="panel">
        <div class="panel-heading">
            <div><span class="eyebrow">SEDANG DALAM GENGGAMANMU</span>
                <h2>Buku yang sedang dipinjam</h2>
            </div><a class="text-link" href="{{ route('loans.history') }}">Semua riwayat <span>→</span></a>
        </div>
        @forelse ($activeLoans as $loan)
            <div class="member-loan-row"><img class="mini-cover mini-logo" src="{{ asset('images/librava-icon.png') }}"
                    alt="Logo LIBRAVA"><span
                    class="popular-copy"><strong>{{ $loan->book->title }}</strong><small>{{ $loan->book->author }}</small></span><span
                    class="due-date"><small>Batas
                        pengembalian</small><strong>{{ $loan->due_date->format('d M Y') }}</strong></span><span
                    class="status {{ $loan->due_date->isPast() && !$loan->due_date->isToday() ? 'status-danger' : 'status-active' }}">{{ $loan->due_date->isPast() && !$loan->due_date->isToday() ? 'Terlambat' : 'Dipinjam' }}</span>
            </div>
        @empty
            <div class="empty-state"><span>✦</span><strong>Belum ada buku yang dipinjam</strong>
                <p>Temukan bacaan baru dari koleksi LIBRAVA.</p><a class="button button-outline"
                    href="{{ route('catalog') }}">Lihat katalog</a>
            </div>
        @endforelse
    </section>
@endsection
