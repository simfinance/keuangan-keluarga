@extends('layouts.dashboard')



@section('title', 'Beranda')



@section('styles')

<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">

<style>
    /* Khusus grafik donat pengeluaran: ukuran dibatasi agar tidak membuat halaman memanjang. */
    .dashboard-pie-section .dashboard-pie-wrap {
        display: grid;
        grid-template-columns: minmax(0, 260px) minmax(0, 1fr);
        align-items: center;
        gap: 24px;
        min-width: 0;
    }

    .dashboard-pie-section .dashboard-pie-canvas {
        position: relative;
        width: 100%;
        max-width: 260px;
        height: 260px;
        min-height: 0;
        margin: 0 auto;
    }

    .dashboard-pie-section .dashboard-pie-canvas canvas {
        display: block;
        width: 100% !important;
        height: 100% !important;
        max-width: 100%;
    }

    .dashboard-pie-section .dashboard-pie-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        pointer-events: none;
        padding: 20px;
        overflow: hidden;
    }

    .dashboard-pie-section .dashboard-pie-center strong {
        max-width: 100%;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }

    .dashboard-pie-section .dashboard-pie-legend {
        display: flex;
        flex-direction: column;
        gap: 0;
        min-width: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .dashboard-pie-section .dashboard-pie-legend-item {
        display: grid;
        grid-template-columns: 10px minmax(0, 1fr) minmax(100px, auto);
        align-items: center;
        gap: 11px;
        min-width: 0;
        padding: 12px 0;
        border-bottom: 1px solid rgba(151, 177, 204, .12);
    }

    .dashboard-pie-section .dashboard-pie-legend-item:last-child {
        border-bottom: 0;
    }

    .dashboard-pie-section .dashboard-pie-swatch {
        display: block;
        width: 9px;
        height: 9px;
        border-radius: 3px;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, .035);
    }

    .dashboard-pie-section .dashboard-pie-legend-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .dashboard-pie-section .dashboard-pie-legend-info strong {
        color: #EAF1FA;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
    }

    .dashboard-pie-section .dashboard-pie-legend-info span {
        color: #8FA6BF;
        font-size: 11px;
        line-height: 1.35;
    }

    .dashboard-pie-section .dashboard-pie-legend-item > b {
        color: #DCE7F3;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.35;
        overflow-wrap: anywhere;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    @media (max-width: 640px) {
        .dashboard-pie-section .dashboard-pie-wrap {
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .dashboard-pie-section .dashboard-pie-canvas {
            width: min(100%, 230px);
            max-width: 230px;
            height: 230px;
        }

        .dashboard-pie-section .dashboard-pie-legend-item {
            grid-template-columns: 9px minmax(0, 1fr) minmax(90px, auto);
            gap: 9px;
            padding: 11px 0;
        }

        .dashboard-pie-section .dashboard-pie-legend-item > b {
            font-size: 11px;
        }
    }

        /* ===== Sisa anggaran ===== */
    .dashboard-section .dashboard-budget-card {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
        padding: 18px;
        border: 1px solid rgba(151, 177, 204, .14);
        border-radius: 16px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .045), rgba(255, 255, 255, .02));
    }

    .dashboard-section .dashboard-budget-hero {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        min-width: 0;
    }

    .dashboard-section .dashboard-budget-hero > div {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .dashboard-section .dashboard-budget-card .dashboard-mini-label {
        color: #8FA6BF;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: .04em;
        line-height: 1.3;
    }

    .dashboard-section .dashboard-budget-remaining {
        display: block;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-section .dashboard-budget-card .positive-text { color: #42C7A5; }
    .dashboard-section .dashboard-budget-card .negative-text,
    .dashboard-section .dashboard-budget-item .negative-text { color: #F0837A; }

    .dashboard-section .dashboard-plan-percent {
        flex: 0 0 auto;
        padding: 5px 11px;
        border: 1px solid rgba(214, 178, 94, .28);
        border-radius: 999px;
        background: rgba(214, 178, 94, .1);
        color: #E6C877;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        font-variant-numeric: tabular-nums;
    }

    /* Batang progres (dipakai total & per kategori) */
    .dashboard-section .dashboard-progress-track {
        width: 100%;
        height: 8px;
        overflow: hidden;
        border-radius: 999px;
        background: rgba(255, 255, 255, .07);
    }

    .dashboard-section .dashboard-progress-fill {
        height: 100%;
        min-width: 4px;
        border-radius: 999px;
        background: linear-gradient(90deg, #42C7A5, #5B9CF6);
        transition: width .4s ease;
    }

    .dashboard-section .dashboard-progress-fill.warn { background: linear-gradient(90deg, #D6B25E, #E58A65); }
    .dashboard-section .dashboard-progress-fill.over { background: linear-gradient(90deg, #E58A65, #F0675D); }

    .dashboard-section .dashboard-plan-values {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 6px 16px;
        color: #8FA6BF;
        font-size: 12px;
        line-height: 1.4;
    }

    .dashboard-section .dashboard-plan-values strong {
        color: #DCE7F3;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-section .dashboard-budget-plan-name {
        padding-top: 12px;
        border-top: 1px solid rgba(151, 177, 204, .12);
        color: #8FA6BF;
        font-size: 11px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    /* Daftar anggaran per kategori */
    .dashboard-section .dashboard-budget-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 12px;
    }

    .dashboard-section .dashboard-budget-item {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 0;
        padding: 14px 16px;
        border: 1px solid rgba(151, 177, 204, .12);
        border-radius: 14px;
        background: rgba(255, 255, 255, .025);
    }

    .dashboard-section .dashboard-budget-item-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
    }

    .dashboard-section .dashboard-budget-name {
        min-width: 0;
        overflow: hidden;
        color: #EAF1FA;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-section .dashboard-budget-badge {
        flex: 0 0 auto;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
    }

    .dashboard-section .dashboard-budget-badge.over { background: rgba(240, 103, 93, .14); color: #F0837A; }
    .dashboard-section .dashboard-budget-badge.warn { background: rgba(214, 178, 94, .14); color: #E6C877; }
    .dashboard-section .dashboard-budget-badge.none { background: rgba(143, 166, 191, .14); color: #A9BCD1; }

    .dashboard-section .dashboard-budget-item-values {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 4px 12px;
        color: #DCE7F3;
        font-size: 12px;
        line-height: 1.4;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-section .dashboard-budget-item-values small {
        color: #8FA6BF;
        font-size: 11px;
    }

    .dashboard-section .dashboard-budget-item-values > span:last-child {
        font-weight: 600;
        text-align: right;
    }

    .dashboard-section .dashboard-budget-footnote {
        margin: 12px 0 0;
        padding: 10px 12px;
        border-radius: 10px;
        background: rgba(214, 178, 94, .07);
        color: #A9BCD1;
        font-size: 11px;
        line-height: 1.5;
    }

    @media (max-width: 640px) {
        .dashboard-section .dashboard-budget-card { padding: 16px; }
        .dashboard-section .dashboard-budget-remaining { font-size: 22px; }
        .dashboard-section .dashboard-budget-item { padding: 12px 14px; }

        .dashboard-section .dashboard-budget-name {
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .dashboard-section .dashboard-budget-item-values { flex-direction: column; align-items: flex-start; }
        .dashboard-section .dashboard-budget-item-values > span:last-child { text-align: left; }
        .dashboard-section .dashboard-plan-values { flex-direction: column; }
    }
</style>

@endsection



@section('content')

<div class="dashboard-page">

    <header class="dashboard-welcome">

        <div class="dashboard-welcome-info">

            <div class="dashboard-eyebrow">RINGKASAN KEUANGAN KELUARGA</div>

            <h1>Assalamu’alaikum, {{ auth()->user()->nama ?: auth()->user()->username }}</h1>

            <div class="dashboard-date" id="dashboardClock">{{ $today->locale('id')->translatedFormat('l, d F Y') }}</div>

        </div>

        <a href="{{ route('profile') }}" class="app-profile-button" title="Profil" aria-label="Profil">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="3"></circle><path d="M5.5 20c.8-3.2 3-5 6.5-5s5.7 1.8 6.5 5"></path></svg>

        </a>

    </header>



        <section class="dashboard-hero">

        <div class="dashboard-hero-glow"></div>

        <div class="dashboard-balance-header">

            <span class="dashboard-label"><span class="dashboard-status-dot"></span> Total saldo keluarga</span>

            <div class="dashboard-balance-actions">

                <button type="button" class="dashboard-balance-refresh" aria-label="Perbarui saldo" title="Perbarui saldo" data-refresh-url="{{ route('dashboard.balance') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20 11a8 8 0 0 0-14.5-4.5M4 4v4h4"></path><path d="M4 13a8 8 0 0 0 14.5 4.5M20 20v-4h-4"></path></svg>
                </button>

                <button type="button" class="dashboard-balance-toggle" aria-label="Tampilkan saldo" title="Tampilkan saldo" aria-pressed="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 3l18 18"></path><path d="M10.6 5.1A9.8 9.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16.5 16.5 0 0 1-3.1 3.8"></path><path d="M6.1 6.1C3.8 7.8 2.5 12 2.5 12s3.5 6 9.5 6a9.8 9.8 0 0 0 2.2-.3"></path></svg>
                </button>

            </div>

        </div>

        <div class="dashboard-balance-value is-hidden" data-sensitive="total" data-balance="Rp {{ number_format($totalSaldo, 0, ',', '.') }}">••••••</div>

        <div class="dashboard-hero-footer">

            <span>Saldo seluruh dompet<em id="balanceUpdated" class="dashboard-balance-updated"></em></span>

        </div>

        @if($saldoAnggota->isNotEmpty())

            <div class="dashboard-hero-divider"></div>

            <div class="dashboard-member-balances">

                <span class="dashboard-mini-label">Saldo per anggota</span>

                <div class="dashboard-member-grid">

                    @foreach($saldoAnggota as $member)

                        <div class="dashboard-member-item">

                            <span class="dashboard-member-avatar">{{ mb_strtoupper(mb_substr($member->nama, 0, 1)) }}</span>

                            <div class="dashboard-member-info">
                                <span>{{ $member->nama }}</span>
                                <strong class="dashboard-member-balance is-hidden" data-sensitive="member-{{ $member->id }}" data-balance="{{ $member->formatted }}">••••••</strong>
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

        <div class="dashboard-hero-divider"></div>

        <div class="dashboard-hero-stats">

            <div><span class="dashboard-mini-label">Arus kas bulan ini</span><strong class="{{ $saldoBersihBulan >= 0 ? 'positive-text' : 'negative-text' }}">{{ $saldoBersihBulan < 0 ? '−' : '+' }} Rp {{ number_format(abs($saldoBersihBulan), 0, ',', '.') }}</strong></div>

            <div><span class="dashboard-mini-label">Transaksi bulan ini</span><strong>{{ number_format($transaksiBulan, 0, ',', '.') }} <small>transaksi</small></strong></div>

        </div>

    </section>



    <section class="dashboard-summary-grid">

        <article class="dashboard-summary-card income">

            <div class="dashboard-summary-top"><span class="dashboard-summary-icon">↙</span><span class="dashboard-summary-trend">MASUK</span></div>

            <div class="dashboard-summary-label">Pemasukan</div>

            <div class="dashboard-summary-value">Rp {{ number_format($pemasukanBulan, 0, ',', '.') }}</div>

            <div class="dashboard-summary-period">Bulan ini</div>

        </article>

        <article class="dashboard-summary-card expense">

            <div class="dashboard-summary-top"><span class="dashboard-summary-icon">↗</span><span class="dashboard-summary-trend">KELUAR</span></div>

            <div class="dashboard-summary-label">Pengeluaran</div>

            <div class="dashboard-summary-value">Rp {{ number_format($pengeluaranBulan, 0, ',', '.') }}</div>

            <div class="dashboard-summary-period">Bulan ini</div>

        </article>

    </section>



    {{-- ============ PIE: PENGELUARAN PER KATEGORI ============ --}}

    <section class="dashboard-section dashboard-pie-section">

        <div class="dashboard-section-header">

            <div>

                <div class="dashboard-eyebrow">BULAN INI</div>

                <h2>Pengeluaran per kategori</h2>

                <p>{{ $today->locale('id')->translatedFormat('F Y') }}</p>

            </div>

            <a href="{{ route('report.category') }}">Laporan <span>→</span></a>

        </div>



        @if($kategoriChart->isEmpty())

            <div class="dashboard-empty">

                <span class="dashboard-empty-symbol">◔</span>

                <strong>Belum ada pengeluaran bulan ini</strong>

                <p>Grafik akan muncul setelah ada transaksi pengeluaran.</p>

                <a href="{{ route('transaction.create') }}">Catat transaksi</a>

            </div>

        @else

            <div class="dashboard-pie-wrap">

                <div class="dashboard-pie-canvas" role="img" aria-label="Diagram pengeluaran per kategori bulan ini">

                    <canvas id="expensePieChart"></canvas>

                    <div class="dashboard-pie-center">

                        <span>Total keluar</span>

                        <strong>Rp {{ number_format($totalPengeluaranKategori, 0, ',', '.') }}</strong>

                    </div>

                </div>



                <ul class="dashboard-pie-legend">

                    @foreach($kategoriChart as $item)

                        <li class="dashboard-pie-legend-item">

                            <i class="dashboard-pie-swatch" style="background: {{ ['#D6B25E', '#42C7A5', '#5B9CF6', '#D989B5', '#E58A65', '#9B8AFB', '#79C7D4', '#A6B879'][$loop->index % 8] }}"></i>

                            <div class="dashboard-pie-legend-info">

                                <strong>{{ $item['nama'] }}</strong>

                                <span>{{ $item['percent'] }}%{{ $item['note'] ? ' · ' . $item['note'] : '' }}</span>

                            </div>

                            <b>Rp {{ number_format($item['total'], 0, ',', '.') }}</b>

                        </li>

                    @endforeach

                </ul>

            </div>

        @endif

    </section>



    {{-- ============ SISA ANGGARAN VS AKTUAL ============ --}}

    <section class="dashboard-section">

        <div class="dashboard-section-header">

            <div>

                <div class="dashboard-eyebrow">TETAP TERKENDALI</div>

                <h2>Sisa anggaran</h2>

                <p>Anggaran rencana pengeluaran dibanding pengeluaran aktual bulan ini</p>

            </div>

            <a href="{{ route('outcome-plan.index') }}">Detail <span>→</span></a>

        </div>



        @if(!$anggaran)

            <div class="dashboard-empty">

                <span class="dashboard-empty-symbol">＋</span>

                <strong>Belum ada anggaran bulan ini</strong>

                <p>Buat rencana pengeluaran aktif untuk periode bulan ini agar sisa anggaran bisa dipantau.</p>

                <a href="{{ route('outcome-plan.create') }}">Buat rencana pengeluaran</a>

            </div>

        @else

            @php

                $isOverTotal = $anggaran->remaining < 0;

            @endphp



            <div class="dashboard-budget-card">

                <div class="dashboard-budget-hero">

                    <div>

                        <span class="dashboard-mini-label">{{ $isOverTotal ? 'Melebihi anggaran' : 'Sisa anggaran' }}</span>

                        <strong class="dashboard-budget-remaining {{ $isOverTotal ? 'negative-text' : 'positive-text' }}">

                            Rp {{ number_format(abs($anggaran->remaining), 0, ',', '.') }}

                        </strong>

                    </div>

                    <span class="dashboard-plan-percent">{{ $anggaran->percent }}%</span>

                </div>



                <div class="dashboard-progress-track">

                    <div class="dashboard-progress-fill {{ $isOverTotal ? 'over' : '' }}" style="width: {{ min(100, $anggaran->percent) }}%"></div>

                </div>



                <div class="dashboard-plan-values">

                    <span>Terpakai <strong>Rp {{ number_format($anggaran->total_spent, 0, ',', '.') }}</strong></span>

                    <span>Anggaran <strong>Rp {{ number_format($anggaran->total_budget, 0, ',', '.') }}</strong></span>

                </div>



                @if($anggaran->plan_names)

                    <div class="dashboard-budget-plan-name">{{ $anggaran->plan_names }}</div>

                @endif

            </div>



            <div class="dashboard-budget-list">

                @foreach($anggaran->rows as $row)

                    <div class="dashboard-budget-item">

                        <div class="dashboard-budget-item-top">

                            <span class="dashboard-budget-name">{{ $row->nama }}</span>

                            @if($row->status === 'over')

                                <span class="dashboard-budget-badge over">Melebihi</span>

                            @elseif($row->status === 'warn')

                                <span class="dashboard-budget-badge warn">Hampir habis</span>

                            @endif

                        </div>



                        <div class="dashboard-progress-track">

                            <div class="dashboard-progress-fill {{ $row->status === 'over' ? 'over' : ($row->status === 'warn' ? 'warn' : '') }}" style="width: {{ min(100, $row->percent) }}%"></div>

                        </div>



                        <div class="dashboard-budget-item-values">

                            <span>Rp {{ number_format($row->spent, 0, ',', '.') }} <small>dari Rp {{ number_format($row->budget, 0, ',', '.') }} · {{ $row->percent }}%</small></span>

                            <span class="{{ $row->remaining < 0 ? 'negative-text' : '' }}">

                                {{ $row->remaining < 0 ? 'Lebih' : 'Sisa' }} Rp {{ number_format(abs($row->remaining), 0, ',', '.') }}

                            </span>

                        </div>

                    </div>

                @endforeach



                @foreach($anggaran->unbudgeted as $row)

                    <div class="dashboard-budget-item">

                        <div class="dashboard-budget-item-top">

                            <span class="dashboard-budget-name">{{ $row->nama }}</span>

                            <span class="dashboard-budget-badge none">Tanpa anggaran</span>

                        </div>

                        <div class="dashboard-budget-item-values">

                            <span>Terpakai</span>

                            <span><strong>Rp {{ number_format($row->total, 0, ',', '.') }}</strong></span>

                        </div>

                    </div>

                @endforeach

            </div>



            @if($anggaran->unbudgeted_total > 0)

                <p class="dashboard-budget-footnote">

                    Pengeluaran di luar anggaran: Rp {{ number_format($anggaran->unbudgeted_total, 0, ',', '.') }}.

                    Tidak dihitung dalam sisa anggaran di atas.

                </p>

            @endif

        @endif

    </section>



    <section class="dashboard-section dashboard-chart-section">

        <div class="dashboard-section-header">

            <div><div class="dashboard-eyebrow">PANTAU PERGERAKAN</div><h2>Arus kas</h2><p>Pemasukan dan pengeluaran selama 6 bulan terakhir</p></div>

            <span class="dashboard-section-icon">⌁</span>

        </div>

        <div class="dashboard-chart-legend"><span><i class="legend-dot income-dot"></i>Pemasukan</span><span><i class="legend-dot expense-dot"></i>Pengeluaran</span></div>

        <div class="dashboard-chart" role="img" aria-label="Grafik arus kas enam bulan terakhir">

            @php

                $chartMax = max(1, collect($arusKas)->max(function ($item) { return max($item['income'], $item['expense']); }));

            @endphp

            @foreach($arusKas as $bulan)

                <div class="dashboard-chart-month">

                    <div class="dashboard-chart-bars">

                        <div class="dashboard-chart-bar income-bar" style="height: {{ max(3, (int) round(($bulan['income'] / $chartMax) * 100)) }}%" title="Pemasukan: Rp {{ number_format($bulan['income'], 0, ',', '.') }}"></div>

                        <div class="dashboard-chart-bar expense-bar" style="height: {{ max(3, (int) round(($bulan['expense'] / $chartMax) * 100)) }}%" title="Pengeluaran: Rp {{ number_format($bulan['expense'], 0, ',', '.') }}"></div>

                    </div>

                    <span>{{ $bulan['label'] }}</span>

                </div>

            @endforeach

        </div>

    </section>



    @if($savingGoals->isNotEmpty())

    <section class="dashboard-section">

        <div class="dashboard-section-header"><div><div class="dashboard-eyebrow">LANGKAH DEMI LANGKAH</div><h2>Target tabungan</h2></div><a href="{{ route('saving-goals.index') }}">Lihat semua <span>→</span></a></div>

        <div class="dashboard-goal-list">

            @foreach($savingGoals as $goal)

            <a href="{{ route('saving-goals.index') }}" class="dashboard-goal-card">

                <div class="dashboard-goal-top"><span class="dashboard-goal-symbol">◎</span><span class="dashboard-goal-percent">{{ $goal->percentage_dashboard }}%</span></div>

                <strong>{{ $goal->nama }}</strong>

                <div class="dashboard-progress-track"><div class="dashboard-progress-fill" style="width: {{ $goal->percentage_dashboard }}%"></div></div>

                <div class="dashboard-goal-values"><span>Rp {{ number_format($goal->realized_dashboard, 0, ',', '.') }}</span><span>Target Rp {{ number_format($goal->amount, 0, ',', '.') }}</span></div>

                @if($goal->target_date)<div class="dashboard-goal-date">Target {{ \Carbon\Carbon::parse($goal->target_date)->locale('id')->translatedFormat('d M Y') }}</div>@endif

            </a>

            @endforeach

        </div>

    </section>

    @endif



    <section class="dashboard-section">

        <div class="dashboard-section-header"><div><div class="dashboard-eyebrow">DANA TERSEDIA</div><h2>Ringkasan dompet</h2></div><a href="{{ route('wallet.index') }}">Kelola <span>→</span></a></div>

        @if($walletSummary->isEmpty())

            <div class="dashboard-empty"><span class="dashboard-empty-symbol">＋</span><strong>Belum ada dompet</strong><p>Tambahkan dompet untuk mulai mencatat keuangan keluarga.</p><a href="{{ route('wallet.index') }}">Buka dompet</a></div>

        @else

            <div class="dashboard-wallet-list">

                @foreach($walletSummary as $wallet)

                <div class="dashboard-wallet-item">

                    <span class="dashboard-wallet-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="15" rx="2"></rect><path d="M3 9h18M16 15h2"></path></svg></span>

                    <div class="dashboard-wallet-info"><strong>{{ $wallet->nama }}</strong><span>{{ $wallet->status ? 'Aktif' : 'Nonaktif' }}</span></div>

                    <strong class="dashboard-wallet-balance">Rp {{ number_format($wallet->saldo_dashboard, 0, ',', '.') }}</strong>

                </div>

                @endforeach

            </div>

        @endif

    </section>



    <section class="dashboard-section">

        <div class="dashboard-section-header"><div><div class="dashboard-eyebrow">AKTIVITAS TERAKHIR</div><h2>Transaksi terbaru</h2></div><a href="{{ route('transaction.index') }}">Lihat semua <span>→</span></a></div>

        @if($transaksiTerbaru->isEmpty())

            <div class="dashboard-empty"><span class="dashboard-empty-symbol">＋</span><strong>Belum ada transaksi</strong><p>Transaksi keluarga akan muncul di sini.</p><a href="{{ route('transaction.create') }}">Catat transaksi pertama</a></div>

        @else

            <div class="dashboard-transactions">

                @foreach($transaksiTerbaru as $transaksi)

                    @php

                        $isIncome = in_array($transaksi->type, ['income', 'pemasukan']);

                        $isTransfer = $transaksi->type === 'wallet_transfer';

                        $isExpense = in_array($transaksi->type, ['expense', 'pengeluaran', 'outcome']);

                    @endphp

                    <div class="dashboard-transaction-item">

                        <span class="dashboard-transaction-icon {{ $isIncome ? 'income' : ($isTransfer ? 'transfer' : 'expense') }}">{{ $isIncome ? '↙' : ($isTransfer ? '⇄' : '↗') }}</span>

                        <div class="dashboard-transaction-info"><strong>{{ $transaksi->notes ?: ($isTransfer ? 'Transfer antardompet' : 'Transaksi') }}</strong><span>{{ $transaksi->kategori_nama ?: ($isTransfer ? 'Transfer' : 'Tanpa kategori') }} · {{ $transaksi->wallet_nama ?: 'Dompet' }} · {{ \Carbon\Carbon::parse($transaksi->date)->locale('id')->translatedFormat('d M') }}</span></div>

                        <strong class="dashboard-transaction-amount {{ $isIncome ? 'income' : ($isTransfer ? 'transfer' : 'expense') }}">{{ $isIncome ? '+' : ($isTransfer ? '' : '−') }} Rp {{ number_format($transaksi->amount, 0, ',', '.') }}</strong>

                    </div>

                @endforeach

            </div>

        @endif

    </section>



    <section class="dashboard-quick-actions">

        <a href="{{ route('transaction.create') }}"><span>＋</span><div><strong>Catat transaksi</strong><small>Tambah pemasukan atau pengeluaran</small></div><b>→</b></a>

        <a href="{{ route('saving-goals.index') }}"><span>◎</span><div><strong>Target tabungan</strong><small>Pantau progres tujuan keluarga</small></div><b>→</b></a>

    </section>

</div>

@endsection



@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script src="{{ asset('js/dashboard.js') }}?v={{ filemtime(public_path('js/dashboard.js')) }}" defer></script>

<script>

    document.addEventListener('DOMContentLoaded', function ()

    {

        var el = document.getElementById('dashboardClock');



        if (!el)

        {

            return;

        }



        var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',

                    'Agustus', 'September', 'Oktober', 'November', 'Desember'];



        function pad(n)

        {

            return String(n).padStart(2, '0');

        }



        function zoneLabel(date)

        {

            var offset = -date.getTimezoneOffset();



            if (offset === 420) return ' WIB';

            if (offset === 480) return ' WITA';

            if (offset === 540) return ' WIT';



            return '';

        }



        function render()

        {

            var now = new Date();



            el.textContent = days[now.getDay()] + ', ' +

                pad(now.getDate()) + ' ' + months[now.getMonth()] + ' ' + now.getFullYear() +

                ' · ' + pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds()) +

                zoneLabel(now);

        }



        var timer = null;



        function start()

        {

            render();

            clearInterval(timer);

            timer = setInterval(render, 1000);

        }



        document.addEventListener('visibilitychange', function ()

        {

            if (document.hidden)

            {

                clearInterval(timer);

            }

            else

            {

                start();

            }

        });



        start();

    });

    </script>



@if($kategoriChart->isNotEmpty())

<script>

document.addEventListener('DOMContentLoaded', function ()

{

    var canvas = document.getElementById('expensePieChart');



    if (!canvas || !window.Chart)

    {

        return;

    }



    var items = @json($kategoriChart->values());



    function rupiah(value)

    {

        return 'Rp ' + Number(value).toLocaleString('id-ID');

    }



    new Chart(canvas, {

        type: 'doughnut',

        data: {

            labels: items.map(function (item) { return item.nama; }),

            datasets: [{

                data: items.map(function (item) { return item.total; }),

                backgroundColor: ['#D6B25E', '#42C7A5', '#5B9CF6', '#D989B5', '#E58A65', '#9B8AFB', '#79C7D4', '#A6B879'].slice(0, items.length),

                borderColor: '#101f32',

                borderWidth: 2,

                hoverOffset: 6

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {

                legend: { display: false },

                tooltip: {

                    backgroundColor: '#0b1624',

                    borderColor: 'rgba(120,190,230,.2)',

                    borderWidth: 1,

                    titleColor: '#e8f0f8',

                    bodyColor: '#c1d6e8',

                    padding: 10,

                    callbacks: {

                        label: function (context)

                        {

                            var item = items[context.dataIndex];

                            return rupiah(item.total) + ' · ' + item.percent + '%';

                        }

                    }

                }

            }

        }

    });

});

</script>

@endif

@endsection