
@extends('layouts.dashboard')

@section('title', 'Tambah Rencana Pemasukan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/income-plan.css') }}">
@endsection

@section('content')
<div class="income-plan-page income-plan-create-page">

    <header class="income-plan-header">
        <div class="income-plan-heading">
            <span class="income-plan-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>Tambah Rencana</h1>
            <p>Susun rencana pemasukan yang ingin dicapai.</p>
        </div>

        <a href="{{ route('income-plan.index') }}"
           class="income-plan-back"
           aria-label="Kembali ke Rencana Pemasukan">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            <span>Kembali</span>
        </a>
    </header>

    <div class="income-plan-form-layout">

        <section class="income-plan-form-card">

            <div class="income-plan-form-intro">
                <div class="income-plan-form-intro-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="M3 10h18M8 15h3"/>
                    </svg>
                </div>

                <div>
                    <h2>Informasi Rencana</h2>
                    <p>Isi informasi dan rincian pemasukan yang direncanakan.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="income-plan-form-errors" role="alert">
                    <div class="income-plan-error-heading">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v6M12 16h.01"/>
                        </svg>
                        <strong>Periksa kembali data Anda</strong>
                    </div>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($categories->isEmpty())
                <div class="income-plan-form-errors" role="alert">
                    <strong>Kategori pemasukan belum tersedia.</strong>
                    <p>
                        Tambahkan kategori dengan tipe pemasukan terlebih dahulu
                        melalui menu Kategori.
                    </p>
                </div>
            @endif

            @if($wallets->isEmpty())
                <div class="income-plan-form-errors" role="alert">
                    <strong>Wallet aktif belum tersedia.</strong>
                    <p>
                        Aktifkan atau tambahkan wallet keluarga terlebih dahulu.
                    </p>
                </div>
            @endif

            <form
                id="incomePlanForm"
                method="POST"
                action="{{ route('income-plan.store') }}"
            >
                @csrf

                <div class="income-plan-field">
                    <label for="plan_name">
                        Nama rencana <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="plan_name"
                        name="name"
                        maxlength="255"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Rencana Pemasukan Oktober"
                        autocomplete="off"
                        required
                    >

                    <small>
                        Gunakan nama yang mudah dikenali untuk rencana ini.
                    </small>
                </div>

                <div class="income-plan-field">
                    <label for="periode">
                        Periode rencana <span>*</span>
                    </label>

                    <input
                        type="date"
                        id="periode"
                        name="periode"
                        value="{{ old('periode', now()->toDateString()) }}"
                        required
                    >

                    <small>
                        Tanggal yang digunakan untuk mengelompokkan rencana.
                    </small>
                </div>

                <div class="income-plan-items-heading">
                    <div>
                        <h3>Rincian Pemasukan</h3>
                        <p>
                            Tambahkan rincian sesuai sumber pemasukan keluarga.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="addIncomePlanItem"
                        class="income-plan-add-item"
                        @if($categories->isEmpty() || $wallets->isEmpty()) disabled @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Tambah Rincian</span>
                    </button>
                </div>

                <div id="incomePlanItems">

                    @php
                        $oldCategories = old('category_id', ['']);
                        $oldWallets = old('wallet_id', ['']);
                        $oldAmounts = old('amount', ['']);
                        $oldDescriptions = old('deskripsi', ['']);

                        $rowCount = max(
                            count($oldCategories),
                            count($oldWallets),
                            count($oldAmounts),
                            count($oldDescriptions),
                            1
                        );
                    @endphp

                    @for($i = 0; $i < $rowCount; $i++)
                        <div class="income-plan-detail-card">

                            <div class="income-plan-detail-heading">
                                <div class="income-plan-detail-title">
                                    <span class="income-plan-detail-number">
                                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <strong>
                                        Rincian
                                        <span class="income-plan-row-number">
                                            {{ $i + 1 }}
                                        </span>
                                    </strong>
                                </div>

                                <button
                                    type="button"
                                    class="income-plan-remove-item"
                                    @if($rowCount === 1) hidden @endif
                                >
                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.7">
                                        <path d="M4 7h16M10 11v6M14 11v6"/>
                                        <path d="M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>

                            <div class="income-plan-field">
                                <label>
                                    Kategori pemasukan <span>*</span>
                                </label>

                                <select
                                    name="category_id[]"
                                    required
                                    @if($categories->isEmpty()) disabled @endif
                                >
                                    <option value="">Pilih kategori pemasukan</option>

                                    @foreach($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            @if((string) ($oldCategories[$i] ?? '') === (string) $category->id)
                                                selected
                                            @endif
                                        >
                                            {{ $category->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="income-plan-field">
                                <label>
                                    Wallet tujuan <span>*</span>
                                </label>

                                <select
                                    name="wallet_id[]"
                                    required
                                    @if($wallets->isEmpty()) disabled @endif
                                >
                                    <option value="">Pilih wallet tujuan</option>

                                    @foreach($wallets as $wallet)
                                        <option
                                            value="{{ $wallet->id }}"
                                            @if((string) ($oldWallets[$i] ?? '') === (string) $wallet->id)
                                                selected
                                            @endif
                                        >
                                            {{ $wallet->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <small>
                                    Wallet tujuan untuk pemasukan yang direncanakan.
                                </small>
                            </div>

                            <div class="income-plan-field">
                                <label>
                                    Nominal rencana <span>*</span>
                                </label>

                                <div class="income-plan-input-money">
                                    <span>Rp</span>

                                    <input
                                        type="number"
                                        name="amount[]"
                                        min="1"
                                        step="1"
                                        inputmode="numeric"
                                        value="{{ $oldAmounts[$i] ?? '' }}"
                                        placeholder="0"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="income-plan-field">
                                <label>
                                    Deskripsi <span>*</span>
                                </label>

                                <textarea
                                    name="deskripsi[]"
                                    rows="2"
                                    maxlength="500"
                                    placeholder="Contoh: Perkiraan gaji bulan ini"
                                    required
                                >{{ $oldDescriptions[$i] ?? '' }}</textarea>
                            </div>

                        </div>
                    @endfor

                </div>

                <div class="income-plan-form-total">
                    <div class="income-plan-total-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <path d="M12 19V5M6 11l6-6 6 6"/>
                        </svg>
                    </div>

                    <div class="income-plan-total-copy">
                        <span>Total rencana pemasukan</span>
                        <small>Perkiraan dari seluruh rincian</small>
                    </div>

                    <strong id="incomePlanGrandTotal">Rp 0</strong>
                </div>

                <div class="income-plan-form-notice">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>

                    <p>
                        Rencana pemasukan tidak menambah saldo wallet.
                        Saldo aktual tetap mengikuti transaksi yang benar-benar dicatat.
                    </p>
                </div>

                <div class="income-plan-form-actions">
                    <a
                        href="{{ route('income-plan.index') }}"
                        class="income-plan-cancel-button"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="income-plan-submit-button"
                        @if($categories->isEmpty() || $wallets->isEmpty()) disabled @endif
                    >
                        <span>Simpan Rencana</span>

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </button>
                </div>

            </form>

        </section>

        <aside class="income-plan-form-aside">
            <div class="income-plan-aside-card">

                <span class="income-plan-aside-eyebrow">
                    TIPS PERENCANAAN
                </span>

                <div class="income-plan-aside-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3a7 7 0 0 0-4 12.7V19h8v-3.3A7 7 0 0 0 12 3Z"/>
                        <path d="M9 22h6M9 16h6"/>
                    </svg>
                </div>

                <h3>Rencanakan dengan realistis</h3>

                <p>
                    Buat perkiraan pemasukan berdasarkan sumber pendapatan
                    yang masuk akal bagi keluarga.
                </p>

                <div class="income-plan-aside-divider"></div>

                <div class="income-plan-aside-tip">
                    <span>01</span>
                    <p>
                        Pisahkan rincian berdasarkan kategori pemasukan.
                    </p>
                </div>

                <div class="income-plan-aside-tip">
                    <span>02</span>
                    <p>
                        Tentukan wallet tujuan yang sesuai.
                    </p>
                </div>

                <div class="income-plan-aside-tip">
                    <span>03</span>
                    <p>
                        Perbarui rencana jika perkiraan pendapatan berubah.
                    </p>
                </div>

                <div class="income-plan-aside-divider"></div>

                <div class="income-plan-aside-reminder">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3v18M3 12h18"/>
                    </svg>

                    <span>
                        Satu rencana dapat berisi beberapa rincian pemasukan.
                    </span>
                </div>

            </div>
        </aside>

    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('incomePlanForm');
    var container = document.getElementById('incomePlanItems');
    var addButton = document.getElementById('addIncomePlanItem');
    var totalElement = document.getElementById('incomePlanGrandTotal');

    if (!form || !container || !addButton || !totalElement) {
        return;
    }

    var formatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0
    });

    function updateRows() {
        var rows = container.querySelectorAll('.income-plan-detail-card');

        rows.forEach(function (row, index) {
            var number = index + 1;
            var rowNumber = row.querySelector('.income-plan-row-number');
            var detailNumber = row.querySelector('.income-plan-detail-number');
            var removeButton = row.querySelector('.income-plan-remove-item');

            if (rowNumber) {
                rowNumber.textContent = number;
            }

            if (detailNumber) {
                detailNumber.textContent = String(number).padStart(2, '0');
            }

            if (removeButton) {
                removeButton.hidden = rows.length === 1;
            }
        });

        updateTotal();
    }

    function updateTotal() {
        var total = 0;

        container.querySelectorAll('input[name="amount[]"]').forEach(function (input) {
            var amount = Number(input.value);

            if (Number.isFinite(amount) && amount > 0) {
                total += amount;
            }
        });

        totalElement.textContent = 'Rp ' + formatter.format(total);
    }

    function validateAmount(input) {
        var value = input.value;
        var amount = Number(value);

        input.setCustomValidity('');

        if (value === '') {
            return;
        }

        if (!Number.isFinite(amount) || !Number.isInteger(amount) || amount <= 0) {
            input.setCustomValidity(
                'Nominal harus berupa bilangan bulat lebih dari nol.'
            );
        }
    }

    addButton.addEventListener('click', function () {
        var firstRow = container.querySelector('.income-plan-detail-card');

        if (!firstRow) {
            return;
        }

        var newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input, textarea').forEach(function (field) {
            field.value = '';
            field.setCustomValidity('');
        });

        newRow.querySelectorAll('select').forEach(function (field) {
            field.selectedIndex = 0;
        });

        container.appendChild(newRow);
        updateRows();

        var firstSelect = newRow.querySelector('select');

        if (firstSelect && !firstSelect.disabled) {
            firstSelect.focus();
        }
    });

    container.addEventListener('click', function (event) {
        var removeButton = event.target.closest('.income-plan-remove-item');

        if (!removeButton) {
            return;
        }

        var rows = container.querySelectorAll('.income-plan-detail-card');

        if (rows.length <= 1) {
            return;
        }

        var row = removeButton.closest('.income-plan-detail-card');

        if (row) {
            row.remove();
        }

        updateRows();
    });

    container.addEventListener('input', function (event) {
        var target = event.target;

        if (target.matches('input[name="amount[]"]')) {
            validateAmount(target);
            updateTotal();
        }
    });

    form.addEventListener('submit', function (event) {
        var amountInputs = container.querySelectorAll('input[name="amount[]"]');

        amountInputs.forEach(function (input) {
            validateAmount(input);
        });

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        var submitButton = form.querySelector('button[type="submit"]');

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.classList.add('is-loading');

            var label = submitButton.querySelector('span');

            if (label) {
                label.textContent = 'Menyimpan...';
            }
        }
    });

    updateRows();
});
</script>
@endsection
