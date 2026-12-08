@extends('layouts.dashboard')

@section('title', 'Mutasi Wallet')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endsection

@section('content')

<div class="report-page">

    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                WALLET MUTATION
            </div>

            <h1>
                Mutasi Wallet
            </h1>

            <p>
                Lihat seluruh pergerakan dana pada wallet tertentu.
            </p>
        </div>

    </div>


    <form
        method="GET"
        action="{{ route('report.wallet') }}"
        class="report-filter"
    >

        <div class="report-filter-field report-filter-wide">

            <label for="walletId">
                Wallet
            </label>

            <select
                name="wallet_id"
                id="walletId"
                required
            >

                <option value="">
                    Pilih wallet
                </option>

                @foreach($wallets as $wallet)

                    <option
                        value="{{ $wallet->id }}"
                        {{ (int) request('wallet_id') === (int) $wallet->id ? 'selected' : '' }}
                    >
                        {{ $wallet->nama }}
                    </option>

                @endforeach

            </select>

        </div>


        <div class="report-filter-field">

            <label for="dateFrom">
                Dari
            </label>

            <input
                type="date"
                name="date_from"
                id="dateFrom"
                value="{{ $dateFrom }}"
            >

        </div>


        <div class="report-filter-field">

            <label for="dateTo">
                Sampai
            </label>

            <input
                type="date"
                name="date_to"
                id="dateTo"
                value="{{ $dateTo }}"
            >

        </div>


        <button
            type="submit"
            class="report-filter-button"
        >
            Tampilkan
        </button>

    </form>


    @if($selectedWallet)

        <div class="report-selected-wallet">

            <div>

                <span>
                    SALDO WALLET
                </span>

                <strong>
                    {{ $selectedWallet->nama }}
                </strong>

            </div>

            <div class="report-selected-wallet-balance">
                Rp {{ number_format($selectedWallet->saldo, 0, ',', '.') }}
            </div>

        </div>


        <div class="report-section">

            <div class="report-section-header">

                <div>
                    <div class="report-section-eyebrow">
                        MUTATION HISTORY
                    </div>

                    <h2>
                        Riwayat Mutasi
                    </h2>
                </div>

            </div>


            <div class="wallet-mutation-list">

                @forelse($transactions as $transaction)

                    <div class="wallet-mutation-item">

                        <div class="wallet-mutation-date">

                            {{ $transaction->date->format('d/m/Y') }}

                        </div>


                        <div class="wallet-mutation-content">

                            <strong>

                                @if($transaction->type === 'income')

                                    Pemasukan

                                @elseif($transaction->type === 'expense')

                                    Pengeluaran

                                @elseif($transaction->type === 'wallet_transfer')

                                    Perpindahan Dana

                                @elseif($transaction->type === 'ownership_transfer')

                                    Perpindahan Kepemilikan

                                @else

                                    Transaksi

                                @endif

                            </strong>


                            <span>

                                {{ $transaction->category->nama ?? 'Tanpa kategori' }}

                                @if($transaction->type === 'wallet_transfer')

                                    ·

                                    @if((int) $transaction->wallet_id === (int) $selectedWallet->id)

                                        Ke {{ $transaction->destinationWallet->nama ?? '-' }}

                                    @else

                                        Dari {{ $transaction->wallet->nama ?? '-' }}

                                    @endif

                                @endif

                            </span>


                            @if($transaction->notes)

                                <small>
                                    {{ $transaction->notes }}
                                </small>

                            @endif

                        </div>


                        <div class="wallet-mutation-amount">

                            @if($transaction->report_incoming > 0)

                                <span class="mutation-positive">
                                    + Rp {{ number_format($transaction->report_incoming, 0, ',', '.') }}
                                </span>

                            @elseif($transaction->report_outgoing > 0)

                                <span class="mutation-negative">
                                    - Rp {{ number_format($transaction->report_outgoing, 0, ',', '.') }}
                                </span>

                            @else

                                <span class="mutation-neutral">
                                    Rp {{ number_format($transaction->report_neutral, 0, ',', '.') }}
                                </span>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="report-empty">
                        Belum ada mutasi pada periode ini.
                    </div>

                @endforelse

            </div>

        </div>

    @else

        <div class="report-empty-panel">

            <strong>
                Pilih wallet terlebih dahulu
            </strong>

            <span>
                Pilih wallet untuk melihat riwayat mutasinya.
            </span>

        </div>

    @endif

</div>

@endsection