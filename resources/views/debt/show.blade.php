@extends('layouts.dashboard')

@section('title', 'Detail Hutang / Piutang')

@section('styles')

<style>
.debt-detail-page
{
    max-width: 1100px;
    margin: 0 auto;
    padding-bottom: 110px;
}

.debt-detail-header
{
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.debt-detail-eyebrow
{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #63c5ff;
}

.debt-detail-eyebrow::before
{
    content: '';
    width: 18px;
    height: 1px;
    background: #63c5ff;
    box-shadow: 0 0 8px rgba(99, 197, 255, 0.7);
}

.debt-detail-header h1
{
    margin: 0;
    color: #e8f0f8;
    font-size: clamp(25px, 5vw, 38px);
    font-weight: 700;
    letter-spacing: -0.03em;
}

.debt-detail-header p
{
    margin: 8px 0 0;
    color: #8090a5;
    font-size: 14px;
    line-height: 1.6;
}

.debt-back-button
{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 16px;
    border: 1px solid rgba(113, 139, 168, 0.24);
    border-radius: 12px;
    background: rgba(10, 18, 31, 0.72);
    color: #aab8c9;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s ease;
}

.debt-back-button:hover
{
    color: #ffffff;
    border-color: rgba(99, 197, 255, 0.45);
    background: rgba(18, 31, 50, 0.9);
    text-decoration: none;
}

.debt-alert
{
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 18px;
    border-radius: 14px;
    font-size: 13px;
    line-height: 1.55;
}

.debt-alert-success
{
    border: 1px solid rgba(52, 211, 153, 0.25);
    background: rgba(16, 185, 129, 0.08);
    color: #9ff0cc;
}

.debt-alert-error
{
    border: 1px solid rgba(248, 113, 113, 0.25);
    background: rgba(239, 68, 68, 0.08);
    color: #ffb0b0;
}

.debt-alert-icon
{
    flex: 0 0 auto;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-weight: 800;
}

.debt-alert-success .debt-alert-icon
{
    background: rgba(52, 211, 153, 0.12);
}

.debt-alert-error .debt-alert-icon
{
    background: rgba(248, 113, 113, 0.12);
}

.debt-summary-card
{
    position: relative;
    overflow: hidden;
    padding: 24px;
    margin-bottom: 18px;
    border: 1px solid rgba(91, 123, 155, 0.2);
    border-radius: 20px;
    background:
        radial-gradient(circle at 100% 0%, rgba(44, 130, 201, 0.12), transparent 36%),
        linear-gradient(145deg, rgba(16, 28, 45, 0.96), rgba(8, 15, 27, 0.98));
    box-shadow:
        0 20px 50px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.025);
}

.debt-summary-top
{
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 18px;
}

.debt-summary-party
{
    min-width: 0;
}

