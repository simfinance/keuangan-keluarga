@extends('layouts.dashboard')

@section('title', 'Mutasi Global')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endsection

@section('content')

<div class="report-page">

    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                GLOBAL MUTATION
            </div>

            <h1>
                Mutasi Global
            </h1>

            <p>
                Seluruh aktivitas transaksi keluarga pada periode yang dipilih.
            </p>
        </div>

    </div>


    <form
        method="GET"
        action="{{ route('report.global') }}"
        class="report-filter"
    >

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


    <div class="report-section">

        <div class="report-section-header">

            <div>
                <div class="report-section-eyebrow">
                    TRANSACTION LEDGER
                </div>

                <h2>
                    Semua Transaksi
                </h2>
            </div>

            <div class="report-count">
                {{ $transactions->count() }} transaksi
            </div>

        </div>


        <div class="global-mutation-list">

            @forelse($transactions as $transaction)

                @php

                    $typeLabel = [
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                        'ownership_transfer' => 'Kepemilikan',
                        'wallet_transfer' => 'Perpindahan Dana'
                    ];

                @endphp

                <div class="global-mutation-item">

                    <div class="global-mutation-date">

                        <strong>
                            {{ $transaction->date->format('d') }}
                        </strong>

                        <span>
                            {{ $transaction->date->format('M Y') }}
                        </span>

                    </div>


                    <div class="global-mutation-main">

                        <strong>
                            {{ $transaction->category->nama ?? 'Tanpa kategori' }}
                        </strong>

                        <span>
                            {{ $typeLabel[$transaction->type] ?? $transaction->type }}
                        </span>


                        <small>

                            {{ $transaction->wallet->nama ?? '-' }}

                            @if($transaction->type === 'wallet_transfer')

                                →

                                {{ $transaction->destinationWallet->nama ?? '-' }}

                            @endif

                            @if($transaction->notes)

                                · {{ $transaction->notes }}

                            @endif

                        </small>

                    </div>


                    <div class="global-mutation-amount">

                        @if($transaction->type === 'income')

                            <span class="mutation-positive">
                                + Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>

                        @elseif($transaction->type === 'expense')

                            <span class="mutation-negative">
                                - Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>

                        @elseif($transaction->type === 'wallet_transfer')

                            <span class="mutation-transfer">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>

                        @else

                            <span class="mutation-neutral">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>

                        @endif

                    </div>

                </div>

            @empty

                <div class="report-empty">
                    Belum ada transaksi pada periode ini.
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection