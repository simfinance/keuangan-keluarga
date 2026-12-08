@extends('layouts.dashboard')

@section('title', 'Target Tabungan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/saving-goals.css') }}">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
<div class="saving-page">
    <header class="saving-header">
        <div>
            <span class="saving-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>Target Tabungan</h1>
            <p>Pantau tujuan tabungan keluarga berdasarkan transaksi nyata yang Anda pilih.</p>
        </div>
        <div class="saving-header-actions">
            <a href="{{ route('other.index') }}" class="saving-btn saving-btn-ghost">‹ Lainnya</a>
            <a href="{{ route('saving-goals.create') }}" class="saving-btn saving-btn-primary">＋ Buat Target</a>
        </div>
    </header>

    @if (session('success'))
        <div class="saving-alert saving-alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="saving-alert saving-alert-error" role="alert">
            <strong>Periksa kembali:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="saving-overview">
        <div class="saving-overview-top">
            <div>
                <span class="saving-label">TOTAL TARGET AKTIF</span>
                <div class="saving-total">Rp {{ number_format($summary['target_total'], 0, ',', '.') }}</div>
                <p class="saving-muted">{{ $summary['active_count'] }} target aktif · {{ $summary['reached_count'] }} target tercapai</p>
            </div>
            <div class="saving-overview-icon">◎</div>
        </div>
        <div class="saving-progress-heading">
            <span>Total realisasi tertaut</span>
            <strong>{{ $summary['progress'] }}%</strong>
        </div>
        <div class="saving-progress-track">
            <div class="saving-progress-value" style="width: {{ min(100, max(0, $summary['progress'])) }}%"></div>
        </div>
        <div class="saving-overview-bottom">
            <div><span>Realisasi aktif</span><strong>Rp {{ number_format($summary['realized_total'], 0, ',', '.') }}</strong></div>
            <div><span>Transaksi tidak mengubah saldo lagi</span><strong>Pengaitan saja</strong></div>
        </div>
    </section>

    <div class="saving-section-heading">
        <div><h2>Daftar target</h2><p>Hubungkan transaksi pengeluaran yang memang dialokasikan untuk tabungan.</p></div>
        <span class="saving-count">{{ $goals->count() }} target</span>
    </div>

    @forelse ($goals as $goal)
        <article class="saving-card">
            <div class="saving-card-head">
                <div class="saving-target-icon">◎</div>
                <div class="saving-card-title">
                    <h3>{{ $goal->nama }}</h3>
                    <p>Target {{ $goal->target_date ? $goal->target_date->format('d M Y') : '-' }}</p>
                </div>
                <span class="saving-status {{ $goal->status ? 'is-active' : 'is-inactive' }}">
                    {{ $goal->status ? ($goal->is_reached ? 'Tercapai' : 'Aktif') : 'Nonaktif' }}
                </span>
            </div>

            <div class="saving-numbers">
                <div><span>Nominal target</span><strong>Rp {{ number_format($goal->amount, 0, ',', '.') }}</strong></div>
                <div><span>Realisasi</span><strong class="saving-accent">Rp {{ number_format($goal->realized_total, 0, ',', '.') }}</strong></div>
                <div><span>Sisa target</span><strong>Rp {{ number_format($goal->remaining_total, 0, ',', '.') }}</strong></div>
            </div>

            <div class="saving-progress-heading">
                <span>Progres tabungan</span><strong>{{ $goal->progress_raw }}%</strong>
            </div>
            <div class="saving-progress-track">
                <div class="saving-progress-value" style="width: {{ $goal->progress_percent }}%"></div>
            </div>

            <section class="saving-history">
                <div class="saving-subheading">
                    <div><h4>Riwayat realisasi</h4><p>{{ $goal->transactions->count() }} transaksi tertaut</p></div>
                </div>

                @forelse ($goal->transactions->sortByDesc('date') as $transaction)
                    <div class="saving-transaction-row">
                        <div class="saving-transaction-icon">↘</div>
                        <div class="saving-transaction-copy">
                            <strong>{{ $transaction->notes ?: 'Pengeluaran' }}</strong>
                            <span>{{ $transaction->date ? $transaction->date->format('d M Y') : '-' }} · {{ optional($transaction->category)->nama ?: 'Tanpa kategori' }}</span>
                            <small>{{ optional($transaction->wallet)->nama ?: 'Tanpa wallet' }}</small>
                        </div>
                        <div class="saving-transaction-amount">
                            <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                            <form method="POST"
                                  action="{{ route('saving-goals.detach', [$goal->id, $transaction->id]) }}"
                                  class="js-unlink-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="saving-link-button">Lepas tautan</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="saving-empty-history">Belum ada transaksi yang dihubungkan ke target ini.</div>
                @endforelse
            </section>

            @if ($goal->status)
                <section class="saving-attach">
                    <div class="saving-subheading">
                        <div><h4>Hubungkan transaksi</h4><p>Pilih pengeluaran yang memang merupakan alokasi tabungan. Tidak ada transaksi baru yang dibuat.</p></div>
                    </div>
                    @if ($availableTransactions->isNotEmpty())
                        <form method="POST" action="{{ route('saving-goals.attach', $goal->id) }}" class="saving-attach-form">
                            @csrf
                            <label class="saving-sr-only" for="saving-transaction-{{ $goal->id }}">Pilih transaksi pengeluaran</label>
                            <select id="saving-transaction-{{ $goal->id }}" name="transaction_id" required>
                                <option value="">Pilih transaksi pengeluaran...</option>
                                @foreach ($availableTransactions as $transaction)
                                    <option value="{{ $transaction->id }}">
                                        {{ $transaction->date ? $transaction->date->format('d/m/Y') : '-' }} —
                                        {{ $transaction->notes ?: 'Pengeluaran' }} —
                                        {{ optional($transaction->category)->nama ?: 'Tanpa kategori' }} —
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        ({{ optional($transaction->wallet)->nama ?: 'Tanpa wallet' }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="saving-btn saving-btn-primary">Hubungkan</button>
                        </form>
                    @else
                        <div class="saving-empty-history">Tidak ada transaksi pengeluaran yang memenuhi syarat dan belum terhubung.</div>
                    @endif
                </section>
            @endif

            <div class="saving-card-actions">
                <a class="saving-btn saving-btn-ghost" href="{{ route('saving-goals.edit', $goal->id) }}">Edit target</a>
                @if ($goal->savingGoalTransactions->isEmpty())
                    <form method="POST"
                          action="{{ route('saving-goals.destroy', $goal->id) }}"
                          class="js-delete-goal-form">
                        @csrf
                        @method('DELETE')
                        <button class="saving-btn saving-btn-danger" type="submit">Hapus</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="saving-empty">
            <div class="saving-empty-symbol">◎</div>
            <h3>Belum ada target tabungan</h3>
            <p>Buat target pertama, lalu hubungkan transaksi pengeluaran yang sesuai untuk mencatat realisasinya.</p>
            <a href="{{ route('saving-goals.create') }}" class="saving-btn saving-btn-primary">Buat Target Pertama</a>
        </div>
    @endforelse
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/saving-goals.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function ()
{
    function bindSwalConfirm(selector, config)
    {
        document.querySelectorAll(selector).forEach(function (form)
        {
            form.addEventListener('submit', function (event)
            {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: config.title,
                    html: config.html,
                    showCancelButton: true,
                    confirmButtonText: config.confirmText,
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
                        popup: 'saving-swal-popup',
                        title: 'saving-swal-title',
                        htmlContainer: 'saving-swal-text',
                        confirmButton: 'saving-swal-confirm',
                        cancelButton: 'saving-swal-cancel'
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
    }

    bindSwalConfirm('.js-unlink-form', {
        title: 'Lepas tautan transaksi?',
        html: 'Transaksi ini akan dilepas dari realisasi target.<br><br><small>Transaksi dan saldo wallet tidak akan diubah.</small>',
        confirmText: 'Ya, Lepas'
    });

    bindSwalConfirm('.js-delete-goal-form', {
        title: 'Hapus target tabungan?',
        html: 'Target tabungan ini akan dihapus.<br><br><small>Tindakan ini tidak dapat dibatalkan.</small>',
        confirmText: 'Ya, Hapus'
    });
});
</script>

<style>
.saving-swal-popup
{
    width: min(420px, calc(100% - 30px)) !important;
    border: 1px solid rgba(120,190,230,.16);
    border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}

.saving-swal-title
{
    margin-top: 5px !important;
    color: #e8f0f8 !important;
    font-size: 1.1rem !important;
    font-weight: 800 !important;
}

.saving-swal-text
{
    color: rgba(232,240,248,.58) !important;
    font-size: .82rem !important;
    line-height: 1.55 !important;
}

.saving-swal-text small
{
    color: rgba(232,240,248,.45);
    font-size: .74rem;
}

.saving-swal-confirm,
.saving-swal-cancel
{
    min-width: 90px !important;
    border-radius: 10px !important;
    padding: 9px 15px !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
}
</style>
@endsection