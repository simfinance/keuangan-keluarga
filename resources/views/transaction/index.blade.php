@extends('layouts.dashboard')

@section('title', 'Transaksi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/transaction.css') }}">

<style>
.transaction-list-page
{
    padding-bottom: 110px;
}

.transaction-list-header
{
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.transaction-list-header-left
{
    min-width: 0;
}

.transaction-list-eyebrow
{
    display: inline-block;
    margin-bottom: 7px;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .16em;
    color: #70c8ff;
}

.transaction-list-header h1
{
    margin: 0;
    color: #e8f0f8;
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -.02em;
}

.transaction-list-header p
{
    margin: 6px 0 0;
    color: rgba(232,240,248,.52);
    font-size: .85rem;
}

.transaction-list-add
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 16px;
    border-radius: 12px;
    border: 1px solid rgba(112,200,255,.24);
    background: linear-gradient(
        135deg,
        rgba(112,200,255,.16),
        rgba(80,140,220,.08)
    );
    color: #dceeff;
    text-decoration: none;
    font-size: .82rem;
    font-weight: 700;
    transition: .2s ease;
    white-space: nowrap;
}

.transaction-list-add:hover
{
    color: #fff;
    border-color: rgba(112,200,255,.42);
    background: linear-gradient(
        135deg,
        rgba(112,200,255,.23),
        rgba(80,140,220,.12)
    );
    transform: translateY(-1px);
}

.transaction-list-add-icon
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 7px;
    background: rgba(112,200,255,.12);
    font-size: 1rem;
    line-height: 1;
}

.transaction-list-alert
{
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 18px;
    padding: 13px 15px;
    border-radius: 13px;
    font-size: .82rem;
}

.transaction-list-alert-success
{
    border: 1px solid rgba(105,230,177,.18);
    background: rgba(105,230,177,.07);
    color: #b9f5dc;
}

.transaction-list-alert-error
{
    border: 1px solid rgba(255,130,145,.18);
    background: rgba(255,130,145,.07);
    color: #ffc2c9;
}

.transaction-list-alert-icon
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 22px;
    width: 22px;
    height: 22px;
    border-radius: 7px;
    font-size: .72rem;
    font-weight: 800;
}

.transaction-list-alert-success .transaction-list-alert-icon
{
    background: rgba(105,230,177,.12);
}

.transaction-list-alert-error .transaction-list-alert-icon
{
    background: rgba(255,130,145,.12);
}

.transaction-list-card
{
    overflow: hidden;
    border: 1px solid rgba(120,190,230,.13);
    border-radius: 18px;
    background: rgba(12,22,38,.72);
    box-shadow:
        0 12px 35px rgba(0,0,0,.12),
        inset 0 1px 0 rgba(255,255,255,.025);
}

.transaction-list-row
{
    position: relative;
    padding: 17px 18px;
    border-bottom: 1px solid rgba(120,190,230,.08);
    transition: background .2s ease;
}

.transaction-list-row:last-child
{
    border-bottom: 0;
}

.transaction-list-row:hover
{
    background: rgba(255,255,255,.018);
}

.transaction-list-main
{
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 18px;
}

.transaction-list-info
{
    min-width: 0;
}

.transaction-list-title-row
{
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.transaction-list-icon
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    font-size: .9rem;
    font-weight: 800;
}

.transaction-list-icon.income
{
    color: #69e6b1;
    background: rgba(105,230,177,.09);
}

.transaction-list-icon.expense
{
    color: #ff8291;
    background: rgba(255,130,145,.09);
}

.transaction-list-icon.transfer
{
    color: #70c8ff;
    background: rgba(112,200,255,.09);
}

.transaction-list-icon.ownership
{
    color: #c6a7ff;
    background: rgba(198,167,255,.09);
}

.transaction-list-title
{
    overflow: hidden;
    color: #e8f0f8;
    font-size: .9rem;
    font-weight: 750;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.transaction-list-meta
{
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px 8px;
    margin-top: 7px;
    color: rgba(232,240,248,.48);
    font-size: .75rem;
}

.transaction-list-meta-separator
{
    opacity: .35;
}

.transaction-list-note
{
    max-width: 650px;
    margin-top: 8px;
    color: rgba(232,240,248,.62);
    font-size: .78rem;
    line-height: 1.5;
}

.transaction-list-type
{
    display: inline-flex;
    align-items: center;
    margin-top: 9px;
    padding: 4px 8px;
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 999px;
    background: rgba(255,255,255,.035);
    color: rgba(232,240,248,.55);
    font-size: .65rem;
    font-weight: 600;
}

.transaction-list-value
{
    flex: 0 0 auto;
    min-width: 125px;
    text-align: right;
}

.transaction-list-amount
{
    font-size: .94rem;
    font-weight: 800;
    letter-spacing: -.01em;
    white-space: nowrap;
}

.transaction-list-amount.income
{
    color: #69e6b1;
}

.transaction-list-amount.expense
{
    color: #ff8291;
}

.transaction-list-amount.transfer
{
    color: #70c8ff;
}

.transaction-list-amount.ownership
{
    color: #c6a7ff;
}

.transaction-list-actions
{
    display: flex;
    justify-content: flex-end;
    gap: 7px;
    margin-top: 11px;
}

.transaction-list-action
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 30px;
    padding: 0 10px;
    border: 1px solid rgba(120,190,230,.13);
    border-radius: 9px;
    background: rgba(255,255,255,.025);
    color: rgba(232,240,248,.68);
    font-size: .7rem;
    font-weight: 600;
    text-decoration: none;
    transition: .18s ease;
}

.transaction-list-action:hover
{
    color: #fff;
    border-color: rgba(120,190,230,.3);
    background: rgba(255,255,255,.05);
}

.transaction-list-delete
{
    cursor: pointer;
    color: #ff9aa5;
}

.transaction-list-delete:hover
{
    color: #ffc2c9;
    border-color: rgba(255,130,145,.25);
    background: rgba(255,130,145,.06);
}

.transaction-list-empty
{
    padding: 55px 20px;
    text-align: center;
}

.transaction-list-empty-icon
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: 13px;
    border: 1px solid rgba(120,190,230,.12);
    border-radius: 14px;
    background: rgba(255,255,255,.025);
    color: rgba(232,240,248,.45);
    font-size: 1.1rem;
}

.transaction-list-empty-title
{
    color: rgba(232,240,248,.78);
    font-size: .9rem;
    font-weight: 700;
}

.transaction-list-empty-text
{
    margin-top: 5px;
    color: rgba(232,240,248,.42);
    font-size: .76rem;
}

.transaction-list-pagination
{
    margin-top: 18px;
}

.transaction-pagination
{
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}

.transaction-pagination-info
{
    color: rgba(232,240,248,.48);
    font-size: .75rem;
    text-align: center;
}

.transaction-pagination-info strong
{
    color: rgba(232,240,248,.82);
    font-weight: 700;
}

.transaction-pagination-list
{
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.transaction-pagination-link
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    border: 1px solid rgba(120,190,230,.13);
    border-radius: 11px;
    background: rgba(255,255,255,.025);
    color: rgba(232,240,248,.7);
    font-size: .8rem;
    font-weight: 650;
    line-height: 1;
    text-decoration: none;
    transition: .18s ease;
}

a.transaction-pagination-link:hover
{
    color: #fff;
    border-color: rgba(112,200,255,.35);
    background: rgba(112,200,255,.1);
    transform: translateY(-1px);
}

.transaction-pagination-list .is-active .transaction-pagination-link
{
    color: #dceeff;
    border-color: rgba(112,200,255,.42);
    background: linear-gradient(135deg, rgba(112,200,255,.24), rgba(80,140,220,.12));
    font-weight: 800;
    cursor: default;
}

.transaction-pagination-list .is-disabled .transaction-pagination-link,
.transaction-pagination-list .is-dots .transaction-pagination-link
{
    opacity: .35;
    cursor: default;
}

.transaction-pagination-list .is-dots .transaction-pagination-link
{
    min-width: 28px;
    padding: 0;
    border-color: transparent;
    background: transparent;
}

