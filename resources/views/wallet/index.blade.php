@extends('layouts.dashboard')

@section('title', 'Wallet')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/wallet.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
<div class="wallet-page">

    <div class="wallet-header">
        <div>
            <div class="wallet-eyebrow">
                Keuangan Keluarga
            </div>

            <h1>Wallet</h1>

            <p>
                Kelola sumber dana keluarga dalam satu tempat.
            </p>
        </div>

        <button
            type="button"
            class="wallet-add-button"
            data-wallet-modal="add"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M12 5v14"></path>
                <path d="M5 12h14"></path>
            </svg>

            <span>Tambah</span>
        </button>
    </div>

    @if(session('success'))
        <div class="wallet-alert success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M20 6L9 17l-5-5"></path>
            </svg>

            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="wallet-alert error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 8v5"></path>
                <path d="M12 16h.01"></path>
            </svg>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <section class="wallet-total-card">

        <div class="wallet-total-label">
            Total Saldo Aktif
        </div>

        <div class="wallet-total-value">
            Rp {{ number_format($totalSaldo, 0, ',', '.') }}
        </div>

        <div class="wallet-total-meta">
            {{ $wallets->where('status', true)->count() }} wallet aktif
        </div>

    </section>

    <section class="wallet-section">

        <div class="wallet-section-header">
            <div>
                <h2>Daftar Wallet</h2>
                <span>{{ $wallets->count() }} wallet</span>
            </div>
        </div>

        @if($wallets->isEmpty())

            <div class="wallet-empty">

                <div class="wallet-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                        <path d="M7 6V4h10v2"></path>
                        <path d="M3 11h18"></path>
                        <circle cx="16" cy="15" r="1"></circle>
                    </svg>
                </div>

                <h3>Belum ada wallet</h3>

                <p>
                    Tambahkan wallet pertama untuk mulai mengatur keuangan keluarga.
                </p>

                <button
                    type="button"
                    class="wallet-empty-button"
                    data-wallet-modal="add"
                >
                    Tambah Wallet
                </button>

            </div>

        @else

            <div class="wallet-list">

                @foreach($wallets as $wallet)

                    <article class="wallet-card {{ !$wallet->status ? 'is-inactive' : '' }}">

                        <div class="wallet-card-top">

                            <div class="wallet-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                                    <path d="M7 6V4h10v2"></path>
                                    <path d="M3 11h18"></path>
                                    <circle cx="16" cy="15" r="1"></circle>
                                </svg>
                            </div>

                            <div class="wallet-card-info">

                                <div class="wallet-card-name">
                                    {{ $wallet->nama }}

                                    @if(!$wallet->status)
                                        <span class="wallet-status-badge">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>

                                <div class="wallet-card-description">
                                    {{ $wallet->deskripsi ?: 'Tidak ada deskripsi' }}
                                </div>

                            </div>

                            <button
                                type="button"
                                class="wallet-menu-button"
                                data-wallet-edit="{{ $wallet->id }}"
                                title="Edit wallet"
                                aria-label="Edit wallet"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="5" cy="12" r="1"></circle>
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                </svg>
                            </button>

                        </div>

                        <div class="wallet-card-balance">
                            <span>Saldo</span>

                            <strong>
                                Rp {{ number_format($wallet->saldo, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="wallet-card-stats">

                            <div>
                                <span>Pemasukan</span>

                                <strong class="income">
                                    + Rp {{ number_format($wallet->pemasukan, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <span>Pengeluaran</span>

                                <strong class="expense">
                                    - Rp {{ number_format($wallet->pengeluaran, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                        <div class="wallet-card-owners">

                            <div class="wallet-card-owners-header">
                                <span>Pemilik Dana</span>
                                <span>{{ $wallet->owners->count() }} orang</span>
                            </div>

                            @if($wallet->owners->count())

                                <div class="wallet-card-owner-list">

                                    @foreach($wallet->owners as $owner)

                                        <div class="wallet-card-owner">

                                            <div class="wallet-card-owner-person">

                                                <div class="wallet-card-owner-avatar">
                                                    {{ strtoupper(substr($owner->user->nama ?? '?', 0, 1)) }}
                                                </div>

                                                <span>
                                                    {{ $owner->user->nama ?? 'Pengguna' }}
                                                </span>

                                            </div>

                                            <strong>
                                                Rp {{ number_format($owner->saldo, 0, ',', '.') }}
                                            </strong>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="wallet-card-owner-empty">
                                    Belum ada pembagian kepemilikan dana.
                                </div>

                            @endif

                        </div>

                        <div class="wallet-card-footer">

                            <span class="wallet-card-id">
                                Wallet #{{ str_pad($wallet->id, 3, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="wallet-card-actions">

                                <button
                                    type="button"
                                    class="wallet-action-button edit"
                                    data-wallet-edit="{{ $wallet->id }}"
                                >
                                    Edit
                                </button>

                                <form
                                    action="{{ route('wallet.status', $wallet->id) }}"
                                    method="POST"
                                    class="js-wallet-status-form"
                                    data-action="{{ $wallet->status ? 'deactivate' : 'activate' }}"
                                >

                                <form
                                    action="{{ route('wallet.status', $wallet->id) }}"
                                    method="POST"
                                    class="js-wallet-status-form"
                                    data-action="{{ $wallet->status ? 'deactivate' : 'activate' }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="wallet-action-button {{ $wallet->status ? 'danger' : 'activate' }}"
                                    >
                                        {{ $wallet->status ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </section>

</div>


{{-- MODAL WALLET --}}
<div
    class="wallet-modal"
    id="walletModal"
    aria-hidden="true"
>

    <div
        class="wallet-modal-backdrop"
        data-wallet-close
    ></div>

    <div class="wallet-modal-dialog">

        <div class="wallet-modal-header">

            <div>
                <div class="wallet-modal-eyebrow">
                    Wallet
                </div>

                <h2 id="walletModalTitle">
                    Tambah Wallet
                </h2>
            </div>

            <button
                type="button"
                class="wallet-modal-close"
                data-wallet-close
                aria-label="Tutup"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M6 6l12 12"></path>
                    <path d="M18 6L6 18"></path>
                </svg>
            </button>

        </div>


        <form
            id="walletForm"
            action="{{ route('wallet.store') }}"
            method="POST"
        >

            @csrf

            <input
                type="hidden"
                name="_method"
                id="walletFormMethod"
                value="POST"
            >


            <div class="wallet-form-body">

                {{-- NAMA --}}
                <div class="wallet-form-group">

                    <label for="walletNama">
                        Nama Wallet
                    </label>

                    <input
                        type="text"
                        id="walletNama"
                        name="nama"
                        maxlength="255"
                        placeholder="Contoh: Bank BCA"
                        required
                    >

                </div>


                {{-- DESKRIPSI --}}
                <div class="wallet-form-group">

                    <label for="walletDeskripsi">
                        Deskripsi
                    </label>

                    <textarea
                        id="walletDeskripsi"
                        name="deskripsi"
                        rows="3"
                        placeholder="Contoh: Rekening utama keluarga"
                    ></textarea>

                </div>


                {{-- SALDO AWAL --}}
                <div class="wallet-form-group">

                    <label for="walletSaldoAwal">
                        Saldo Awal
                    </label>

                    <div class="wallet-money-input">

                        <span>Rp</span>

                        <input
                            type="number"
                            id="walletSaldoAwal"
                            name="saldo_awal"
                            min="0"
                            step="1"
                            value="0"
                            placeholder="0"
                            required
                        >

                    </div>

                    <small>
                        Saldo awal menjadi dasar perhitungan saldo wallet.
                    </small>

                </div>


                {{-- PEMILIK DANA --}}
                <div class="wallet-form-group wallet-owner-form">

                    <div class="wallet-owner-form-heading">

                        <div>
                            <label>
                                Pemilik Dana
                            </label>

                            <small>
                                Tentukan siapa yang memiliki saldo di wallet ini.
                            </small>
                        </div>

                        <span id="walletOwnerTotal">
                            Rp 0
                        </span>

                    </div>


                    <div class="wallet-owner-form-list">

                        @foreach($familyUsers as $familyUser)

                            <div class="wallet-owner-form-row">

                                <div class="wallet-owner-form-person">

                                    <div class="wallet-owner-avatar">
                                        {{ strtoupper(substr($familyUser->nama, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $familyUser->nama }}
                                        </strong>

                                        <small>
                                            {{ $familyUser->username }}
                                        </small>
                                    </div>

                                </div>


                                <div class="wallet-owner-money">

                                    <span>
                                        Rp
                                    </span>

                                    <input
                                        type="number"
                                        name="owners[{{ $familyUser->id }}]"
                                        class="wallet-owner-input"
                                        data-owner-id="{{ $familyUser->id }}"
                                        min="0"
                                        step="1"
                                        value="0"
                                        inputmode="numeric"
                                    >

                                </div>

                            </div>

                        @endforeach

                    </div>


                    <div
                        class="wallet-owner-validation"
                        id="walletOwnerValidation"
                    >
                        Total pemilik harus sama dengan saldo awal.
                    </div>

                </div>

            </div>


            {{-- FOOTER FORM --}}
            <div class="wallet-modal-footer">

                <button
                    type="button"
                    class="wallet-modal-cancel"
                    data-wallet-close
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="wallet-modal-submit"
                    id="walletSubmitButton"
                >
                    <span id="walletSubmitText">
                        Simpan Wallet
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>

@endsection


@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('walletModal');
    const form = document.getElementById('walletForm');

    const formMethod = document.getElementById('walletFormMethod');

    const modalTitle = document.getElementById('walletModalTitle');

    const submitButton = document.getElementById('walletSubmitButton');
    const submitText = document.getElementById('walletSubmitText');

    const namaInput = document.getElementById('walletNama');
    const deskripsiInput = document.getElementById('walletDeskripsi');
    const saldoAwalInput = document.getElementById('walletSaldoAwal');

    const ownerTotalElement = document.getElementById('walletOwnerTotal');
    const ownerValidation = document.getElementById('walletOwnerValidation');

    const wallets = @json($walletData);


    if (!modal || !form)
    {
        return;
    }


    function formatRupiah(value)
    {
        value = Number(value || 0);

        return 'Rp ' + value.toLocaleString('id-ID');
    }


    function calculateOwnerTotal()
    {
        let total = 0;

        document.querySelectorAll('.wallet-owner-input').forEach(function (input) {
            total += Number(input.value || 0);
        });

        const saldoAwal = Number(saldoAwalInput.value || 0);

        ownerTotalElement.textContent = formatRupiah(total);


        if (total === saldoAwal)
        {
            ownerValidation.textContent = 'Pembagian dana sudah sesuai.';
            ownerValidation.classList.add('is-valid');
            ownerValidation.classList.remove('is-invalid');

            submitButton.disabled = false;
        }
        else
        {
            ownerValidation.textContent =
                'Total pemilik harus sama dengan saldo awal.';

            ownerValidation.classList.add('is-invalid');
            ownerValidation.classList.remove('is-valid');

            submitButton.disabled = true;
        }
    }


    function resetOwnerInputs()
    {
        document.querySelectorAll('.wallet-owner-input').forEach(function (input) {
            input.value = 0;
        });

        calculateOwnerTotal();
    }


    function openModal(mode, walletId)
    {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('wallet-modal-open');


        if (mode === 'edit')
        {
            const wallet = wallets.find(function (item) {
                return Number(item.id) === Number(walletId);
            });


            if (!wallet)
            {
                closeModal();
                return;
            }


            modalTitle.textContent = 'Edit Wallet';

            submitText.textContent = 'Simpan Perubahan';

            form.action = '{{ url('/wallet') }}/' + wallet.id;

            formMethod.value = 'PUT';

            namaInput.value = wallet.nama || '';

            deskripsiInput.value = wallet.deskripsi || '';

            saldoAwalInput.value = wallet.saldo_awal || 0;


            resetOwnerInputs();


            if (wallet.owners)
            {
                Object.keys(wallet.owners).forEach(function (userId) {

                    const input = document.querySelector(
                        '.wallet-owner-input[data-owner-id="' + userId + '"]'
                    );

                    if (input)
                    {
                        input.value = wallet.owners[userId] || 0;
                    }

                });
            }


            calculateOwnerTotal();
        }
        else
        {
            modalTitle.textContent = 'Tambah Wallet';

            submitText.textContent = 'Simpan Wallet';

            form.action = '{{ route('wallet.store') }}';

            formMethod.value = 'POST';

            namaInput.value = '';

            deskripsiInput.value = '';

            saldoAwalInput.value = 0;

            resetOwnerInputs();
        }


        setTimeout(function () {
            namaInput.focus();
        }, 100);
    }


    function closeModal()
    {
        modal.classList.remove('is-open');

        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('wallet-modal-open');
    }


    document.querySelectorAll('[data-wallet-modal="add"]').forEach(function (button) {

        button.addEventListener('click', function () {
            openModal('add', null);
        });

    });


    document.querySelectorAll('[data-wallet-edit]').forEach(function (button) {

        button.addEventListener('click', function () {
            openModal('edit', button.dataset.walletEdit);
        });

    });


    document.querySelectorAll('[data-wallet-close]').forEach(function (button) {

        button.addEventListener('click', function () {
            closeModal();
        });

    });


    saldoAwalInput.addEventListener('input', function () {
        calculateOwnerTotal();
    });


    document.querySelectorAll('.wallet-owner-input').forEach(function (input) {

        input.addEventListener('input', function () {
            calculateOwnerTotal();
        });

    });


    form.addEventListener('submit', function (event) {

        const saldoAwal = Number(saldoAwalInput.value || 0);

        let ownerTotal = 0;

        document.querySelectorAll('.wallet-owner-input').forEach(function (input) {
            ownerTotal += Number(input.value || 0);
        });


        if (ownerTotal !== saldoAwal)
        {
            event.preventDefault();

            calculateOwnerTotal();

            return;
        }


        submitButton.disabled = true;

        submitText.textContent = 'Menyimpan...';
    });


    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            modal.classList.contains('is-open')
        )
        {
            closeModal();
        }

    });


    calculateOwnerTotal();

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.js-wallet-status-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            var deactivate = form.dataset.action === 'deactivate';

            Swal.fire({
                icon: 'warning',
                title: deactivate ? 'Nonaktifkan wallet?' : 'Aktifkan kembali wallet?',
                html: deactivate
                    ? 'Wallet ini tidak bisa dipakai untuk transaksi baru.<br><br><small>Saldo dan riwayat transaksi tetap tersimpan.</small>'
                    : 'Wallet ini bisa dipakai lagi untuk transaksi.',
                showCancelButton: true,
                confirmButtonText: deactivate ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                allowOutsideClick: false,
                background: '#0c1626',
                color: '#e8f0f8',
                confirmButtonColor: deactivate ? '#d95363' : '#2284bf',
                cancelButtonColor: '#25364d',
                buttonsStyling: true,
                customClass: {
                    popup: 'wallet-swal-popup',
                    title: 'wallet-swal-title',
                    htmlContainer: 'wallet-swal-text',
                    confirmButton: 'wallet-swal-confirm',
                    cancelButton: 'wallet-swal-cancel'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });

});
</script>

<style>
.wallet-swal-popup
{
    width: min(420px, calc(100% - 30px)) !important;
    border: 1px solid rgba(120,190,230,.16);
    border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}

.wallet-swal-title
{
    margin-top: 5px !important;
    color: #e8f0f8 !important;
    font-size: 1.1rem !important;
    font-weight: 800 !important;
}

.wallet-swal-text
{
    color: rgba(232,240,248,.58) !important;
    font-size: .82rem !important;
    line-height: 1.55 !important;
}

.wallet-swal-text small
{
    color: rgba(232,240,248,.45);
    font-size: .74rem;
}

.wallet-swal-confirm,
.wallet-swal-cancel
{
    min-width: 90px !important;
    border-radius: 10px !important;
    padding: 9px 15px !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
}
</style>

@endsection