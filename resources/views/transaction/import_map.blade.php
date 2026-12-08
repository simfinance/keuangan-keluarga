@extends('layouts.dashboard')

@section('title', 'Import Transaksi - Pilih Kolom')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/transaction.css') }}">
<link rel="stylesheet" href="{{ asset('css/transaction-import.css') }}">
@endsection

@section('content')

<div class="transaction-page">

    <div class="transaction-header">
        <div>
            <span class="transaction-eyebrow">IMPORT</span>
            <h1>Pilih Kolom</h1>
            <p>
                {{ $filename ? $filename . ' · ' : '' }}{{ $totalRows }} baris terbaca.
                Kolom sudah ditebak otomatis, cukup periksa lalu lanjut.
            </p>
        </div>
    </div>

    @if(!empty($error))
        <div class="transaction-alert transaction-alert-error">
            <div class="transaction-alert-icon">!</div>
            <div>{{ $error }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('transaction.import.map') }}" id="mapForm">

        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- PREVIEW --}}
        <section class="transaction-card">

            <ol class="imp-steps">
                <li>1. Unggah file</li>
                <li class="is-current">2. Pilih kolom</li>
                <li>3. Periksa &amp; impor</li>
            </ol>

            <div class="imp-scroll">
                <table class="imp-preview" id="impPreview">
                    <thead>
                        <tr>
                            <th>Baris</th>
                            @foreach($colLabels as $i => $label)
                                <th data-col="{{ $i }}">{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($preview as $line)
                            <tr>
                                <td class="imp-num">{{ $line['r'] }}</td>
                                @foreach($line['c'] as $i => $cell)
                                    <td data-col="{{ $i }}">{{ is_scalar($cell) ? $cell : '' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="imp-legend">
                <span><i style="background: rgba(37, 99, 235, .45)"></i>Tanggal</span>
                <span><i style="background: rgba(217, 119, 6, .45)"></i>Keterangan</span>
                <span><i style="background: rgba(22, 163, 74, .45)"></i>Nominal</span>
            </div>

        </section>

        {{-- KOLOM --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">
                <div>
                    <span class="transaction-section-number">A</span>
                    <div>
                        <h2>Kolom Data</h2>
                        <p>Tentukan baris header dan kolom yang dipakai.</p>
                    </div>
                </div>
            </div>

            <div class="transaction-form-grid">

                <div class="transaction-field transaction-field-full">
                    <label for="headerRow">Baris header</label>
                    <select name="header_row" id="headerRow">
                        <option value="0" {{ (int) $guess['header'] === 0 ? 'selected' : '' }}>Tidak ada header (data mulai dari baris pertama)</option>
                        @foreach($headerRows as $r)
                            <option value="{{ $r }}" {{ (int) $guess['header'] === (int) $r ? 'selected' : '' }}>
                                Baris {{ $r }} adalah header
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field">
                    <label for="colDate">Kolom tanggal</label>
                    <select name="col_date" id="colDate" data-role="date">
                        @foreach($colLabels as $i => $label)
                            <option value="{{ $i }}" {{ (int) $guess['date'] === $i ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field">
                    <label for="colNotes">Kolom keterangan</label>
                    <select name="col_notes" id="colNotes" data-role="notes">
                        @foreach($colLabels as $i => $label)
                            <option value="{{ $i }}" {{ (int) $guess['notes'] === $i ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field transaction-field-full">
                    <label for="amountMode">Format nominal pada Excel</label>
                    <select name="amount_mode" id="amountMode">
                        <option value="single" {{ ($guess['amount_mode'] ?? 'single') === 'single' ? 'selected' : '' }}>Satu kolom nominal (tanda minus = pengeluaran)</option>
                        <option value="columns" {{ ($guess['amount_mode'] ?? 'single') === 'columns' ? 'selected' : '' }}>Dua kolom: uang masuk dan uang keluar</option>
                    </select>
                    <small class="imp-field-help">Ekspor ShopeePay biasanya memakai kolom Masuk dan Keluar. Sistem mengenali jenis transaksi dari kolom yang terisi.</small>
                </div>

                <div class="transaction-field" id="singleAmountField">
                    <label for="colAmount">Kolom nominal</label>
                    <select name="col_amount" id="colAmount" data-role="amount">
                        @foreach($colLabels as $i => $label)
                            <option value="{{ $i }}" {{ isset($guess['amount']) && (int) $guess['amount'] === $i ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field" id="incomeAmountField">
                    <label for="colIncome">Kolom uang masuk</label>
                    <select name="col_income" id="colIncome" data-role="income">
                        @foreach($colLabels as $i => $label)
                            <option value="{{ $i }}" {{ isset($guess['income']) && (int) $guess['income'] === $i ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field" id="expenseAmountField">
                    <label for="colExpense">Kolom uang keluar</label>
                    <select name="col_expense" id="colExpense" data-role="expense">
                        @foreach($colLabels as $i => $label)
                            <option value="{{ $i }}" {{ isset($guess['expense']) && (int) $guess['expense'] === $i ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

        </section>

        {{-- JENIS --}}
        <section class="transaction-card" id="typeModeSection">

            <div class="transaction-card-heading">
                <div>
                    <span class="transaction-section-number">B</span>
                    <div>
                        <h2>Jenis Transaksi</h2>
                        <p>Bagaimana menentukan pemasukan atau pengeluaran? Bisa diubah per baris di langkah berikutnya.</p>
                    </div>
                </div>
            </div>

            <div class="imp-mode-grid">
                <label class="imp-mode">
                    <input type="radio" name="type_mode" value="sign" {{ $guess['mode'] === 'sign' ? 'checked' : '' }}>
                    <strong>Dari tanda nominal</strong>
                    <small>Positif = pemasukan, negatif (−), kurung, atau “DB” = pengeluaran</small>
                </label>
                <label class="imp-mode">
                    <input type="radio" name="type_mode" value="expense" {{ $guess['mode'] === 'expense' ? 'checked' : '' }}>
                    <strong>Semua pengeluaran</strong>
                    <small>Nominal selalu dianggap uang keluar</small>
                </label>
                <label class="imp-mode">
                    <input type="radio" name="type_mode" value="income" {{ $guess['mode'] === 'income' ? 'checked' : '' }}>
                    <strong>Semua pemasukan</strong>
                    <small>Nominal selalu dianggap uang masuk</small>
                </label>
            </div>

        </section>

        {{-- DEFAULT --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">
                <div>
                    <span class="transaction-section-number">C</span>
                    <div>
                        <h2>Nilai Awal</h2>
                        <p>Dipakai untuk semua baris. Tetap bisa diubah massal atau per baris nanti.</p>
                    </div>
                </div>
            </div>

            <div class="transaction-form-grid">

                <div class="transaction-field">
                    <label for="walletId">Wallet</label>
                    <select name="wallet_id" id="walletId" required>
                        <option value="">Pilih wallet</option>
                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}" {{ (int) $defaultWalletId === (int) $wallet->id ? 'selected' : '' }}>
                                {{ $wallet->nama }}
                            </option>
                        @endforeach
                    </select>
                    @if($wallets->isEmpty())
                        <small class="imp-field-help">Belum ada wallet aktif untuk keluarga ini. Aktifkan atau tambahkan wallet terlebih dahulu.</small>
                    @endif
                </div>

                <div class="transaction-field">
                    <label for="ownerId">Pemilik dana</label>
                    <select name="owner_id" id="ownerId" required>
                        @foreach($familyUsers as $familyUser)
                            <option value="{{ $familyUser->id }}" {{ (int) $defaultOwnerId === (int) $familyUser->id ? 'selected' : '' }}>
                                {{ $familyUser->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field">
                    <label for="incomeCategoryId">Kategori pemasukan</label>
                    <select name="income_category_id" id="incomeCategoryId">
                        <option value="">Pilih nanti pada pemeriksaan</option>
                        @foreach($categories->where('type', 'income') as $category)
                            <option value="{{ $category->id }}" {{ (int) ($guess['income_category_id'] ?? 0) === (int) $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="transaction-field">
                    <label for="expenseCategoryId">Kategori pengeluaran</label>
                    <select name="expense_category_id" id="expenseCategoryId">
                        <option value="">Pilih nanti pada pemeriksaan</option>
                        @foreach($categories->where('type', 'expense') as $category)
                            <option value="{{ $category->id }}" {{ (int) ($guess['expense_category_id'] ?? 0) === (int) $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

        </section>

        <div class="transaction-actions">
            <a href="{{ route('transaction.import') }}" class="transaction-cancel">Ganti file</a>

            <button type="submit" class="transaction-submit">
                <span>Lanjut: Periksa Data</span>
                <span>→</span>
            </button>
        </div>

    </form>

</div>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function ()
{
    var table = document.getElementById('impPreview');
    var amountMode = document.getElementById('amountMode');

    function updateAmountMode()
    {
        var columnsMode = amountMode.value === 'columns';

        document.getElementById('singleAmountField').style.display = columnsMode ? 'none' : '';
        document.getElementById('incomeAmountField').style.display = columnsMode ? '' : 'none';
        document.getElementById('expenseAmountField').style.display = columnsMode ? '' : 'none';
        document.getElementById('typeModeSection').style.display = columnsMode ? 'none' : '';
    }

    function highlight()
    {
        table.querySelectorAll('[data-col]').forEach(function (el)
        {
            el.classList.remove('col-date', 'col-notes', 'col-amount', 'col-income', 'col-expense');
        });

        ['date', 'notes', 'amount', 'income', 'expense'].forEach(function (role)
        {
            var select = document.querySelector('select[data-role="' + role + '"]');

            if (!select || select.closest('.transaction-field').style.display === 'none')
            {
                return;
            }

            table.querySelectorAll('[data-col="' + select.value + '"]').forEach(function (el)
            {
                el.classList.add('col-' + role);
            });
        });
    }

    document.querySelectorAll('select[data-role]').forEach(function (select)
    {
        select.addEventListener('change', highlight);
    });

    amountMode.addEventListener('change', function ()
    {
        updateAmountMode();
        highlight();
    });

    updateAmountMode();
    highlight();
});
</script>
@endsection