@media (max-width: 575px)
{
    .transaction-list-page
    {
        padding-bottom: 105px;
    }

    .transaction-list-header
    {
        align-items: stretch;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 17px;
    }

    .transaction-list-header h1
    {
        font-size: 1.35rem;
    }

    .transaction-list-add
    {
        width: 100%;
    }

    .transaction-list-main
    {
        gap: 10px;
    }

    .transaction-list-row
    {
        padding: 15px 14px;
    }

    .transaction-list-title
    {
        max-width: 185px;
    }

    .transaction-list-value
    {
        min-width: auto;
    }

    .transaction-list-amount
    {
        font-size: .82rem;
    }

    .transaction-list-actions
    {
        margin-top: 9px;
    }

    .transaction-list-action
    {
        min-height: 29px;
        padding: 0 9px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
<div class="transaction-page transaction-list-page">

    <div class="transaction-list-header">

        <div class="transaction-list-header-left">
            <span class="transaction-list-eyebrow">TRANSACTION</span>

            <h1>Riwayat Transaksi</h1>

            <p>
                Kelola dan lihat seluruh transaksi keluarga.
            </p>
        </div>

        <a
            href="{{ route('transaction.create') }}"
            class="transaction-list-add"
        >
            <span class="transaction-list-add-icon">+</span>
            <span>Transaksi Baru</span>
        </a>

        <a href="{{ route('transaction.import') }}" class="transaction-list-add">
            <span class="transaction-list-add-icon">⇧</span>
            <span>Impor Excel</span>
        </a>

    </div>

    @if(session('success'))
        <div class="transaction-list-alert transaction-list-alert-success">

            <span class="transaction-list-alert-icon">
                ✓
            </span>

            <span>
                {{ session('success') }}
            </span>

        </div>
    @endif

    @if($errors->any())
        <div class="transaction-list-alert transaction-list-alert-error">

            <span class="transaction-list-alert-icon">
                !
            </span>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

        </div>
    @endif

    <div class="transaction-list-card">

        @forelse($transactions as $transaction)

            @php
                if ($transaction->type === 'income')
                {
                    $typeClass = 'income';
                    $typeLabel = 'Pemasukan';
                    $typeIcon = '↑';
                }
                elseif ($transaction->type === 'expense')
                {
                    $typeClass = 'expense';
                    $typeLabel = 'Pengeluaran';
                    $typeIcon = '↓';
                }
                elseif ($transaction->type === 'wallet_transfer')
                {
                    $typeClass = 'transfer';
                    $typeLabel = 'Perpindahan Dana';
                    $typeIcon = '↗';
                }
                else
                {
                    $typeClass = 'ownership';
                    $typeLabel = 'Perpindahan Kepemilikan';
                    $typeIcon = '⇄';
                }

                $transactionTitle = $transaction->category->nama ?? $typeLabel;
            @endphp

            <div class="transaction-list-row">

                <div class="transaction-list-main">

                    <div class="transaction-list-info">

                        <div class="transaction-list-title-row">

                            <span class="transaction-list-icon {{ $typeClass }}">
                                {{ $typeIcon }}
                            </span>

                            <div class="transaction-list-title">
                                {{ $transactionTitle }}
                            </div>

                        </div>

                        <div class="transaction-list-meta">

                            <span>
                                {{ optional($transaction->date)->format('d M Y') }}
                            </span>

                            <span class="transaction-list-meta-separator">
                                •
                            </span>

                            <span>
                                {{ $transaction->wallet->nama ?? '-' }}
                            </span>

                            @if($transaction->destinationWallet)

                                <span class="transaction-list-meta-separator">
                                    →
                                </span>

                                <span>
                                    {{ $transaction->destinationWallet->nama }}
                                </span>

                            @endif

                        </div>

                        @if($transaction->notes)

                            <div class="transaction-list-note">
                                {{ $transaction->notes }}
                            </div>

                        @endif

                        <span class="transaction-list-type">
                            {{ $typeLabel }}
                        </span>

                    </div>

                    <div class="transaction-list-value">

                        <div class="transaction-list-amount {{ $typeClass }}">
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </div>

                        <div class="transaction-list-actions">

                            <a
                                href="{{ route('transaction.edit', $transaction->id) }}"
                                class="transaction-list-action"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('transaction.destroy', $transaction->id) }}"
                                class="transaction-delete-form"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="transaction-list-action transaction-list-delete"
                                >
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="transaction-list-empty">

                <div class="transaction-list-empty-icon">
                    ↕
                </div>

                <div class="transaction-list-empty-title">
                    Belum ada transaksi
                </div>

                <div class="transaction-list-empty-text">
                    Transaksi yang sudah dicatat akan muncul di sini.
                </div>

            </div>

        @endforelse

    </div>

    {{ $transactions->links('vendor.pagination.transactions') }}

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function ()
{
    document.querySelectorAll('.transaction-delete-form').forEach(function (form)
    {
        form.addEventListener('submit', function (event)
        {
            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Hapus transaksi?',
                html: 'Transaksi ini akan dihapus.<br><br><small>Saldo wallet dan kepemilikan dana akan dihitung ulang.</small>',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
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
                    popup: 'transaction-swal-popup',
                    title: 'transaction-swal-title',
                    htmlContainer: 'transaction-swal-text',
                    confirmButton: 'transaction-swal-confirm',
                    cancelButton: 'transaction-swal-cancel'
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

    @if(session('success'))

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: @json(session('success')),
            showConfirmButton: false,
            timer: 2400,
            timerProgressBar: true,
            background: '#0c1626',
            color: '#e8f0f8'
        });

    @endif
});
</script>

<style>
.transaction-swal-popup
{
    width: min(420px, calc(100% - 30px)) !important;
    border: 1px solid rgba(120,190,230,.16);
    border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}

.transaction-swal-title
{
    margin-top: 5px !important;
    color: #e8f0f8 !important;
    font-size: 1.1rem !important;
    font-weight: 800 !important;
}

.transaction-swal-text
{
    color: rgba(232,240,248,.58) !important;
    font-size: .82rem !important;
    line-height: 1.55 !important;
}

.transaction-swal-text small
{
    color: rgba(232,240,248,.45);
    font-size: .74rem;
}

.transaction-swal-confirm,
.transaction-swal-cancel
{
    min-width: 90px !important;
    border-radius: 10px !important;
    padding: 9px 15px !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
}
</style>
@endsection
