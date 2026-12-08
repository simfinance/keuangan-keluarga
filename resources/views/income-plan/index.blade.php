@extends('layouts.dashboard')

@section('title', 'Rencana Pemasukan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/income-plan.css') }}">
<link rel="stylesheet" href="{{ asset('css/income-plan-realization.css') }}">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
<div class="income-plan-page income-plan-realization-page">

    <header class="income-plan-header">
        <div class="income-plan-heading">
            <span class="income-plan-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>Rencana Pemasukan</h1>
            <p>Pantau target dan pemasukan aktual keluarga.</p>
        </div>

        <div class="income-plan-header-actions">
            <a href="{{ route('other.index') }}"
               class="income-plan-back"
               aria-label="Kembali ke menu lainnya">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                <span>Lainnya</span>
            </a>

            <a href="{{ route('income-plan.create') }}"
               class="income-plan-add-button">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Rencana</span>
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="ipr-alert ipr-alert-success" role="status">
            <span class="ipr-alert-icon">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="ipr-alert ipr-alert-error" role="alert">
            <strong>Belum berhasil diproses.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="income-plan-overview">

        <div class="income-plan-overview-top">
            <div>
                <span class="income-plan-label">
                    TOTAL TARGET PEMASUKAN
                </span>

                <div class="income-plan-total">
                    Rp {{ number_format($summary['total'], 0, ',', '.') }}
                </div>

                <p class="income-plan-caption">
                    Rencana aktif untuk periode bulan ini.
                </p>
            </div>

            <div class="income-plan-overview-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">
                    <path d="M12 19V5"/>
                    <path d="M6 11l6-6 6 6"/>
                    <path d="M4 20h16"/>
                </svg>
            </div>
        </div>

        <div class="income-plan-progress">
            <div class="income-plan-progress-heading">
                <span>Realisasi pemasukan</span>
                <strong>{{ $summary['progress'] }}%</strong>
            </div>

            <div class="income-plan-progress-track">
                <div class="income-plan-progress-value"
                     style="width: {{ min(100, max(0, $summary['progress'])) }}%">
                </div>
            </div>
        </div>

        <div class="income-plan-overview-stats">
            <div class="income-plan-stat">
                <span>Sudah diterima</span>
                <strong>
                    Rp {{ number_format($summary['received'], 0, ',', '.') }}
                </strong>
            </div>

            <div class="income-plan-stat">
                <span>Sisa target</span>
                <strong class="income-plan-remaining">
                    Rp {{ number_format($summary['remaining'], 0, ',', '.') }}
                </strong>
            </div>
        </div>

    </section>

    <section class="income-plan-section" id="rencana-list">

        <div class="income-plan-section-heading">
            <div>
                <h2>Daftar Rencana</h2>
                <p>Buka setiap rincian untuk mengelola realisasi.</p>
            </div>

            <span class="income-plan-count">
                {{ $plans->count() }} rencana
            </span>
        </div>

        @forelse ($plans as $plan)

            <article class="ipr-plan-card">

                <div class="ipr-plan-heading">
                    <div class="ipr-plan-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="3"/>
                            <path d="M3 10h18M8 15h3"/>
                        </svg>
                    </div>

                    <div class="ipr-plan-title">
                        <h3>{{ $plan['name'] }}</h3>
                        <p>Periode {{ $plan['date_label'] }}</p>
                    </div>

                    <span class="ipr-status">
                        {{ $plan['status_label'] }}
                    </span>
                </div>

                <div class="ipr-plan-summary">
                    <div>
                        <span>Total target</span>
                        <strong>
                            Rp {{ number_format($plan['amount'], 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <span>Sudah diterima</span>
                        <strong class="ipr-money-received">
                            Rp {{ number_format($plan['realized'], 0, ',', '.') }}
                        </strong>
                    </div>

                    <div>
                        <span>Sisa target</span>
                        <strong>
                            Rp {{ number_format(max(0, $plan['remaining']), 0, ',', '.') }}
                        </strong>
                    </div>
                </div>

                @foreach ($plan['items'] as $item)

                    <section class="ipr-item">

                        <div class="ipr-item-heading">
                            <div>
                                <span class="ipr-item-kicker">RINCIAN RENCANA</span>
                                <h4>{{ $item['description'] }}</h4>
                                <p>
                                    {{ $item['category_name'] }}
                                    <span>·</span>
                                    {{ $item['wallet_name'] }}
                                </p>
                            </div>

                            <span class="ipr-status ipr-status-small">
                                {{ $item['status_label'] }}
                            </span>
                        </div>

                        <div class="ipr-item-numbers">
                            <div>
                                <span>Target</span>
                                <strong>
                                    Rp {{ number_format($item['target'], 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <span>Realisasi</span>
                                <strong class="ipr-money-received">
                                    Rp {{ number_format($item['realized'], 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <span>
                                    {{ $item['remaining'] < 0 ? 'Melebihi target' : 'Sisa' }}
                                </span>
                                <strong>
                                    Rp {{ number_format(abs($item['remaining']), 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                        <div class="ipr-progress">
                            <div class="ipr-progress-heading">
                                <span>Progres realisasi</span>
                                <strong>{{ $item['progress'] }}%</strong>
                            </div>

                            <div class="ipr-progress-track">
                                <div class="ipr-progress-value"
                                     style="width: {{ min(100, max(0, $item['progress'])) }}%">
                                </div>
                            </div>
                        </div>

                        <div class="ipr-realization-history">
                            <div class="ipr-subheading">
                                <div>
                                    <h5>Riwayat realisasi</h5>
                                    <p>
                                        {{ $item['realizations']->count() }}
                                        transaksi tertaut
                                    </p>
                                </div>
                            </div>

                            @forelse ($item['realizations'] as $realization)

                                <div class="ipr-transaction-row">
                                    <div class="ipr-transaction-icon">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.7">
                                            <path d="M12 19V5M6 11l6-6 6 6"/>
                                        </svg>
                                    </div>

                                    <div class="ipr-transaction-copy">
                                        <strong>
                                            {{ $realization['notes'] ?: 'Pemasukan' }}
                                        </strong>
                                        <span>
                                            {{ $realization['date_label'] }}
                                            · {{ $realization['category_name'] }}
                                        </span>
                                        <small>
                                            {{ $realization['wallet_name'] }}
                                        </small>
                                    </div>

                                    <div class="ipr-transaction-amount">
                                        <strong>
                                            Rp {{ number_format($realization['amount'], 0, ',', '.') }}
                                        </strong>

                                        <form method="POST"
                                              action="{{ route('income-plan.realization.detach', [$item['id'], $realization['id']]) }}"
                                              class="js-unlink-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="ipr-unlink-button">
                                                Lepas tautan
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            @empty

                                <div class="ipr-history-empty">
                                    Belum ada transaksi yang ditautkan ke rincian ini.
                                </div>

                            @endforelse
                        </div>

                        <div class="ipr-attach-box">
                            <div class="ipr-subheading">
                                <div>
                                    <h5>Tautkan transaksi pemasukan</h5>
                                    <p>
                                        Pilih transaksi yang sudah tercatat.
                                        Saldo tidak akan berubah.
                                    </p>
                                </div>
                            </div>

                            @if ($availableTransactions->isNotEmpty())

                                <form method="POST"
                                      action="{{ route('income-plan.realization.attach', $item['id']) }}"
                                      class="ipr-attach-form">
                                    @csrf

                                    <label class="ipr-sr-only"
                                           for="transaction-{{ $item['id'] }}">
                                        Pilih transaksi pemasukan
                                    </label>

                                    <select id="transaction-{{ $item['id'] }}"
                                            name="transaction_id"
                                            required>
                                        <option value="">
                                            Pilih transaksi pemasukan...
                                        </option>

                                        @foreach ($availableTransactions as $transaction)
                                            <option value="{{ $transaction->id }}">
                                                {{ $transaction->date->format('d/m/Y') }}
                                                —
                                                {{ $transaction->notes ?: 'Pemasukan' }}
                                                —
                                                {{ optional($transaction->category)->nama ?: 'Tanpa kategori' }}
                                                —
                                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                ({{ optional($transaction->wallet)->nama ?: 'Tanpa dompet' }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit"
                                            class="ipr-attach-button">
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.8">
                                            <path d="M12 5v14M5 12h14"/>
                                        </svg>
                                        <span>Tautkan</span>
                                    </button>
                                </form>

                            @else

                                <div class="ipr-history-empty">
                                    Tidak ada transaksi pemasukan yang belum ditautkan.
                                    Catat pemasukan melalui menu transaksi terlebih dahulu.
                                </div>

                            @endif
                        </div>

                    </section>

                @endforeach

            </article>

        @empty

            <div class="income-plan-empty">

                <div class="income-plan-empty-illustration">
                    <div class="income-plan-empty-icon">
                        <svg viewBox="0 0 48 48" fill="none"
                             stroke="currentColor" stroke-width="1.6">
                            <rect x="8" y="10" width="32" height="29" rx="6"/>
                            <path d="M16 7v7M32 7v7M8 19h32"/>
                            <path d="M18 28h12M24 22v12"/>
                        </svg>
                    </div>
                    <span class="income-plan-orbit income-plan-orbit-one"></span>
                    <span class="income-plan-orbit income-plan-orbit-two"></span>
                </div>

                <h3>Belum ada rencana pemasukan</h3>

                <p>
                    Mulai susun rencana pemasukan keluarga agar target
                    dan penerimaan aktual lebih mudah dipantau.
                </p>

                <div class="income-plan-empty-note">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>
                    <span>
                        Rencana tidak menambah saldo. Saldo hanya berubah
                        ketika transaksi pemasukan aktual dicatat.
                    </span>
                </div>

                <a href="{{ route('income-plan.create') }}"
                   class="income-plan-add-button ipr-empty-action">
                    Tambah Rencana
                </a>

            </div>

        @endforelse

    </section>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function ()
{
    document.querySelectorAll('.js-unlink-form').forEach(function (form)
    {
        form.addEventListener('submit', function (event)
        {
            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Lepas tautan transaksi?',
                html: 'Tautan transaksi ini akan dilepas dari rencana.<br><br><small>Transaksi dan saldo tidak akan dihapus.</small>',
                showCancelButton: true,
                confirmButtonText: 'Ya, Lepas',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                allowOutsideClick: false,
                background: '#0c1626',
                color: '#e8f0f8',
                confirmButtonColor: '#d95363',
                cancelButtonColor: '#25364d',
                buttonsStyling: true,
                customClass: {
                    popup: 'ipr-swal-popup',
                    title: 'ipr-swal-title',
                    htmlContainer: 'ipr-swal-text',
                    confirmButton: 'ipr-swal-confirm',
                    cancelButton: 'ipr-swal-cancel'
                }
            }).then(function (result)
            {
                if (result.isConfirmed)
                {
                    form.submit();
                }
            });
        });
    });
});
</script>

<style>
.ipr-swal-popup
{
    width: min(420px, calc(100% - 30px)) !important;
    border: 1px solid rgba(120,190,230,.16);
    border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}

.ipr-swal-title
{
    margin-top: 5px !important;
    color: #e8f0f8 !important;
    font-size: 1.1rem !important;
    font-weight: 800 !important;
}

.ipr-swal-text
{
    color: rgba(232,240,248,.58) !important;
    font-size: .82rem !important;
    line-height: 1.55 !important;
}

.ipr-swal-text small
{
    color: rgba(232,240,248,.45);
    font-size: .74rem;
}

.ipr-swal-confirm,
.ipr-swal-cancel
{
    min-width: 90px !important;
    border-radius: 10px !important;
    padding: 9px 15px !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
}
</style>
@endsection