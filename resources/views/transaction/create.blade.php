@extends('layouts.dashboard')

@section('title', isset($transaction) ? 'Edit Transaksi' : 'Tambah Transaksi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/transaction.css') }}">
@endsection

@section('content')

<div class="transaction-page">

    {{-- HEADER --}}
    <div class="transaction-header">

        <div>
            <span class="transaction-eyebrow">
                TRANSACTION
            </span>

            <h1>
                {{ isset($transaction) ? 'Edit Transaksi' : 'Tambah Transaksi' }}
            </h1>

            <p>
                Catat pergerakan uang dan kepemilikan dana keluarga.
            </p>
        </div>

    </div>


    {{-- FLASH SUCCESS --}}
    @if(session('success'))

        <div class="transaction-alert transaction-alert-success">
            <span class="transaction-alert-icon">
                ✓
            </span>

            <span>
                {{ session('success') }}
            </span>
        </div>

    @endif


    {{-- VALIDATION ERRORS --}}
    @if($errors->any())

        <div class="transaction-alert transaction-alert-error">

            <div class="transaction-alert-icon">
                !
            </div>

            <div>

                @foreach($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        </div>

    @endif


    <form
        method="POST"
        action="{{ isset($transaction) ? route('transaction.update', $transaction->id) : route('transaction.store') }}"
        id="transactionForm"
    >

        @csrf

        @if(isset($transaction))
            @method('PUT')
        @endif

        {{-- TRANSACTION TYPE --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">

                <div>
                    <span class="transaction-section-number">
                        01
                    </span>

                    <div>
                        <h2>
                            Jenis Transaksi
                        </h2>

                        <p>
                            Pilih apa yang terjadi pada dana.
                        </p>
                    </div>
                </div>

            </div>


            <div class="transaction-type-grid">

                <button
                    type="button"
                    class="transaction-type-option is-active"
                    data-transaction-type="income"
                >

                    <span class="transaction-type-icon">
                        ↑
                    </span>

                    <span class="transaction-type-text">
                        <strong>Pemasukan</strong>
                        <small>Uang masuk ke wallet</small>
                    </span>

                </button>


                <button
                    type="button"
                    class="transaction-type-option"
                    data-transaction-type="expense"
                >

                    <span class="transaction-type-icon">
                        ↓
                    </span>

                    <span class="transaction-type-text">
                        <strong>Pengeluaran</strong>
                        <small>Uang keluar dari wallet</small>
                    </span>

                </button>


                <button
                    type="button"
                    class="transaction-type-option"
                    data-transaction-type="wallet_transfer"
                >

                    <span class="transaction-type-icon">
                        ⇆
                    </span>

                    <span class="transaction-type-text">
                        <strong>Perpindahan Dana</strong>
                        <small>Antarwallet atau dalam wallet yang sama</small>
                    </span>

                </button>


                @if(($editData['type'] ?? null) === 'ownership_transfer')
                <button
                    type="button"
                    class="transaction-type-option"
                    data-transaction-type="ownership_transfer"
                >

                    <span class="transaction-type-icon">
                        ⇄
                    </span>

                    <span class="transaction-type-text">
                        <strong>Kepemilikan</strong>
                        <small>Ubah pemilik dana</small>
                    </span>

                </button>
                @endif

            </div>


            <input
                type="hidden"
                name="type"
                id="transactionType"
                value="{{ old('type', $editData['type'] ?? 'income') }}"
            >

        </section>


        {{-- BASIC TRANSACTION --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">

                <div>
                    <span class="transaction-section-number">
                        02
                    </span>

                    <div>
                        <h2>
                            Detail Transaksi
                        </h2>

                        <p>
                            Tentukan wallet, nominal, dan tanggal.
                        </p>
                    </div>
                </div>

            </div>


            <div class="transaction-form-grid">

                {{-- WALLET --}}
                <div class="transaction-field transaction-field-full">

                    <label for="transactionWallet">
                        Wallet
                    </label>

                    <select
                        name="wallet_id"
                        id="transactionWallet"
                        required
                    >

                        <option value="">
                            Pilih wallet
                        </option>

                        @foreach($wallets as $wallet)

                            <option
                                value="{{ $wallet->id }}"
                                {{ old('wallet_id', $editData['wallet_id'] ?? '') == $wallet->id ? 'selected' : '' }}
                            >
                                {{ $wallet->nama }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- DESTINATION WALLET --}}
                <div
                    class="transaction-field transaction-field-full"
                    id="destinationWalletField"
                    style="display: none;"
                >

                    <label for="destinationWallet">
                        Wallet Tujuan
                    </label>

                    <select
                        name="destination_wallet_id"
                        id="destinationWallet"
                    >

                        <option value="">
                            Pilih wallet tujuan
                        </option>

                        @foreach($wallets as $wallet)

                            <option
                                value="{{ $wallet->id }}"
                                {{ old('destination_wallet_id', $editData['destination_wallet_id'] ?? '') == $wallet->id ? 'selected' : '' }}
                            >
                                {{ $wallet->nama }}
                            </option>

                        @endforeach

                    </select>

                    <small class="transaction-field-help">
                        Pilih wallet lain untuk memindahkan uang, atau pilih wallet yang sama untuk mengalihkan kepemilikan tanpa mengubah saldo total wallet.
                    </small>

                </div>


                {{-- CATEGORY --}}
                <div class="transaction-field transaction-field-full">

                    <label for="transactionCategory">
                        Kategori
                    </label>

                    <select
                        name="category_id"
                        id="transactionCategory"
                        required
                    >

                        <option value="">
                            Pilih kategori
                        </option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                data-category-type="{{ $category->type }}"
                                {{ old('category_id', $editData['category_id'] ?? '') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->nama }}
                            </option>

                        @endforeach

                    </select>

                    <small id="categoryHelp" class="transaction-field-help">
                        Kategori harus sesuai dengan jenis transaksi.
                    </small>

                </div>


                {{-- AMOUNT --}}
                <div class="transaction-field">

                    <label for="transactionAmount">
                        Nominal
                    </label>

                    <div class="transaction-money-input">

                        <span>
                            Rp
                        </span>

                        <input
                            type="number"
                            name="amount"
                            id="transactionAmount"
                            min="1"
                            step="1"
                            value="{{ old('amount', $editData['amount'] ?? '') }}"
                            placeholder="0"
                            required
                        >

                    </div>

                </div>


                {{-- DATE --}}
                <div class="transaction-field">

                    <label for="transactionDate">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="date"
                        id="transactionDate"
                        value="{{ old('date', $editData['date'] ?? date('Y-m-d')) }}"
                        required
                    >

                </div>

            </div>

        </section>


        {{-- OWNERSHIP --}}
        <section
            class="transaction-card"
            id="ownershipSection"
        >

            <div class="transaction-card-heading">

                <div>
                    <span class="transaction-section-number">
                        03
                    </span>

                    <div>
                        <h2 id="allocationTitle">
                            Pemilik Dana
                        </h2>

                        <p id="allocationDescription">
                            Tentukan siapa yang menerima pemasukan ini.
                        </p>
                    </div>
                </div>

            </div>


            {{-- NORMAL ALLOCATION --}}
            <div id="normalAllocation">

                <div class="allocation-summary">

                    <div>
                        <span>
                            Total dialokasikan
                        </span>

                        <strong id="allocationTotal">
                            Rp 0
                        </strong>
                    </div>

                    <div id="allocationStatus">
                        Belum sesuai nominal
                    </div>

                </div>


                <div class="allocation-list">

                    @foreach($familyUsers as $familyUser)

                        <div
                            class="allocation-row"
                            data-user-id="{{ $familyUser->id }}"
                        >

                            <div class="allocation-person">

                                <div class="allocation-avatar">
                                    {{ strtoupper(substr($familyUser->nama, 0, 1)) }}
                                </div>

                                <div>

                                    <strong>
                                        {{ $familyUser->nama }}
                                    </strong>

                                    <small class="allocation-direction-label">
                                        Menerima dana
                                    </small>

                                </div>

                            </div>


                            <div class="allocation-money">

                                <span>
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    class="allocation-input"
                                    data-user-id="{{ $familyUser->id }}"
                                    min="0"
                                    step="1"
                                    value="{{ collect(old('allocations', $editData['allocations'] ?? []))->where('user_id', $familyUser->id)->sum('amount') }}"
                                    placeholder="0"
                                >

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- OWNERSHIP TRANSFER --}}
            <div
                id="ownershipTransferAllocation"
                class="ownership-transfer-box"
            >

                <div class="ownership-transfer-arrow">

                    <div class="ownership-person">

                        <span>
                            Dana berasal dari
                        </span>

                        <select id="ownershipFrom">

                            <option value="">
                                Pilih pemilik asal
                            </option>

                            @foreach($familyUsers as $familyUser)

                                <option value="{{ $familyUser->id }}">
                                    {{ $familyUser->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <span class="transfer-arrow">
                        →
                    </span>


                    <div class="ownership-person">

                        <span>
                            Dana menjadi milik
                        </span>

                        <select id="ownershipTo">

                            <option value="">
                                Pilih pemilik tujuan
                            </option>

                            @foreach($familyUsers as $familyUser)

                                <option value="{{ $familyUser->id }}">
                                    {{ $familyUser->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                <div class="ownership-transfer-info">
                    Wallet tetap sama. Yang berubah adalah kepemilikan dana.
                </div>

            </div>

        </section>


        {{-- WALLET TRANSFER OWNERSHIP --}}
        <section
            class="transaction-card"
            id="walletTransferOwnershipSection"
        >

            <div class="transaction-card-heading">

                <div>
                    <h2>
                        Pemilik Transfer Wallet
                    </h2>

                    <p>
                        Tentukan siapa pemilik dana sebelum dan sesudah transfer.
                    </p>
                </div>

            </div>


            <div
                id="walletTransferAllocation"
                class="ownership-transfer-box"
                style="display: none;"
            >

                <div class="ownership-transfer-arrow">

                    <div class="ownership-person">

                        <span>
                            Pemilik dana di wallet sumber
                        </span>

                        <select id="transferFromOwner">

                            <option value="">
                                Pilih pemilik asal
                            </option>

                            @foreach($familyUsers as $familyUser)

                                <option value="{{ $familyUser->id }}">
                                    {{ $familyUser->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <span class="transfer-arrow">
                        →
                    </span>

                    <div class="ownership-person">

                        <span>
                            Pemilik dana di wallet tujuan
                        </span>

                        <select id="transferToOwner">

                            <option value="">
                                Pilih pemilik tujuan
                            </option>

                            @foreach($familyUsers as $familyUser)

                                <option value="{{ $familyUser->id }}">
                                    {{ $familyUser->nama }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="ownership-transfer-info">
                    Tentukan siapa pemilik dana di wallet sumber dan siapa pemilik dana setelah uang masuk ke wallet tujuan.
                </div>

            </div>

        </section>


        {{-- DEBT --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">

                <div>
                    <span class="transaction-section-number">
                        04
                    </span>

                    <div>
                        <h2>
                            Hutang / Piutang
                        </h2>

                        <p>
                            Tambahkan jika transaksi ini juga menciptakan kewajiban.
                        </p>
                    </div>
                </div>


                <label class="transaction-switch">

                    <input
                        type="checkbox"
                        id="debtToggle"
                        {{ old('debt') || !empty($editData['debt'] ?? null) ? 'checked' : '' }}
                    >

                    <span></span>

                </label>

            </div>


            <div
                id="debtSection"
                class="debt-section"
            >

                {{-- INTERNAL / EXTERNAL --}}
                <div class="debt-mode-grid">

                    <button
                        type="button"
                        class="debt-mode-option is-active"
                        data-debt-mode="internal"
                    >
                        Antar anggota keluarga
                    </button>

                    <button
                        type="button"
                        class="debt-mode-option"
                        data-debt-mode="external"
                    >
                        Dengan pihak luar
                    </button>

                </div>


                {{-- INTERNAL DEBT --}}
                <div id="internalDebtFields">

                    <div class="transaction-form-grid">

                        <div class="transaction-field">

                            <label for="debtDebitur">
                                Yang berutang
                            </label>

                            <select id="debtDebitur">

                                <option value="">
                                    Pilih anggota keluarga
                                </option>

                                @foreach($familyUsers as $familyUser)

                                    <option value="{{ $familyUser->id }}">
                                        {{ $familyUser->nama }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="transaction-field">

                            <label for="debtKreditur">
                                Yang memberi pinjaman
                            </label>

                            <select id="debtKreditur">

                                <option value="">
                                    Pilih anggota keluarga
                                </option>

                                @foreach($familyUsers as $familyUser)

                                    <option value="{{ $familyUser->id }}">
                                        {{ $familyUser->nama }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>


                {{-- EXTERNAL DEBT --}}
                <div
                    id="externalDebtFields"
                    class="external-debt-fields"
                >

                    <div class="transaction-field">

                        <label for="externalRelation">
                            Hubungan transaksi
                        </label>

                        <select id="externalRelation">

                            <option value="family_borrows">
                                Anggota keluarga berutang kepada pihak luar
                            </option>

                            <option value="family_lends">
                                Anggota keluarga memberi pinjaman kepada pihak luar
                            </option>

                        </select>

                    </div>


                    <div class="transaction-form-grid">

                        <div class="transaction-field">

                            <label for="externalFamilyUser">
                                Anggota keluarga
                            </label>

                            <select id="externalFamilyUser">

                                <option value="">
                                    Pilih anggota keluarga
                                </option>

                                @foreach($familyUsers as $familyUser)

                                    <option value="{{ $familyUser->id }}">
                                        {{ $familyUser->nama }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="transaction-field">

                            <label for="externalPartyName">
                                Nama pihak luar
                            </label>

                            <input
                                type="text"
                                id="externalPartyName"
                                maxlength="255"
                                placeholder="Contoh: Pak Budi"
                            >

                        </div>

                    </div>

                </div>


                {{-- DEBT COMMON --}}
                <div class="transaction-form-grid">

                    <div class="transaction-field">

                        <label for="debtDueDate">
                            Jatuh tempo
                        </label>

                        <input
                            type="date"
                            id="debtDueDate"
                        >

                    </div>


                    <div class="transaction-field">

                        <label for="debtDescription">
                            Keterangan
                        </label>

                        <input
                            type="text"
                            id="debtDescription"
                            maxlength="255"
                            placeholder="Contoh: Pinjaman keluarga"
                        >

                    </div>

                </div>

            </div>

        </section>


        {{-- NOTES --}}
        <section class="transaction-card">

            <div class="transaction-card-heading">

                <div>
                    <span class="transaction-section-number">
                        05
                    </span>

                    <div>
                        <h2>
                            Catatan
                        </h2>

                        <p>
                            Tambahkan keterangan jika diperlukan.
                        </p>
                    </div>
                </div>

            </div>


            <div class="transaction-field">

                <textarea
                    name="notes"
                    id="transactionNotes"
                    rows="4"
                    maxlength="1000"
                    placeholder="Contoh: Belanja kebutuhan rumah bulan ini..."
                >{{ old('notes', $editData['notes'] ?? '') }}</textarea>

            </div>

        </section>


        {{-- ACTION --}}
        <div class="transaction-actions">

            <a
                href="{{ route('dashboard') }}"
                class="transaction-cancel"
            >
                Batal
            </a>

            <button
                type="submit"
                class="transaction-submit"
                id="transactionSubmit"
            >
                <span>
                    {{ isset($transaction) ? 'Perbarui Transaksi' : 'Simpan Transaksi' }}
                </span>

                <span>
                    →
                </span>
            </button>

        </div>

    </form>

</div>

@endsection


@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('transactionForm');

    const typeInput = document.getElementById('transactionType');

    const amountInput = document.getElementById('transactionAmount');

    const categoryInput = document.getElementById('transactionCategory');

    const destinationWalletField = document.getElementById('destinationWalletField');

    const destinationWallet = document.getElementById('destinationWallet');

    const walletTransferAllocation = document.getElementById('walletTransferAllocation');

    const walletTransferOwnershipSection = document.getElementById('walletTransferOwnershipSection');

    const transferFromOwner = document.getElementById('transferFromOwner');

    const transferToOwner = document.getElementById('transferToOwner');

    const typeOptions = document.querySelectorAll(
        '[data-transaction-type]'
    );

    const normalAllocation = document.getElementById(
        'normalAllocation'
    );

    const ownershipTransferAllocation = document.getElementById(
        'ownershipTransferAllocation'
    );

    const allocationTitle = document.getElementById(
        'allocationTitle'
    );

    const allocationDescription = document.getElementById(
        'allocationDescription'
    );

    const allocationTotal = document.getElementById(
        'allocationTotal'
    );

    const allocationStatus = document.getElementById(
        'allocationStatus'
    );

    const allocationInputs = document.querySelectorAll(
        '.allocation-input'
    );

    const directionLabels = document.querySelectorAll(
        '.allocation-direction-label'
    );

    const ownershipFrom = document.getElementById(
        'ownershipFrom'
    );

    const ownershipTo = document.getElementById(
        'ownershipTo'
    );

    const debtToggle = document.getElementById(
        'debtToggle'
    );

    const debtSection = document.getElementById(
        'debtSection'
    );

    const debtModeOptions = document.querySelectorAll(
        '[data-debt-mode]'
    );

    const internalDebtFields = document.getElementById(
        'internalDebtFields'
    );

    const externalDebtFields = document.getElementById(
        'externalDebtFields'
    );

    const debtDebitur = document.getElementById(
        'debtDebitur'
    );

    const debtKreditur = document.getElementById(
        'debtKreditur'
    );

    const externalRelation = document.getElementById(
        'externalRelation'
    );

    const externalFamilyUser = document.getElementById(
        'externalFamilyUser'
    );

    const externalPartyName = document.getElementById(
        'externalPartyName'
    );

    const debtDueDate = document.getElementById(
        'debtDueDate'
    );

    const debtDescription = document.getElementById(
        'debtDescription'
    );

    let currentDebtMode = 'internal';


    function formatRupiah(number)
    {
        return 'Rp ' + Number(number || 0).toLocaleString('id-ID');
    }


    function getTransactionType()
    {
        return typeInput.value;
    }


    function updateTransactionType(type)
    {
        typeInput.value = type;

        typeOptions.forEach(function (button) {

            button.classList.toggle(
                'is-active',
                button.dataset.transactionType === type
            );

        });

        destinationWalletField.style.display =
            type === 'wallet_transfer' ? 'block' : 'none';

        walletTransferOwnershipSection.style.display =
            type === 'wallet_transfer' ? 'block' : 'none';

        walletTransferAllocation.style.display =
            type === 'wallet_transfer' ? 'block' : 'none';

        if (type !== 'wallet_transfer')
        {
            destinationWallet.value = '';
            transferFromOwner.value = '';
            transferToOwner.value = '';
            resetTransferOwnerOptions();
        }

        if (type === 'income')
        {
            normalAllocation.style.display = 'block';
            ownershipTransferAllocation.style.display = 'none';

            allocationTitle.textContent = 'Pemilik Dana';
            allocationDescription.textContent =
                'Tentukan siapa yang menerima pemasukan ini.';

            directionLabels.forEach(function (label) {
                label.textContent = 'Menerima dana';
            });
        }

        if (type === 'expense')
        {
            normalAllocation.style.display = 'block';
            ownershipTransferAllocation.style.display = 'none';

            allocationTitle.textContent = 'Sumber Dana';
            allocationDescription.textContent =
                'Tentukan pemilik dana yang digunakan untuk pengeluaran.';

            directionLabels.forEach(function (label) {
                label.textContent = 'Mengeluarkan dana';
            });
        }

        if (type === 'ownership_transfer')
        {
            normalAllocation.style.display = 'none';
            ownershipTransferAllocation.style.display = 'block';

            allocationTitle.textContent = 'Perubahan Kepemilikan';
            allocationDescription.textContent =
                'Pindahkan kepemilikan dana tanpa mengubah saldo wallet.';
        }

        if (type === 'wallet_transfer')
        {
            normalAllocation.style.display = 'none';
            ownershipTransferAllocation.style.display = 'none';

            allocationTitle.textContent = 'Pemilik Transfer';
            allocationDescription.textContent =
                'Tentukan pemilik dana di wallet sumber dan wallet tujuan.';

            debtModeOptions.forEach(function (button) {
                button.style.display =
                    button.dataset.debtMode === 'internal' ? 'block' : 'none';
            });

            if (currentDebtMode !== 'internal')
            {
                updateDebtMode('internal');
            }
        }
        else
        {
            debtModeOptions.forEach(function (button) {
                button.style.display = '';
            });
        }

        const debtModeGrid = document.querySelector('.debt-mode-grid');

        if (type === 'wallet_transfer' || type === 'ownership_transfer')
        {
            debtModeGrid.style.display = 'none';
            internalDebtFields.style.display = 'none';
            externalDebtFields.style.display = 'none';
            currentDebtMode = 'internal';
        }
        else
        {
            debtModeGrid.style.display = '';
            updateDebtMode(currentDebtMode);
        }

        updateCategoryOptions();
        updateDestinationWalletOptions();
        updateAllocationTotal();
    }


    function updateCategoryOptions()
    {
        const type = getTransactionType();
        let hasSelected = false;

        categoryInput.querySelectorAll('option').forEach(function (option) {

            if (!option.value)
            {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const visible = option.dataset.categoryType === type;

            option.hidden = !visible;
            option.disabled = !visible;

            if (visible && option.selected)
            {
                hasSelected = true;
            }
        });

        if (!hasSelected)
        {
            categoryInput.value = '';
        }
    }


    function updateDestinationWalletOptions()
    {
        destinationWallet.querySelectorAll('option').forEach(function (option) {
            option.disabled = false;
        });
    }


    function resetTransferOwnerOptions()
    {
        transferToOwner.querySelectorAll('option').forEach(function (option) {
            option.disabled = false;
        });
    }


    function updateTransferOwnerOptions()
    {
        // Pemilik yang sama boleh dipilih untuk transfer antarwallet miliknya sendiri.
        // Jika hutang diaktifkan, service akan menolak debitur dan kreditur yang sama.
        transferToOwner.querySelectorAll('option').forEach(function (option) {
            option.disabled = false;
        });
    }



    function updateAllocationTotal()
    {
        let total = 0;

        allocationInputs.forEach(function (input) {
            total += Number(input.value || 0);
        });

        allocationTotal.textContent = formatRupiah(total);

        const amount = Number(amountInput.value || 0);

        if (getTransactionType() === 'ownership_transfer')
        {
            allocationStatus.textContent =
                'Atur pemilik asal dan tujuan.';

            allocationStatus.classList.remove(
                'is-valid',
                'is-invalid'
            );

            return;
        }

        if (total === 0)
        {
            allocationStatus.textContent =
                'Belum ada alokasi.';

            allocationStatus.classList.remove(
                'is-valid',
                'is-invalid'
            );

            return;
        }

        if (total === amount)
        {
            allocationStatus.textContent =
                'Alokasi sesuai nominal.';

            allocationStatus.classList.add(
                'is-valid'
            );

            allocationStatus.classList.remove(
                'is-invalid'
            );
        }
        else
        {
            allocationStatus.textContent =
                'Alokasi belum sesuai nominal.';

            allocationStatus.classList.add(
                'is-invalid'
            );

            allocationStatus.classList.remove(
                'is-valid'
            );
        }
    }


    function updateDebtVisibility()
    {
        debtSection.classList.toggle(
            'is-open',
            debtToggle.checked
        );
    }


    function updateDebtMode(mode)
    {
        currentDebtMode = mode;

        debtModeOptions.forEach(function (button) {

            button.classList.toggle(
                'is-active',
                button.dataset.debtMode === mode
            );

        });


        if (mode === 'internal')
        {
            internalDebtFields.style.display = 'block';
            externalDebtFields.style.display = 'none';
        }
        else
        {
            internalDebtFields.style.display = 'none';
            externalDebtFields.style.display = 'block';
        }
    }


    function removeGeneratedFields()
    {
        form.querySelectorAll(
            '.transaction-generated-field'
        ).forEach(function (element) {
            element.remove();
        });
    }


    function addHiddenField(name, value)
    {
        const input = document.createElement('input');

        input.type = 'hidden';
        input.name = name;
        input.value = value;
        input.className = 'transaction-generated-field';

        form.appendChild(input);
    }


    function buildAllocations()
    {
        const type = getTransactionType();
        let index = 0;

        if (type === 'income' || type === 'expense')
        {
            allocationInputs.forEach(function (input) {

                const amount = Number(input.value || 0);

                if (amount <= 0)
                {
                    return;
                }

                const userId = input.dataset.userId;
                const direction = type === 'income' ? 'credit' : 'debit';

                addHiddenField('allocations[' + index + '][user_id]', userId);
                addHiddenField('allocations[' + index + '][amount]', amount);
                addHiddenField('allocations[' + index + '][direction]', direction);

                index++;
            });
        }

        if (type === 'ownership_transfer')
        {
            const from = ownershipFrom.value;
            const to = ownershipTo.value;
            const amount = Number(amountInput.value || 0);

            if (from && to && amount > 0)
            {
                addHiddenField('allocations[0][user_id]', from);
                addHiddenField('allocations[0][amount]', amount);
                addHiddenField('allocations[0][direction]', 'debit');
                addHiddenField('allocations[1][user_id]', to);
                addHiddenField('allocations[1][amount]', amount);
                addHiddenField('allocations[1][direction]', 'credit');
            }
        }

        if (type === 'wallet_transfer')
        {
            const from = transferFromOwner.value;
            const to = transferToOwner.value;
            const amount = Number(amountInput.value || 0);

            if (from && to && amount > 0)
            {
                addHiddenField('allocations[0][user_id]', from);
                addHiddenField('allocations[0][amount]', amount);
                addHiddenField('allocations[0][direction]', 'debit');
                addHiddenField('allocations[1][user_id]', to);
                addHiddenField('allocations[1][amount]', amount);
                addHiddenField('allocations[1][direction]', 'credit');
            }
        }
    }



    
    function buildDebt()
    {
        if (!debtToggle.checked)
        {
            return;
        }

        let debtDirection = 'hutang';

        if (getTransactionType() === 'expense')
        {
            debtDirection = 'piutang';
        }

        addHiddenField('debt[arah]', debtDirection);

        if (getTransactionType() === 'wallet_transfer')
        {
            if (transferToOwner.value)
            {
                addHiddenField(
                    'debt[debitur]',
                    transferToOwner.value
                );
            }

            if (transferFromOwner.value)
            {
                addHiddenField(
                    'debt[kreditur]',
                    transferFromOwner.value
                );
            }
        }
        else if (getTransactionType() === 'ownership_transfer')
        {
            if (ownershipTo.value)
            {
                addHiddenField(
                    'debt[debitur]',
                    ownershipTo.value
                );
            }

            if (ownershipFrom.value)
            {
                addHiddenField(
                    'debt[kreditur]',
                    ownershipFrom.value
                );
            }
        }
        else if (currentDebtMode === 'internal')
        {
            if (debtDebitur.value)
            {
                addHiddenField(
                    'debt[debitur]',
                    debtDebitur.value
                );
            }

            if (debtKreditur.value)
            {
                addHiddenField(
                    'debt[kreditur]',
                    debtKreditur.value
                );
            }
        }
        else
        {
            const familyUser = externalFamilyUser.value;
            const relation = externalRelation.value;

            if (relation === 'family_borrows' && familyUser)
            {
                addHiddenField(
                    'debt[debitur]',
                    familyUser
                );
            }

            if (relation === 'family_lends' && familyUser)
            {
                addHiddenField(
                    'debt[kreditur]',
                    familyUser
                );
            }

            if (externalPartyName.value.trim())
            {
                addHiddenField(
                    'debt[pihak_nama]',
                    externalPartyName.value.trim()
                );
            }
        }

        if (debtDueDate.value)
        {
            addHiddenField(
                'debt[due_date]',
                debtDueDate.value
            );
        }

        if (debtDescription.value.trim())
        {
            addHiddenField(
                'debt[deskripsi]',
                debtDescription.value.trim()
            );
        }
    }




    typeOptions.forEach(function (button) {

        button.addEventListener('click', function () {

            updateTransactionType(
                button.dataset.transactionType
            );

        });

    });


    allocationInputs.forEach(function (input) {

        input.addEventListener('input', function () {
            updateAllocationTotal();
        });

    });


    amountInput.addEventListener('input', function () {
        updateAllocationTotal();
    });


    categoryInput.addEventListener('change', function () {
        updateCategoryOptions();
    });


    document.getElementById('transactionWallet').addEventListener('change', function () {
        updateDestinationWalletOptions();
    });


    destinationWallet.addEventListener('change', function () {
        updateAllocationTotal();
    });


    transferFromOwner.addEventListener('change', function () {
        updateTransferOwnerOptions();
    });


    transferToOwner.addEventListener('change', function () {
        updateAllocationTotal();
    });


    ownershipFrom.addEventListener('change', function () {

        if (ownershipFrom.value)
        {
            ownershipTo.querySelectorAll('option').forEach(
                function (option) {

                    option.disabled =
                        option.value === ownershipFrom.value;

                }
            );
        }

        updateAllocationTotal();
    });


    ownershipTo.addEventListener('change', function () {
        updateAllocationTotal();
    });


    debtToggle.addEventListener('change', function () {
        updateDebtVisibility();
    });


    debtModeOptions.forEach(function (button) {

        button.addEventListener('click', function () {

            updateDebtMode(
                button.dataset.debtMode
            );

        });

    });


    form.addEventListener('submit', function (event) {

        removeGeneratedFields();

        buildAllocations();

        buildDebt();

        const type = getTransactionType();

        const amount = Number(
            amountInput.value || 0
        );


        if (type === 'income' || type === 'expense')
        {
            let allocationTotalValue = 0;

            allocationInputs.forEach(function (input) {
                allocationTotalValue += Number(
                    input.value || 0
                );
            });

            if (allocationTotalValue !== amount)
            {
                event.preventDefault();

                updateAllocationTotal();

                alert(
                    'Total alokasi pemilik harus sama dengan nominal transaksi.'
                );

                return;
            }
        }


        if (type === 'ownership_transfer')
        {
            if (
                !ownershipFrom.value ||
                !ownershipTo.value
            )
            {
                event.preventDefault();

                alert(
                    'Pilih pemilik asal dan pemilik tujuan.'
                );

                return;
            }

            if (
                ownershipFrom.value ===
                ownershipTo.value
            )
            {
                event.preventDefault();

                alert(
                    'Pemilik asal dan tujuan tidak boleh sama.'
                );

                return;
            }
        }


        if (type === 'wallet_transfer')
        {
            if (!destinationWallet.value)
            {
                event.preventDefault();
                alert('Pilih wallet tujuan.');
                return;
            }

            if (!categoryInput.value)
            {
                event.preventDefault();
                alert('Pilih kategori transfer wallet.');
                return;
            }

            if (!transferFromOwner.value || !transferToOwner.value)
            {
                event.preventDefault();
                alert('Pilih pemilik dana di wallet sumber dan wallet tujuan.');
                return;
            }

        }

        if (!categoryInput.value)
        {
            event.preventDefault();
            alert('Pilih kategori transaksi.');
            return;
        }


        if (debtToggle.checked)
        {
            if (type === 'wallet_transfer')
            {
                if (!transferFromOwner.value || !transferToOwner.value)
                {
                    event.preventDefault();
                    alert('Untuk transfer dengan hutang, pilih pemilik sumber dan pemilik tujuan.');
                    return;
                }
            }
            else if (
                currentDebtMode === 'internal'
                && type !== 'ownership_transfer'
            )
            {
                if (
                    !debtDebitur.value ||
                    !debtKreditur.value
                )
                {
                    event.preventDefault();

                    alert(
                        'Pilih debitur dan kreditur.'
                    );

                    return;
                }

                if (
                    debtDebitur.value ===
                    debtKreditur.value
                )
                {
                    event.preventDefault();

                    alert(
                        'Debitur dan kreditur tidak boleh sama.'
                    );

                    return;
                }
            }


            if (currentDebtMode === 'external')
            {
                if (
                    !externalFamilyUser.value ||
                    !externalPartyName.value.trim()
                )
                {
                    event.preventDefault();

                    alert(
                        'Pilih anggota keluarga dan isi nama pihak luar.'
                    );

                    return;
                }
            }
        }


        const submitButton =
            document.getElementById(
                'transactionSubmit'
            );

        submitButton.disabled = true;

        submitButton.classList.add(
            'is-loading'
        );

        submitButton.querySelector(
            'span:first-child'
        ).textContent = 'Menyimpan...';

    });


    const editData = @json($editData ?? null);
    const oldAllocations = @json(old('allocations', []));
    const oldDebt = @json(old('debt', $editData['debt'] ?? null));
    const initialType = typeInput.value || 'income';

    updateTransactionType(initialType);

    if (editData)
    {
        document.getElementById('transactionWallet').value =
            editData.wallet_id || '';
        destinationWallet.value = editData.destination_wallet_id || '';
        categoryInput.value = editData.category_id || '';
        amountInput.value = editData.amount || '';
        document.getElementById('transactionDate').value = editData.date || '';
        document.getElementById('transactionNotes').value = editData.notes || '';
    }

    const initialAllocations =
        Array.isArray(oldAllocations) && oldAllocations.length
            ? oldAllocations
            : (editData && Array.isArray(editData.allocations)
                ? editData.allocations
                : []);

    initialAllocations.forEach(function (allocation) {
        const input = document.querySelector(
            '.allocation-input[data-user-id="' + allocation.user_id + '"]'
        );

        if (input)
        {
            input.value = Number(allocation.amount || 0);
        }

        if (allocation.direction === 'debit' && initialType === 'ownership_transfer')
        {
            ownershipFrom.value = allocation.user_id;
        }

        if (allocation.direction === 'credit' && initialType === 'ownership_transfer')
        {
            ownershipTo.value = allocation.user_id;
        }

        if (allocation.direction === 'debit' && initialType === 'wallet_transfer')
        {
            transferFromOwner.value = allocation.user_id;
        }

        if (allocation.direction === 'credit' && initialType === 'wallet_transfer')
        {
            transferToOwner.value = allocation.user_id;
        }
    });

    if (editData && editData.destination_wallet_id)
    {
        destinationWallet.value = editData.destination_wallet_id;
    }

    if (oldDebt || (editData && editData.debt))
    {
        debtToggle.checked = true;
        const debt = oldDebt || editData.debt;
        debtDueDate.value = debt.due_date || '';
        debtDescription.value = debt.deskripsi || '';

        if (initialType === 'wallet_transfer' || initialType === 'ownership_transfer')
        {
            currentDebtMode = 'internal';
        }
        else if (debt.debitur && debt.kreditur)
        {
            currentDebtMode = 'internal';
            debtDebitur.value = debt.debitur;
            debtKreditur.value = debt.kreditur;
        }
        else
        {
            currentDebtMode = 'external';
            externalRelation.value = debt.debitur ? 'family_borrows' : 'family_lends';
            externalFamilyUser.value = debt.debitur || debt.kreditur || '';
            externalPartyName.value = debt.pihak_nama || '';
        }
    }

    updateTransactionType(initialType);
    updateCategoryOptions();
    updateDestinationWalletOptions();
    updateTransferOwnerOptions();
    updateDebtMode(currentDebtMode);
    updateDebtVisibility();
    updateAllocationTotal();

});
</script>

@endsection