.debt-summary-label
{
    margin-bottom: 7px;
    color: #708198;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.debt-summary-party h2
{
    margin: 0;
    color: #f0f5fa;
    font-size: 21px;
    font-weight: 700;
}

.debt-summary-description
{
    margin: 7px 0 0;
    color: #8998aa;
    font-size: 13px;
    line-height: 1.5;
}

.debt-status
{
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.debt-status::before
{
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.debt-status-lunas
{
    border: 1px solid rgba(52, 211, 153, 0.22);
    background: rgba(52, 211, 153, 0.08);
    color: #75e5b8;
}

.debt-status-lunas::before
{
    background: #34d399;
    box-shadow: 0 0 8px rgba(52, 211, 153, 0.8);
}

.debt-status-belum
{
    border: 1px solid rgba(251, 191, 36, 0.22);
    background: rgba(251, 191, 36, 0.08);
    color: #f6cd71;
}

.debt-status-belum::before
{
    background: #fbbf24;
    box-shadow: 0 0 8px rgba(251, 191, 36, 0.7);
}

.debt-summary-amount
{
    margin-top: 28px;
}

.debt-summary-amount-label
{
    color: #718197;
    font-size: 11px;
    margin-bottom: 5px;
}

.debt-summary-amount-value
{
    color: #ffffff;
    font-size: clamp(28px, 7vw, 42px);
    font-weight: 700;
    letter-spacing: -0.035em;
}

.debt-summary-progress
{
    height: 6px;
    margin-top: 18px;
    overflow: hidden;
    border-radius: 99px;
    background: rgba(120, 145, 170, 0.12);
}

.debt-summary-progress-bar
{
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #3aa7e8, #6bd3ff);
    box-shadow: 0 0 12px rgba(70, 188, 247, 0.4);
}

.debt-summary-meta
{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 20px;
}

.debt-summary-meta-item
{
    min-width: 0;
}

.debt-summary-meta-label
{
    margin-bottom: 4px;
    color: #6f7e92;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.debt-summary-meta-value
{
    color: #dce6ef;
    font-size: 14px;
    font-weight: 600;
}

.debt-summary-meta-value.debt-positive
{
    color: #7be0b5;
}

.debt-summary-meta-value.debt-warning
{
    color: #f6cf76;
}

.debt-info-grid
{
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 18px;
}

.debt-info-card
{
    padding: 18px;
    border: 1px solid rgba(91, 123, 155, 0.18);
    border-radius: 16px;
    background: rgba(12, 21, 35, 0.78);
}

.debt-info-label
{
    margin-bottom: 7px;
    color: #6e7e94;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.debt-info-value
{
    color: #dce6ef;
    font-size: 14px;
    line-height: 1.5;
}

.debt-section-card
{
    padding: 22px;
    margin-bottom: 18px;
    border: 1px solid rgba(91, 123, 155, 0.18);
    border-radius: 18px;
    background: rgba(11, 19, 32, 0.84);
}

.debt-section-header
{
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 18px;
}

.debt-section-title
{
    margin: 0;
    color: #e8f0f8;
    font-size: 17px;
    font-weight: 700;
}

.debt-section-description
{
    margin: 5px 0 0;
    color: #738298;
    font-size: 12px;
    line-height: 1.5;
}

.debt-payment-form
{
    display: grid;
    gap: 16px;
}

.debt-form-grid
{
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.debt-form-group
{
    min-width: 0;
}

.debt-form-group.full
{
    grid-column: 1 / -1;
}

.debt-form-label
{
    display: block;
    margin-bottom: 7px;
    color: #9aa9ba;
    font-size: 11px;
    font-weight: 600;
}

.debt-form-control
{
    width: 100%;
    min-height: 46px;
    padding: 10px 13px;
    border: 1px solid rgba(105, 132, 160, 0.22);
    border-radius: 11px;
    outline: none;
    background: rgba(7, 14, 25, 0.85);
    color: #e7eef6;
    font-size: 13px;
    transition: 0.2s ease;
}

.debt-form-control:focus
{
    border-color: rgba(74, 181, 239, 0.65);
    box-shadow: 0 0 0 3px rgba(74, 181, 239, 0.08);
}

.debt-form-control option
{
    background: #0d1726;
    color: #e7eef6;
}

.debt-form-control::placeholder
{
    color: #55657a;
}

.debt-form-hint
{
    margin-top: 6px;
    color: #617188;
    font-size: 10px;
    line-height: 1.5;
}

.debt-form-error
{
    margin-top: 5px;
    color: #ff9f9f;
    font-size: 11px;
}

.debt-payment-note
{
    padding: 12px 14px;
    border: 1px solid rgba(77, 157, 209, 0.16);
    border-radius: 12px;
    background: rgba(52, 152, 219, 0.045);
    color: #8fa8bd;
    font-size: 11px;
    line-height: 1.6;
}

.debt-payment-note strong
{
    color: #b9d8ec;
}

.debt-submit
{
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    min-height: 50px;
    padding: 0 17px;
    border: 1px solid rgba(84, 190, 245, 0.4);
    border-radius: 13px;
    background: linear-gradient(135deg, rgba(34, 132, 191, 0.95), rgba(36, 91, 145, 0.95));
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(20, 109, 163, 0.18);
    transition: 0.2s ease;
}

.debt-submit:hover
{
    border-color: rgba(120, 214, 255, 0.7);
    transform: translateY(-1px);
    box-shadow: 0 14px 32px rgba(20, 109, 163, 0.26);
}

.debt-submit:disabled
{
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.debt-submit-arrow
{
    font-size: 19px;
    line-height: 1;
}

.debt-payment-list
{
    display: grid;
    gap: 10px;
}

.debt-payment-item
{
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 13px;
    padding: 14px;
    border: 1px solid rgba(91, 123, 155, 0.13);
    border-radius: 13px;
    background: rgba(7, 14, 25, 0.56);
}

.debt-payment-icon
{
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(74, 181, 239, 0.16);
    border-radius: 10px;
    background: rgba(74, 181, 239, 0.06);
    color: #6ec9f5;
    font-size: 15px;
}

.debt-payment-main
{
    min-width: 0;
}

.debt-payment-date
{
    margin-bottom: 3px;
    color: #a7b5c5;
    font-size: 11px;
}

.debt-payment-notes
{
    overflow: hidden;
    color: #68798e;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.debt-payment-amount
{
    color: #73dfb1;
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

.debt-empty
{
    padding: 26px 15px;
    text-align: center;
    color: #65758b;
    font-size: 12px;
}

.debt-empty-icon
{
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    border: 1px solid rgba(91, 123, 155, 0.18);
    border-radius: 13px;
    background: rgba(91, 123, 155, 0.05);
    color: #708197;
    font-size: 19px;
}

@media (max-width: 700px)
{
    .debt-detail-page
    {
        padding-bottom: 100px;
    }

    .debt-detail-header
    {
        flex-direction: column;
        margin-bottom: 18px;
    }

    .debt-back-button
    {
        width: 100%;
    }

    .debt-summary-card
    {
        padding: 18px;
        border-radius: 17px;
    }

    .debt-summary-top
    {
        flex-direction: column;
    }

    .debt-status
    {
        align-self: flex-start;
    }

    .debt-summary-meta
    {
        grid-template-columns: 1fr;
        gap: 11px;
    }

    .debt-info-grid
    {
        grid-template-columns: 1fr;
    }

    .debt-section-card
    {
        padding: 17px;
        border-radius: 16px;
    }

    .debt-form-grid
    {
        grid-template-columns: 1fr;
    }

    .debt-form-group.full
    {
        grid-column: auto;
    }

    .debt-payment-item
    {
        grid-template-columns: auto 1fr;
    }

    .debt-payment-amount
    {
        grid-column: 2;
    }
}
</style>

@endsection


@section('content')

@php
    $paidAmount = $debt->payments->sum('amount');
    $totalAmount = (int) $debt->amount;
    $remaining = max(0, $totalAmount - (int) $paidAmount);

    $progress = $totalAmount > 0
        ? min(100, (($paidAmount / $totalAmount) * 100))
        : 0;

    $isInternal = !empty($debt->debitur) && !empty($debt->kreditur);

    $debiturUser = $debt->debitur
        ? $users->firstWhere('id', $debt->debitur)
        : null;

    $krediturUser = $debt->kreditur
        ? $users->firstWhere('id', $debt->kreditur)
        : null;

    $partyUser = $debt->pihak_user_id
        ? $users->firstWhere('id', $debt->pihak_user_id)
        : null;

    if ($isInternal)
    {
        $partyTitle = ($debiturUser ? $debiturUser->nama : 'Debitur')
            . ' → '
            . ($krediturUser ? $krediturUser->nama : 'Kreditur');
    }
    else
    {
        $partyTitle = $debt->pihak_nama
            ?: ($partyUser ? $partyUser->nama : 'Pihak luar');
    }

    $paymentType = $isInternal
        ? 'internal'
        : $debt->arah;

    $today = date('Y-m-d');
@endphp


<div class="debt-detail-page">

    {{-- HEADER --}}
    <div class="debt-detail-header">

        <div>

            <div class="debt-detail-eyebrow">
                Hutang / Piutang
            </div>

            <h1>
                Detail
            </h1>

            <p>
                Lihat posisi kewajiban dan catat pembayaran secara bertahap.
            </p>

        </div>


        <a
            href="{{ route('debt.index') }}"
            class="debt-back-button"
        >
            ←
            <span>Kembali</span>
        </a>

    </div>


    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="debt-alert debt-alert-success">

            <div class="debt-alert-icon">
                ✓
            </div>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif


    {{-- ERROR --}}
    @if(session('error'))

        <div class="debt-alert debt-alert-error">

            <div class="debt-alert-icon">
                !
            </div>

            <div>
                {{ session('error') }}
            </div>

        </div>

    @endif


    {{-- VALIDATION --}}
    @if($errors->any())

        <div class="debt-alert debt-alert-error">

            <div class="debt-alert-icon">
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


    {{-- SUMMARY --}}
    <section class="debt-summary-card">

        <div class="debt-summary-top">

            <div class="debt-summary-party">

                <div class="debt-summary-label">
                    {{ $isInternal ? 'Antar anggota keluarga' : 'Pihak terkait' }}
                </div>

                <h2>
                    {{ $partyTitle }}
                </h2>

                @if($debt->deskripsi)

                    <p class="debt-summary-description">
                        {{ $debt->deskripsi }}
                    </p>

                @endif

            </div>


            @if($remaining <= 0)

                <div class="debt-status debt-status-lunas">
                    Lunas
                </div>

            @else

                <div class="debt-status debt-status-belum">
                    Belum Lunas
                </div>

            @endif

        </div>


        <div class="debt-summary-amount">

            <div class="debt-summary-amount-label">
                Sisa
            </div>

            <div class="debt-summary-amount-value">
                Rp {{ number_format($remaining, 0, ',', '.') }}
            </div>

        </div>


        <div class="debt-summary-progress">

            <div
                class="debt-summary-progress-bar"
                style="width: {{ $progress }}%;"
            ></div>

        </div>


        <div class="debt-summary-meta">

            <div class="debt-summary-meta-item">

                <div class="debt-summary-meta-label">
                    Nilai awal
                </div>

                <div class="debt-summary-meta-value">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </div>

            </div>


            <div class="debt-summary-meta-item">

                <div class="debt-summary-meta-label">
                    Sudah dibayar
                </div>

                <div class="debt-summary-meta-value debt-positive">
                    Rp {{ number_format($paidAmount, 0, ',', '.') }}
                </div>

            </div>


            <div class="debt-summary-meta-item">

                <div class="debt-summary-meta-label">
                    Progres
                </div>

                <div class="debt-summary-meta-value">
                    {{ number_format($progress, 0) }}%
                </div>

            </div>

        </div>

    </section>


    {{-- INFO --}}
    <div class="debt-info-grid">

        <div class="debt-info-card">

            <div class="debt-info-label">
                Jenis
            </div>

            <div class="debt-info-value">

                @if($debt->arah === 'hutang')
                    Hutang
                @else
                    Piutang
                @endif

            </div>

        </div>


        <div class="debt-info-card">

            <div class="debt-info-label">
                Tanggal
            </div>

            <div class="debt-info-value">
                {{ \Carbon\Carbon::parse($debt->date)->translatedFormat('d F Y') }}
            </div>

        </div>


        <div class="debt-info-card">

            <div class="debt-info-label">
                Debitur
            </div>

            <div class="debt-info-value">

                @if($debiturUser)

                    {{ $debiturUser->nama }}

                @elseif($debt->debitur)

                    User #{{ $debt->debitur }}

                @else

                    Pihak luar

                @endif

            </div>

        </div>


        <div class="debt-info-card">

            <div class="debt-info-label">
                Kreditur
            </div>

            <div class="debt-info-value">

                @if($krediturUser)

                    {{ $krediturUser->nama }}

                @elseif($debt->kreditur)

                    User #{{ $debt->kreditur }}

                @else

                    Pihak luar

                @endif

            </div>

        </div>

    </div>


    {{-- PAYMENT --}}
    @if($remaining > 0)

        <section class="debt-section-card">

            <div class="debt-section-header">

                <div>

                    <h2 class="debt-section-title">
                        Catat Pembayaran
                    </h2>

                    <p class="debt-section-description">
                        Pembayaran akan otomatis dibuat sebagai transaksi dan dicatat dalam riwayat hutang/piutang.
                    </p>

                </div>

            </div>


            <form
                method="POST"
                action="{{ route('debt.pay', $debt->id) }}"
                class="debt-payment-form"
                id="debtPaymentForm"
            >

                @csrf


                <div class="debt-form-grid">

                    {{-- AMOUNT --}}
                    <div class="debt-form-group">

                        <label
                            for="paymentAmount"
                            class="debt-form-label"
                        >
                            Jumlah Pembayaran
                        </label>

                        <input
                            type="number"
                            name="amount"
                            id="paymentAmount"
                            class="debt-form-control"
                            value="{{ old('amount', $remaining) }}"
                            min="1"
                            max="{{ $remaining }}"
                            required
                        >

                        <div class="debt-form-hint">
                            Maksimal Rp {{ number_format($remaining, 0, ',', '.') }}
                        </div>

                        @error('amount')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- DATE --}}
                    <div class="debt-form-group">

                        <label
                            for="paymentDate"
                            class="debt-form-label"
                        >
                            Tanggal Pembayaran
                        </label>

                        <input
                            type="date"
                            name="date"
                            id="paymentDate"
                            class="debt-form-control"
                            value="{{ old('date', $today) }}"
                            required
                        >

                        @error('date')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- SOURCE WALLET --}}
                    <div class="debt-form-group">

                        <label
                            for="walletId"
                            class="debt-form-label"
                        >
                            Wallet Sumber
                        </label>

                        <select
                            name="wallet_id"
                            id="walletId"
                            class="debt-form-control"
                            required
                        >

                            <option value="">
                                Pilih wallet
                            </option>

                            @foreach($wallets as $wallet)

                                <option
                                    value="{{ $wallet->id }}"
                                    {{ old('wallet_id') == $wallet->id ? 'selected' : '' }}
                                >
                                    {{ $wallet->nama }}
                                    — Rp {{ number_format($wallet->saldo, 0, ',', '.') }}
                                </option>

                            @endforeach

                        </select>

                        @error('wallet_id')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- DESTINATION WALLET --}}
                    <div
                        class="debt-form-group"
                        id="destinationWalletGroup"
                    >

                        <label
                            for="destinationWalletId"
                            class="debt-form-label"
                        >
                            Wallet Tujuan
                        </label>

                        <select
                            name="destination_wallet_id"
                            id="destinationWalletId"
                            class="debt-form-control"
                        >

                            <option value="">
                                Pilih wallet tujuan
                            </option>

                            @foreach($wallets as $wallet)

                                <option
                                    value="{{ $wallet->id }}"
                                    {{ old('destination_wallet_id') == $wallet->id ? 'selected' : '' }}
                                >
                                    {{ $wallet->nama }}
                                </option>

                            @endforeach

                        </select>

                        <div class="debt-form-hint">
                            Digunakan untuk pembayaran hutang/piutang antar anggota keluarga.
                        </div>

                        @error('destination_wallet_id')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- CATEGORY --}}
                    <div class="debt-form-group full">

                        <label
                            for="categoryId"
                            class="debt-form-label"
                        >
                            Kategori Transaksi
                        </label>

                        <select
                            name="category_id"
                            id="categoryId"
                            class="debt-form-control"
                            required
                        >

                            <option value="">
                                Pilih kategori
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    data-category-type="{{ $category->type }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->nama }}
                                </option>

                            @endforeach

                        </select>

                        <div
                            class="debt-form-hint"
                            id="categoryHint"
                        ></div>

                        @error('category_id')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- NOTES --}}
                    <div class="debt-form-group full">

                        <label
                            for="paymentNotes"
                            class="debt-form-label"
                        >
                            Catatan
                        </label>

                        <textarea
                            name="notes"
                            id="paymentNotes"
                            class="debt-form-control"
                            rows="3"
                            maxlength="1000"
                            placeholder="Contoh: Cicilan pertama..."
                        >{{ old('notes') }}</textarea>

                        @error('notes')

                            <div class="debt-form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>


                <div class="debt-payment-note">

                    @if($isInternal)

                        <strong>Pembayaran internal:</strong>
                        dana akan berpindah dari pemilik/debitur
                        <strong>{{ $debiturUser ? $debiturUser->nama : 'debitur' }}</strong>
                        kepada
                        <strong>{{ $krediturUser ? $krediturUser->nama : 'kreditur' }}</strong>.
                        Jika wallet sumber dan tujuan sama, sistem hanya mengubah kepemilikan dana.

                    @elseif($debt->arah === 'hutang')

                        <strong>Pembayaran hutang:</strong>
                        pembayaran dicatat sebagai pengeluaran dari wallet dan mengurangi saldo pemilik dana.

                    @else

                        <strong>Penerimaan piutang:</strong>
                        pembayaran dicatat sebagai pemasukan ke wallet dan menambah saldo pemilik dana.

                    @endif

                </div>


                <button
                    type="submit"
                    class="debt-submit"
                    id="debtSubmit"
                >

                    <span>
                        Catat Pembayaran
                    </span>

                    <span class="debt-submit-arrow">
                        →
                    </span>

                </button>

            </form>

        </section>

    @else

        <section class="debt-section-card">

            <div class="debt-payment-note">

                <strong>Hutang/piutang sudah lunas.</strong>
                Tidak ada pembayaran tambahan yang dapat dicatat.

            </div>

        </section>

    @endif


    {{-- PAYMENT HISTORY --}}
    <section class="debt-section-card">

        <div class="debt-section-header">

            <div>

                <h2 class="debt-section-title">
                    Riwayat Pembayaran
                </h2>

                <p class="debt-section-description">
                    Semua cicilan yang sudah dicatat untuk hutang/piutang ini.
                </p>

            </div>

        </div>


        @if($debt->payments->isEmpty())

            <div class="debt-empty">

                <div class="debt-empty-icon">
                    ↔
                </div>

                Belum ada pembayaran.

            </div>

        @else

            <div class="debt-payment-list">

                @foreach($debt->payments->sortByDesc('date') as $payment)

                    <div class="debt-payment-item">

                        <div class="debt-payment-icon">
                            ✓
                        </div>


                        <div class="debt-payment-main">

                            <div class="debt-payment-date">

                                {{ \Carbon\Carbon::parse($payment->date)->translatedFormat('d F Y') }}

                            </div>


                            @if($payment->notes)

                                <div class="debt-payment-notes">
                                    {{ $payment->notes }}
                                </div>

                            @else

                                <div class="debt-payment-notes">
                                    Pembayaran hutang/piutang
                                </div>

                            @endif

                        </div>


                        <div class="debt-payment-amount">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </section>

