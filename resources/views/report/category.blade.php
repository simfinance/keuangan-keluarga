@extends('layouts.dashboard')

@section('title', 'Laporan Kategori')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endsection

@section('content')

<div class="report-page">

    <div class="report-header">

        <div>
            <div class="report-eyebrow">
                CATEGORY ANALYSIS
            </div>

            <h1>
                Per Kategori
            </h1>

            <p>
                Ringkasan pemasukan dan pengeluaran berdasarkan kategori.
            </p>
        </div>

    </div>


    <form
        method="GET"
        action="{{ route('report.category') }}"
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


    <div class="category-report-grid">


        <div class="report-section">

            <div class="report-section-header">

                <div>
                    <div class="report-section-eyebrow">
                        INCOME
                    </div>

                    <h2>
                        Pemasukan
                    </h2>
                </div>

            </div>


            <div class="category-summary-list">

                @forelse($incomeSummary as $item)

                    <div class="category-summary-item">

                        <div class="category-summary-main">

                            <strong>
                                {{ $item['category']->nama }}
                            </strong>

                            <span>
                                {{ $item['transaction_count'] }} transaksi
                            </span>

                        </div>


                        <strong class="category-summary-value positive">
                            Rp {{ number_format($item['total'], 0, ',', '.') }}
                        </strong>

                    </div>

                @empty

                    <div class="report-empty">
                        Belum ada kategori pemasukan.
                    </div>

                @endforelse

            </div>

        </div>


        <div class="report-section">

            <div class="report-section-header">

                <div>
                    <div class="report-section-eyebrow">
                        EXPENSE
                    </div>

                    <h2>
                        Pengeluaran
                    </h2>
                </div>

            </div>


            <div class="category-summary-list">

                @forelse($expenseSummary as $item)

                    <div class="category-summary-item">

                        <div class="category-summary-main">

                            <strong>
                                {{ $item['category']->nama }}
                            </strong>

                            <span>
                                {{ $item['transaction_count'] }} transaksi
                            </span>

                        </div>


                        <strong class="category-summary-value negative">
                            Rp {{ number_format($item['total'], 0, ',', '.') }}
                        </strong>

                    </div>

                @empty

                    <div class="report-empty">
                        Belum ada kategori pengeluaran.
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    <div class="report-note">

        <strong>
            Catatan
        </strong>

        <span>
            Perpindahan Dana dan Perpindahan Kepemilikan tidak dimasukkan
            ke dalam laporan pemasukan/pengeluaran karena keduanya bukan
            pendapatan atau biaya keluarga.
        </span>

    </div>

</div>

@endsection