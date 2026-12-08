@extends('layouts.dashboard')

@section('title', 'Laporan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endsection

@section('content')

<div class="report-page">

    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                FINANCIAL REPORT
            </div>

            <h1>
                Ringkasan Keuangan
            </h1>

            <p>
                Pantau kondisi keuangan keluarga dalam satu tampilan.
            </p>
        </div>

    </div>


    <form
        method="GET"
        action="{{ route('report.index') }}"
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


    <div class="report-card-grid">

        <div class="report-card report-card-income">

            <div class="report-card-label">
                PEMASUKAN
            </div>

            <div class="report-card-value">
                Rp {{ number_format($income, 0, ',', '.') }}
            </div>

            <div class="report-card-description">
                Total pemasukan pada periode ini.
            </div>

        </div>


        <div class="report-card report-card-expense">

            <div class="report-card-label">
                PENGELUARAN
            </div>

            <div class="report-card-value">
                Rp {{ number_format($expense, 0, ',', '.') }}
            </div>

            <div class="report-card-description">
                Total pengeluaran pada periode ini.
            </div>

        </div>


        <div class="report-card">

            <div class="report-card-label">
                TOTAL SALDO
            </div>

            <div class="report-card-value">
                Rp {{ number_format($totalBalance, 0, ',', '.') }}
            </div>

            <div class="report-card-description">
                Saldo seluruh wallet aktif.
            </div>

        </div>


        <div class="report-card">

            <div class="report-card-label">
                SELISIH
            </div>

            <div class="report-card-value">
                Rp {{ number_format($income - $expense, 0, ',', '.') }}
            </div>

            <div class="report-card-description">
                Pemasukan dikurangi pengeluaran.
            </div>

        </div>

    </div>


    <div class="report-section-grid">

        <a
            href="{{ route('report.wallet', [
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]) }}"
            class="report-menu-card"
        >

            <div class="report-menu-icon">
                ⇄
            </div>

            <div>
                <strong>
                    Mutasi Wallet
                </strong>

                <span>
                    Lihat pergerakan dana pada setiap wallet.
                </span>
            </div>

        </a>


        <a
            href="{{ route('report.global', [
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]) }}"
            class="report-menu-card"
        >

            <div class="report-menu-icon">
                ≋
            </div>

            <div>
                <strong>
                    Mutasi Global
                </strong>

                <span>
                    Lihat seluruh transaksi keluarga.
                </span>
            </div>

        </a>


        <a
            href="{{ route('report.category', [
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]) }}"
            class="report-menu-card"
        >

            <div class="report-menu-icon">
                ◫
            </div>

            <div>
                <strong>
                    Per Kategori
                </strong>

                <span>
                    Analisis pemasukan dan pengeluaran berdasarkan kategori.
                </span>
            </div>

        </a>

    </div>


    <div class="report-section report-wallet-audit-section">

        <div class="report-section-header">

            <div>
                <div class="report-section-eyebrow">
                    SALDO AKTUAL
                </div>

                <h2>
                    Saldo Wallet & Porsi Pemilik
                </h2>

                <p class="report-section-subtitle">
                    Posisi saldo saat ini berdasarkan wallet dan kepemilikan dana.
                </p>
            </div>

        </div>

        <div class="report-audit-summary">

            <div class="report-audit-total">
                <span>Total seluruh wallet</span>
                <strong>
                    Rp {{ number_format($totalBalance, 0, ',', '.') }}
                </strong>
            </div>

            <div class="report-audit-total">
                <span>Total saldo seluruh pemilik</span>
                <strong>
                    Rp {{ number_format($totalOwnerBalance, 0, ',', '.') }}
                </strong>
            </div>

            <div class="report-audit-total {{ $totalOwnerDifference == 0 ? 'is-balanced' : 'is-different' }}">
                <span>Selisih</span>
                <strong>
                    Rp {{ number_format($totalOwnerDifference, 0, ',', '.') }}
                </strong>
                <small>
                    {{ $totalOwnerDifference == 0 ? 'Saldo wallet dan saldo pemilik sesuai.' : 'Ada selisih yang perlu diaudit.' }}
                </small>
            </div>

        </div>

        <div class="wallet-owner-audit-list">

            @forelse($walletOwnerBalances as $walletRow)

                <div class="wallet-owner-audit-card">

                    <div class="wallet-owner-audit-header">
                        <div>
                            <span class="wallet-audit-label">WALLET</span>
                            <strong>{{ $walletRow['wallet']->nama }}</strong>
                        </div>

                        <div class="wallet-audit-balance">
                            <span>Saldo aktual</span>
                            <strong>
                                Rp {{ number_format($walletRow['saldo'], 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                    <div class="wallet-owner-audit-meta">
                        <span>Saldo pemilik</span>
                        <strong>
                            Rp {{ number_format($walletRow['owner_total'], 0, ',', '.') }}
                        </strong>

                        <span class="wallet-owner-difference {{ $walletRow['difference'] == 0 ? 'is-balanced' : 'is-different' }}">
                            Selisih Rp {{ number_format($walletRow['difference'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="wallet-owner-balance-list">

                        @forelse($walletRow['owners'] as $ownerRow)

                            <div class="wallet-owner-balance-row">
                                <div class="wallet-owner-person">
                                    <span class="wallet-owner-avatar">
                                        {{ strtoupper(substr($ownerRow['user']->nama ?? 'P', 0, 1)) }}
                                    </span>

                                    <div>
                                        <strong>{{ $ownerRow['user']->nama ?? 'Pemilik dana' }}</strong>
                                        <small>
                                            Awal Rp {{ number_format($ownerRow['saldo_awal'], 0, ',', '.') }}
                                            · Credit Rp {{ number_format($ownerRow['credit'], 0, ',', '.') }}
                                            · Debit Rp {{ number_format($ownerRow['debit'], 0, ',', '.') }}
                                        </small>
                                    </div>
                                </div>

                                <strong class="wallet-owner-balance-value">
                                    Rp {{ number_format($ownerRow['saldo'], 0, ',', '.') }}
                                </strong>
                            </div>

                        @empty

                            <div class="report-empty">
                                Belum ada data pemilik pada wallet ini.
                            </div>

                        @endforelse

                    </div>

                </div>

            @empty

                <div class="report-empty-panel">
                    <strong>Belum ada wallet aktif</strong>
                    <span>Tambahkan wallet terlebih dahulu untuk melihat saldo pemilik.</span>
                </div>

            @endforelse

        </div>

        <div class="report-owner-summary">
            <div class="report-section-eyebrow">
                TOTAL PER PEMILIK
            </div>

            @forelse($ownerSummary as $ownerRow)
                <div class="report-owner-summary-row">
                    <span>{{ $ownerRow['nama'] }}</span>
                    <strong>
                        Rp {{ number_format($ownerRow['saldo'], 0, ',', '.') }}
                    </strong>
                </div>
            @empty
                <div class="report-empty">Belum ada data saldo pemilik.</div>
            @endforelse
        </div>

    </div>


    <div class="report-section">

        <div class="report-section-header">

            <div>
                <div class="report-section-eyebrow">
                    WALLET
                </div>

                <h2>
                    Saldo Wallet
                </h2>
            </div>

        </div>


        <div class="wallet-report-list">

            @forelse($wallets as $wallet)

                <a
                    href="{{ route('report.wallet', [
                        'wallet_id' => $wallet->id,
                        'date_from' => $dateFrom,
                        'date_to' => $dateTo
                    ]) }}"
                    class="wallet-report-item"
                >

                    <div class="wallet-report-name">

                        <span class="wallet-report-dot"></span>

                        <span>
                            {{ $wallet->nama }}
                        </span>

                    </div>

                    <strong>
                        Rp {{ number_format($wallet->saldo, 0, ',', '.') }}
                    </strong>

                </a>

            @empty

                <div class="report-empty">
                    Belum ada wallet aktif.
                </div>

            @endforelse

        </div>

    </div>


    <div class="report-section">

        <div class="report-section-header">

            <div>
                <div class="report-section-eyebrow">
                    RECENT ACTIVITY
                </div>

                <h2>
                    Transaksi Terbaru
                </h2>
            </div>

            <a
                href="{{ route('report.global', [
                    'date_from' => $dateFrom,
                    'date_to' => $dateTo
                ]) }}"
                class="report-section-link"
            >
                Lihat semua
            </a>

        </div>


        <div class="report-transaction-list">

            @forelse($recentTransactions as $transaction)

                @php

                    $typeLabel = [
                        'income' => 'Pemasukan',
                        'expense' => 'Pengeluaran',
                        'ownership_transfer' => 'Kepemilikan',
                        'wallet_transfer' => 'Transfer'
                    ];

                @endphp

                <div class="report-transaction-item">

                    <div class="report-transaction-main">

                        <div class="report-transaction-title">

                            {{ $transaction->category->nama ?? 'Tanpa kategori' }}

                        </div>

                        <div class="report-transaction-meta">

                            {{ $typeLabel[$transaction->type] ?? $transaction->type }}

                            ·

                            {{ $transaction->wallet->nama ?? '-' }}

                            @if($transaction->type === 'wallet_transfer')

                                → {{ $transaction->destinationWallet->nama ?? '-' }}

                            @endif

                        </div>

                    </div>


                    <div class="report-transaction-amount
                        {{ $transaction->type === 'expense' ? 'negative' : '' }}
                        {{ $transaction->type === 'income' ? 'positive' : '' }}"
                    >

                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}

                    </div>

                </div>

            @empty

                <div class="report-empty">
                    Belum ada transaksi pada periode ini.
                </div>

            @endforelse

        </div>

    </div>


    <div class="report-info-grid">

        <div class="report-info-item">

            <span>
                Mutasi transfer
            </span>

            <strong>
                Rp {{ number_format($walletTransfer, 0, ',', '.') }}
            </strong>

            <small>
                Tidak dihitung sebagai pemasukan/pengeluaran.
            </small>

        </div>


        <div class="report-info-item">

            <span>
                Perpindahan kepemilikan
            </span>

            <strong>
                Rp {{ number_format($ownershipTransfer, 0, ',', '.') }}
            </strong>

            <small>
                Tidak mengubah total saldo wallet.
            </small>

        </div>


        <div class="report-info-item">

            <span>
                Jumlah transaksi
            </span>

            <strong>
                {{ number_format($transactionCount, 0, ',', '.') }}
            </strong>

            <small>
                Seluruh jenis transaksi pada periode.
            </small>

        </div>

    </div>

</div>

@endsection