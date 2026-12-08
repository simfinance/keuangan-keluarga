@extends('layouts.dashboard')

@section('title', isset($plan) && $plan ? 'Ubah Rencana Pengeluaran' : 'Tambah Rencana Pengeluaran')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/outcome-plan.css') }}">
@endsection

@section('content')
@php
    $editing = isset($plan) && $plan;
    $formItems = old('items');
    if (!is_array($formItems)) {
        $formItems = [];
        if ($editing) {
            $existingItems = $items ?? data_get($plan, 'items', collect());
            foreach ($existingItems as $existing) {
                $formItems[] = [
                    'category_id' => data_get($existing, 'category_id'),
                    'amount' => data_get($existing, 'amount'),
                    'wallet_id' => data_get($existing, 'wallet_id'),
                    'alert_percentage' => data_get($existing, 'alert_percentage', 80),
                ];
            }
        }
    }
    if (count($formItems) === 0) {
        $formItems[] = ['category_id' => '', 'amount' => '', 'wallet_id' => '', 'alert_percentage' => 80];
    }
    $periodValue = old('periode', $editing && data_get($plan, 'periode')
        ? \Carbon\Carbon::parse(data_get($plan, 'periode'))->format('Y-m')
        : now()->format('Y-m'));
@endphp

<div class="outcome-plan-page op-form-page">
    <header class="op-header">
        <div class="op-header-copy">
            <span class="op-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>{{ $editing ? 'Ubah Rencana' : 'Tambah Rencana' }}</h1>
            <p>{{ $editing ? 'Perbarui anggaran dan rincian kategori.' : 'Susun anggaran pengeluaran keluarga untuk satu bulan.' }}</p>
        </div>
        <a href="{{ route('outcome-plan.index') }}" class="op-back-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            <span>Kembali</span>
        </a>
    </header>

    @if ($errors->any())
        <div class="op-alert op-alert-error" role="alert">
            <span class="op-alert-symbol">!</span>
            <div><strong>Periksa kembali data rencana.</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <div class="op-form-layout">
        <section class="op-form-card">
            <div class="op-form-intro">
                <div class="op-form-intro-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="4" width="18" height="17" rx="3"/>
                        <path d="M8 2v4M16 2v4M3 9h18M8 13h3M8 17h7"/>
                    </svg>
                </div>
                <div>
                    <h2>Informasi Rencana</h2>
                    <p>Periode rencana menggunakan bulan dan tahun.</p>
                </div>
            </div>

            <form method="POST" action="{{ $editing ? route('outcome-plan.update', data_get($plan, 'id')) : route('outcome-plan.store') }}" id="outcomePlanForm">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="op-field">
                    <label for="nama">Nama rencana <span>*</span></label>
                    <input type="text" id="nama" name="nama" maxlength="255" value="{{ old('nama', $editing ? data_get($plan, 'nama') : '') }}" placeholder="Contoh: Anggaran rumah tangga Oktober" required>
                    <small>Gunakan nama yang mudah dikenali oleh anggota keluarga.</small>
                </div>

                <div class="op-field">
                    <label for="periode">Periode anggaran <span>*</span></label>
                    <input type="month" id="periode" name="periode" value="{{ $periodValue }}" required>
                    <small>Realisasi akan dihitung dari transaksi pengeluaran pada bulan ini.</small>
                </div>

                <div class="op-field">
                    <label for="status">Status rencana</label>
                    <select id="status" name="status">
                        <option value="1" {{ (string) old('status', $editing ? data_get($plan, 'status', 1) : 1) === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (string) old('status', $editing ? data_get($plan, 'status', 1) : 1) === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="op-detail-heading">
                    <div>
                        <h2>Rincian Anggaran</h2>
                        <p>Setiap kategori hanya boleh dipilih satu kali dalam rencana yang sama.</p>
                    </div>
                    <button type="button" class="op-add-item-button" id="addOutcomeItem">
                        <span>+</span> Tambah kategori
                    </button>
                </div>

                <div id="outcomeItems" class="op-form-items">
                    @foreach ($formItems as $index => $item)
                        <section class="op-form-item" data-op-item>
                            <div class="op-form-item-top">
                                <span class="op-item-number">RINCIAN {{ $index + 1 }}</span>
                                <button type="button" class="op-remove-item" data-op-remove aria-label="Hapus rincian">Hapus</button>
                            </div>

                            <div class="op-field">
                                <label for="category_{{ $index }}">Kategori pengeluaran <span>*</span></label>
                                <select id="category_{{ $index }}" name="items[{{ $index }}][category_id]" data-op-name="category_id" data-op-category required>
                                    <option value="">Pilih kategori</option>
                                    @foreach (($categories ?? collect()) as $category)
                                        <option value="{{ data_get($category, 'id') }}" {{ (string) data_get($item, 'category_id') === (string) data_get($category, 'id') ? 'selected' : '' }}>
                                            {{ data_get($category, 'nama') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="op-field">
                                <label for="amount_{{ $index }}">Anggaran kategori <span>*</span></label>
                                <div class="op-money-input"><span>Rp</span><input type="number" min="1" step="1" id="amount_{{ $index }}" name="items[{{ $index }}][amount]" data-op-name="amount" value="{{ data_get($item, 'amount') }}" placeholder="Contoh: 1500000" required></div>
                            </div>

                            <div class="op-field">
                                <label for="wallet_{{ $index }}">Wallet informasi <span>*</span></label>
                                <select id="wallet_{{ $index }}" name="items[{{ $index }}][wallet_id]" data-op-name="wallet_id" required>
                                    <option value="">Pilih wallet</option>
                                    @foreach (($wallets ?? collect()) as $wallet)
                                        <option value="{{ data_get($wallet, 'id') }}" {{ (string) data_get($item, 'wallet_id') === (string) data_get($wallet, 'id') ? 'selected' : '' }}>
                                            {{ data_get($wallet, 'nama') }}
                                        </option>
                                    @endforeach
                                </select>
                                <small>Hanya sebagai informasi rencana; realisasi tetap dihitung dari seluruh wallet.</small>
                            </div>

                            <div class="op-field">
                                <label for="alert_{{ $index }}">Batas peringatan (%) <span>*</span></label>
                                <div class="op-percent-input"><input type="number" min="1" max="100" step="1" id="alert_{{ $index }}" name="items[{{ $index }}][alert_percentage]" data-op-name="alert_percentage" value="{{ data_get($item, 'alert_percentage', 80) }}" required><span>%</span></div>
                                <small>Contoh 80% akan menampilkan peringatan saat realisasi mencapai batas tersebut. Peringatan tidak memblokir transaksi.</small>
                            </div>
                        </section>
                    @endforeach
                </div>

                <template id="outcomeItemTemplate">
                    <section class="op-form-item" data-op-item>
                        <div class="op-form-item-top">
                            <span class="op-item-number">RINCIAN</span>
                            <button type="button" class="op-remove-item" data-op-remove aria-label="Hapus rincian">Hapus</button>
                        </div>
                        <div class="op-field">
                            <label data-op-label="category">Kategori pengeluaran <span>*</span></label>
                            <select data-op-name="category_id" data-op-category required>
                                <option value="">Pilih kategori</option>
                                @foreach (($categories ?? collect()) as $category)
                                    <option value="{{ data_get($category, 'id') }}">{{ data_get($category, 'nama') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="op-field">
                            <label data-op-label="amount">Anggaran kategori <span>*</span></label>
                            <div class="op-money-input"><span>Rp</span><input type="number" min="1" step="1" data-op-name="amount" placeholder="Contoh: 1500000" required></div>
                        </div>
                        <div class="op-field">
                            <label data-op-label="wallet_id">Wallet informasi <span>*</span></label>
                            <select data-op-name="wallet_id" required>
                                <option value="">Pilih wallet</option>
                                @foreach (($wallets ?? collect()) as $wallet)
                                    <option value="{{ data_get($wallet, 'id') }}">{{ data_get($wallet, 'nama') }}</option>
                                @endforeach
                            </select>
                            <small>Hanya sebagai informasi rencana; realisasi tetap dihitung dari seluruh wallet.</small>
                        </div>
                        <div class="op-field">
                            <label data-op-label="alert_percentage">Batas peringatan (%) <span>*</span></label>
                            <div class="op-percent-input"><input type="number" min="1" max="100" step="1" data-op-name="alert_percentage" value="80" required><span>%</span></div>
                            <small>Peringatan bersifat informatif dan tidak memblokir transaksi.</small>
                        </div>
                    </section>
                </template>

                <div class="op-form-notice">
                    <span>i</span>
                    <p>Rencana pengeluaran tidak mengubah saldo wallet. Catat pengeluaran melalui menu Transaksi seperti biasa; realisasinya akan terhitung otomatis sesuai kategori dan periode.</p>
                </div>

                <div class="op-form-actions">
                    <a href="{{ route('outcome-plan.index') }}" class="op-cancel-button">Batal</a>
                    <button type="submit" class="op-primary-button">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Rencana' }}</span>
                    </button>
                </div>
            </form>
        </section>

        <aside class="op-form-aside">
            <div class="op-aside-card">
                <span class="op-aside-eyebrow">TIPS PERENCANAAN</span>
                <div class="op-aside-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3a7 7 0 0 0-4 12.7V19h8v-3.3A7 7 0 0 0 12 3Z"/><path d="M9 22h6M9 16h6"/>
                    </svg>
                </div>
                <h3>Rencana yang realistis</h3>
                <p>Tentukan batas anggaran per kategori berdasarkan kebutuhan keluarga dan kebiasaan pengeluaran sebelumnya.</p>
                <ul>
                    <li>Gunakan satu rincian untuk setiap kategori.</li>
                    <li>Pilih wallet sebagai referensi saja.</li>
                    <li>Atur batas peringatan sesuai kebutuhan.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/outcome-plan.js') }}"></script>
@endsection
