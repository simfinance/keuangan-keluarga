@extends('layouts.dashboard')

@section('title', 'Rencana Pengeluaran')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/outcome-plan.css') }}">
@endsection

@section('content')
@php
    $plans = $plans ?? collect();
    $totalBudget = 0;
    $totalRealized = 0;
    $warningCount = 0;

    foreach ($plans as $row) {
        $totalBudget += (float) data_get($row, 'total_budget', 0);
        $totalRealized += (float) data_get($row, 'total_realized', 0);
        $warningCount += (int) data_get($row, 'warning_count', 0);
    }

    $overallProgress = $totalBudget > 0 ? round(($totalRealized / $totalBudget) * 100) : 0;
    $overallRemaining = $totalBudget - $totalRealized;
    $periodLabel = \Carbon\Carbon::now()->translatedFormat('F Y');
@endphp

<div class="outcome-plan-page">
    <header class="op-header">
        <div class="op-header-copy">
            <span class="op-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>Rencana Pengeluaran</h1>
            <p>Atur anggaran keluarga dan pantau realisasi per kategori setiap bulan.</p>
        </div>

        <div class="op-header-actions">
            <a href="{{ route('other.index') }}" class="op-back-link" aria-label="Kembali ke menu Lainnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                <span>Lainnya</span>
            </a>
            <a href="{{ route('outcome-plan.create') }}" class="op-primary-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Rencana</span>
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="op-alert op-alert-success" role="status">
            <span class="op-alert-symbol">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="op-alert op-alert-error" role="alert">
            <span class="op-alert-symbol">!</span>
            <div>
                <strong>Rencana belum berhasil diproses.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="op-overview">
        <div class="op-overview-top">
            <div>
                <span class="op-overview-label">TOTAL ANGGARAN PENGELUARAN</span>
                <div class="op-total-value">Rp {{ number_format($totalBudget, 0, ',', '.') }}</div>
                <p class="op-overview-caption">Ringkasan rencana yang tercatat · {{ $periodLabel }}</p>
            </div>
            <div class="op-overview-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M12 3v18M5 10l7-7 7 7"/>
                    <path d="M5 15v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4"/>
                </svg>
            </div>
        </div>

        <div class="op-progress-block">
            <div class="op-progress-heading">
                <span>Realisasi anggaran</span>
                <strong>{{ $overallProgress }}%</strong>
            </div>
            <div class="op-progress-track">
                <div class="op-progress-value {{ $overallProgress > 100 ? 'is-over' : '' }}"
                     style="width: {{ min(100, max(0, $overallProgress)) }}%"></div>
            </div>
        </div>

        <div class="op-overview-stats">
            <div class="op-stat">
                <span>Sudah digunakan</span>
                <strong class="op-realized-value">Rp {{ number_format($totalRealized, 0, ',', '.') }}</strong>
            </div>
            <div class="op-stat">
                <span>{{ $overallRemaining < 0 ? 'Melebihi anggaran' : 'Sisa anggaran' }}</span>
                <strong class="{{ $overallRemaining < 0 ? 'op-over-value' : 'op-remaining-value' }}">
                    Rp {{ number_format(abs($overallRemaining), 0, ',', '.') }}
                </strong>
            </div>
            <div class="op-stat">
                <span>Peringatan kategori</span>
                <strong class="{{ $warningCount ? 'op-warning-value' : '' }}">{{ $warningCount }}</strong>
            </div>
        </div>
    </section>

    <section class="op-plan-section" id="outcome-plan-list">
        <div class="op-section-heading">
            <div>
                <h2>Daftar Rencana</h2>
                <p>Realisasi dihitung otomatis dari transaksi pengeluaran per kategori dan bulan.</p>
            </div>
            <span class="op-count">{{ $plans->count() }} rencana</span>
        </div>

        @forelse ($plans as $plan)
            @php
                $planItems = data_get($plan, 'items', collect());
                $planBudget = (float) data_get($plan, 'total_budget', collect($planItems)->sum('amount'));
                $planRealized = (float) data_get($plan, 'total_realized', collect($planItems)->sum('realized'));
                $planRemaining = $planBudget - $planRealized;
                $planProgress = $planBudget > 0 ? round(($planRealized / $planBudget) * 100) : 0;
                $period = data_get($plan, 'periode');
                $status = (int) data_get($plan, 'status', 0);
            @endphp

            <article class="op-plan-card">
                <div class="op-plan-top">
                    <div class="op-plan-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="17" rx="3"/>
                            <path d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h7"/>
                        </svg>
                    </div>
                    <div class="op-plan-title">
                        <h3>{{ data_get($plan, 'nama', 'Rencana Pengeluaran') }}</h3>
                        <p>Periode {{ $period ? \Carbon\Carbon::parse($period)->translatedFormat('F Y') : '-' }}</p>
                    </div>
                    <span class="op-status {{ $status ? 'is-active' : 'is-inactive' }}">
                        {{ $status ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="op-plan-summary">
                    <div>
                        <span>Total anggaran</span>
                        <strong>Rp {{ number_format($planBudget, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span>Realisasi</span>
                        <strong class="op-realized-value">Rp {{ number_format($planRealized, 0, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span>{{ $planRemaining < 0 ? 'Melebihi anggaran' : 'Sisa anggaran' }}</span>
                        <strong class="{{ $planRemaining < 0 ? 'op-over-value' : 'op-remaining-value' }}">
                            Rp {{ number_format(abs($planRemaining), 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                <div class="op-plan-progress">
                    <div class="op-progress-heading">
                        <span>Realisasi rencana</span>
                        <strong class="{{ $planProgress > 100 ? 'op-warning-value' : '' }}">{{ $planProgress }}%</strong>
                    </div>
                    <div class="op-progress-track">
                        <div class="op-progress-value {{ $planProgress > 100 ? 'is-over' : '' }}"
                             style="width: {{ min(100, max(0, $planProgress)) }}%"></div>
                    </div>
                </div>

                <div class="op-items-heading">
                    <div>
                        <h4>Rincian per kategori</h4>
                        <p>{{ count($planItems) }} kategori dalam rencana ini</p>
                    </div>
                    <button type="button" class="op-collapse-button" data-op-toggle aria-expanded="true">
                        <span>Rincian</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                </div>

                <div class="op-items-list">
                    @forelse ($planItems as $item)
                        @php
                            $itemBudget = (float) data_get($item, 'amount', 0);
                            $itemRealized = (float) data_get($item, 'realized', 0);
                            $itemRemaining = $itemBudget - $itemRealized;
                            $itemProgress = $itemBudget > 0 ? round(($itemRealized / $itemBudget) * 100) : 0;
                            $alertPercentage = (int) data_get($item, 'alert_percentage', 80);
                            $isWarning = $itemProgress >= $alertPercentage;
                        @endphp
                        <div class="op-item-card">
                            <div class="op-item-main">
                                <div class="op-category-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M4 5h16v14H4z"/>
                                        <path d="M8 9h8M8 13h5M8 17h3"/>
                                    </svg>
                                </div>
                                <div class="op-item-title">
                                    <h5>{{ data_get($item, 'category_name', data_get($item, 'nama_kategori', 'Kategori')) }}</h5>
                                    <p>Wallet informasi: {{ data_get($item, 'wallet_name', data_get($item, 'nama_wallet', '-')) }}</p>
                                </div>
                                <span class="op-alert-badge {{ $isWarning ? 'is-warning' : 'is-safe' }}">
                                    {{ $isWarning ? 'Mendekati / melewati batas' : 'Dalam batas' }}
                                </span>
                            </div>

                            <div class="op-item-numbers">
                                <div><span>Anggaran</span><strong>Rp {{ number_format($itemBudget, 0, ',', '.') }}</strong></div>
                                <div><span>Realisasi</span><strong class="op-realized-value">Rp {{ number_format($itemRealized, 0, ',', '.') }}</strong></div>
                                <div>
                                    <span>{{ $itemRemaining < 0 ? 'Melebihi' : 'Sisa' }}</span>
                                    <strong class="{{ $itemRemaining < 0 ? 'op-over-value' : 'op-remaining-value' }}">Rp {{ number_format(abs($itemRemaining), 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <div class="op-item-progress">
                                <div class="op-progress-heading">
                                    <span>Penggunaan anggaran · batas peringatan {{ $alertPercentage }}%</span>
                                    <strong class="{{ $isWarning ? 'op-warning-value' : '' }}">{{ $itemProgress }}%</strong>
                                </div>
                                <div class="op-progress-track">
                                    <div class="op-progress-value {{ $isWarning ? 'is-warning' : '' }} {{ $itemProgress > 100 ? 'is-over' : '' }}"
                                         style="width: {{ min(100, max(0, $itemProgress)) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="op-inline-empty">Belum ada rincian kategori pada rencana ini.</div>
                    @endforelse
                </div>

                <div class="op-plan-actions">
                    <a href="{{ route('outcome-plan.edit', data_get($plan, 'id')) }}" class="op-secondary-button">Ubah Rencana</a>
                    <form method="POST" action="{{ route('outcome-plan.destroy', data_get($plan, 'id')) }}" class="op-delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="op-danger-button">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="op-empty-state">
                <div class="op-empty-illustration">
                    <span class="op-empty-orbit op-orbit-one"></span>
                    <span class="op-empty-orbit op-orbit-two"></span>
                    <div class="op-empty-icon">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="8" y="9" width="32" height="31" rx="6"/>
                            <path d="M16 6v7M32 6v7M8 18h32M17 25h14M17 31h9"/>
                        </svg>
                    </div>
                </div>
                <h3>Belum ada rencana pengeluaran</h3>
                <p>Buat anggaran bulanan berdasarkan kategori agar pengeluaran keluarga lebih mudah dipantau.</p>
                <a href="{{ route('outcome-plan.create') }}" class="op-primary-button">Buat Rencana Pertama</a>
                <div class="op-empty-note">
                    <span>i</span>
                    <p>Realisasi diambil dari transaksi pengeluaran yang sudah dicatat. Rencana tidak mengubah saldo wallet dan batas peringatan tidak memblokir transaksi.</p>
                </div>
            </div>
        @endforelse
    </section>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/outcome-plan.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.op-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (typeof Swal === 'undefined') {
                if (!window.confirm('Hapus rencana pengeluaran ini beserta seluruh rinciannya?')) {
                    event.preventDefault();
                }
                return;
            }
            event.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Hapus rencana?',
                text: 'Rencana dan seluruh rincian kategorinya akan dihapus. Transaksi pengeluaran tidak akan dihapus.',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: '#0c1728',
                color: '#edf4ff',
                confirmButtonColor: '#d95363',
                cancelButtonColor: '#25364d',
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    @if (session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                background: '#0c1728',
                color: '#edf4ff'
            });
        }
    @endif
});
</script>
@endsection