</div>

@endsection


@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function ()
{
    const form = document.getElementById('debtPaymentForm');
    const amountInput = document.getElementById('paymentAmount');
    const walletInput = document.getElementById('walletId');
    const destinationWalletInput = document.getElementById('destinationWalletId');
    const destinationWalletGroup = document.getElementById('destinationWalletGroup');
    const categoryInput = document.getElementById('categoryId');
    const categoryHint = document.getElementById('categoryHint');
    const submitButton = document.getElementById('debtSubmit');

    const isInternal = @json($isInternal);
    const remainingAmount = {{ $remaining }};

    if (!form)
    {
        return;
    }


    function updateDestinationWallet()
    {
        if (!isInternal)
        {
            destinationWalletGroup.style.display = 'none';
            destinationWalletInput.required = false;
            destinationWalletInput.value = '';

            updateCategories();

            return;
        }

        destinationWalletGroup.style.display = '';
        destinationWalletInput.required = true;

        updateDestinationOptions();
        updateCategories();
    }


    function updateDestinationOptions()
    {
        const sourceWalletId = walletInput.value;

        Array.from(destinationWalletInput.options).forEach(function (option)
        {
            if (!option.value)
            {
                option.hidden = false;
                return;
            }

            option.hidden = option.value === sourceWalletId;
        });

        if (
            destinationWalletInput.value &&
            destinationWalletInput.value === sourceWalletId
        )
        {
            destinationWalletInput.value = '';
        }
    }


    function updateCategories()
    {
        const destinationWalletId = destinationWalletInput.value;

        let requiredType = null;

        if (isInternal)
        {
            if (!destinationWalletId)
            {
                categoryHint.textContent =
                    'Pilih wallet tujuan terlebih dahulu untuk menentukan jenis transaksi.';

                Array.from(categoryInput.options).forEach(function (option)
                {
                    if (!option.value)
                    {
                        option.hidden = false;
                        return;
                    }

                    option.hidden = true;
                });

                categoryInput.value = '';

                return;
            }

            if (destinationWalletId === walletInput.value)
            {
                requiredType = 'ownership_transfer';

                categoryHint.textContent =
                    'Wallet sama: sistem hanya memindahkan kepemilikan dana.';
            }
            else
            {
                requiredType = 'wallet_transfer';

                categoryHint.textContent =
                    'Wallet berbeda: pembayaran dicatat sebagai perpindahan dana antar wallet.';
            }
        }
        else
        {
            requiredType =
                @json($debt->arah === 'hutang' ? 'expense' : 'income');

            if (requiredType === 'expense')
            {
                categoryHint.textContent =
                    'Pembayaran hutang akan dicatat sebagai pengeluaran.';
            }
            else
            {
                categoryHint.textContent =
                    'Penerimaan piutang akan dicatat sebagai pemasukan.';
            }
        }


        Array.from(categoryInput.options).forEach(function (option)
        {
            if (!option.value)
            {
                option.hidden = false;
                return;
            }

            const categoryType = option.dataset.categoryType;

            option.hidden = categoryType !== requiredType;
        });


        if (
            categoryInput.value &&
            categoryInput.options[categoryInput.selectedIndex].hidden
        )
        {
            categoryInput.value = '';
        }
    }


    walletInput.addEventListener('change', function ()
    {
        updateDestinationOptions();
        updateCategories();
    });


    destinationWalletInput.addEventListener('change', function ()
    {
        updateCategories();
    });


    amountInput.addEventListener('input', function ()
    {
        const amount = parseInt(this.value || 0, 10);

        if (amount > remainingAmount)
        {
            this.value = remainingAmount;
        }

        if (amount < 0)
        {
            this.value = 0;
        }
    });


    form.addEventListener('submit', function ()
    {
        submitButton.disabled = true;

        submitButton.querySelector('span:first-child').textContent =
            'Menyimpan...';
    });


    document.addEventListener('focusin', function (event)
    {
        const element = event.target;

        if (
            element.matches('input[type="text"]') ||
            element.matches('input[type="number"]') ||
            element.matches('input[type="email"]') ||
            element.matches('input[type="search"]') ||
            element.matches('input[type="tel"]') ||
            element.matches('textarea')
        )
        {
            setTimeout(function ()
            {
                element.select();
            }, 0);
        }
    });


    updateDestinationWallet();
});
</script>

@endsection