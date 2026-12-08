@extends('layouts.dashboard')

@section('title', 'Hutang & Piutang')

@section('styles')
<style>
    .debt-page { padding-bottom: 100px; }

    .debt-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 24px; }
    .debt-eyebrow { margin-bottom: 6px; color: #6f829b; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .debt-header h1 { margin: 0; color: #e8f0f8; font-size: 28px; font-weight: 700; letter-spacing: -.03em; }
    .debt-header p { margin: 7px 0 0; color: #788ba3; font-size: 13px; }

    .debt-add-button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 40px; padding: 0 14px; border: 1px solid rgba(84, 190, 245, .35); border-radius: 12px; background: rgba(65, 156, 226, .12); color: #8bcfff; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: .18s ease; }
    .debt-add-button:hover { background: rgba(65, 156, 226, .2); color: #cfeaff; text-decoration: none; }

    .debt-alert { display: flex; align-items: center; gap: 10px; padding: 13px 15px; margin-bottom: 18px; border: 1px solid rgba(90, 185, 255, .18); border-radius: 14px; background: rgba(10, 22, 38, .72); color: #b9d4ec; font-size: 13px; }
    .debt-alert.success { border-color: rgba(77, 208, 151, .25); color: #91e0bd; }
    .debt-alert.error { border-color: rgba(255, 105, 125, .25); color: #ff9eaa; }

    .debt-summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 22px; }
    .debt-summary-card { position: relative; overflow: hidden; padding: 18px; border: 1px solid rgba(125, 163, 201, .13); border-radius: 18px; background: linear-gradient(145deg, rgba(20, 34, 53, .92), rgba(9, 18, 31, .92)); box-shadow: 0 12px 35px rgba(0, 0, 0, .16); }
    .debt-summary-card::after { content: ""; position: absolute; width: 90px; height: 90px; right: -35px; top: -40px; border-radius: 50%; background: rgba(79, 174, 255, .06); filter: blur(2px); }
    .debt-summary-label { margin-bottom: 9px; color: #70839b; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .debt-summary-value { color: #edf5fb; font-size: 21px; font-weight: 700; letter-spacing: -.025em; }
    .debt-summary-card.hutang { border-color: rgba(255, 108, 129, .13); }
    .debt-summary-card.hutang .debt-summary-value { color: #ff9da9; }
    .debt-summary-card.piutang { border-color: rgba(70, 207, 164, .13); }
    .debt-summary-card.piutang .debt-summary-value { color: #82dfbd; }

    .debt-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 16px; }
    .debt-toolbar-title h2 { margin: 0; color: #dce7f1; font-size: 17px; font-weight: 700; }
    .debt-toolbar-title span { display: block; margin-top: 4px; color: #63768d; font-size: 12px; }

    .debt-filter { display: flex; gap: 7px; padding: 4px; border: 1px solid rgba(125, 163, 201, .12); border-radius: 12px; background: rgba(8, 16, 28, .8); }
    .debt-filter a { display: inline-flex; align-items: center; justify-content: center; min-height: 34px; padding: 0 11px; border-radius: 8px; color: #71859d; font-size: 11px; font-weight: 700; text-decoration: none; transition: .18s ease; }
    .debt-filter a:hover { color: #bcd1e4; }
    .debt-filter a.active { background: rgba(65, 156, 226, .13); color: #8bcfff; box-shadow: inset 0 0 0 1px rgba(83, 175, 240, .10); }

    .debt-list { display: grid; gap: 11px; }

    .debt-card { display: block; padding: 16px; border: 1px solid rgba(125, 163, 201, .11); border-radius: 17px; background: rgba(13, 24, 39, .78); box-shadow: 0 8px 28px rgba(0, 0, 0, .12); color: inherit; text-decoration: none; cursor: pointer; transition: border-color .18s ease, transform .18s ease, background .18s ease; }
    .debt-card:hover { border-color: rgba(78, 173, 238, .24); background: rgba(16, 29, 47, .9); transform: translateY(-1px); text-decoration: none; }
    .debt-card:focus-visible { outline: 2px solid rgba(99, 197, 255, .5); outline-offset: 2px; }

    .debt-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 15px; }
    .debt-party { min-width: 0; }

    .debt-type { display: inline-flex; align-items: center; min-height: 24px; padding: 0 8px; margin-bottom: 7px; border-radius: 7px; background: rgba(120, 143, 167, .08); color: #7890a9; font-size: 10px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
    .debt-type.hutang { background: rgba(255, 102, 126, .08); color: #ff9da9; }
    .debt-type.piutang { background: rgba(64, 207, 163, .08); color: #82dfbd; }
    .debt-type.internal { background: rgba(112, 200, 255, .1); color: #70c8ff; }

    .debt-party-name { overflow: hidden; color: #dce7f1; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .debt-description { margin-top: 4px; overflow: hidden; color: #667b92; font-size: 11px; text-overflow: ellipsis; white-space: nowrap; }

    .debt-amount { flex-shrink: 0; text-align: right; }
    .debt-amount-label { margin-bottom: 3px; color: #60748b; font-size: 10px; }
    .debt-amount-value { color: #e6eef6; font-size: 16px; font-weight: 700; white-space: nowrap; }

    .debt-card-bottom { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 15px; padding-top: 12px; border-top: 1px solid rgba(125, 163, 201, .08); }
    .debt-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 9px; color: #63778f; font-size: 10px; }

    .debt-status { display: inline-flex; align-items: center; gap: 5px; min-height: 24px; padding: 0 8px; border-radius: 7px; font-size: 10px; font-weight: 700; }
    .debt-status::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
    .debt-status.belum-lunas { background: rgba(255, 182, 72, .08); color: #e9b76a; }
    .debt-status.lunas { background: rgba(66, 207, 163, .08); color: #7fdbba; }

    .debt-arrow { color: #52677f; font-size: 18px; line-height: 1; }

    .debt-empty { padding: 45px 20px; border: 1px dashed rgba(125, 163, 201, .14); border-radius: 18px; background: rgba(10, 19, 32, .48); text-align: center; }
    .debt-empty-icon { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; margin: 0 auto 14px; border: 1px solid rgba(84, 170, 230, .13); border-radius: 14px; background: rgba(63, 151, 211, .06); color: #6f9bbb; }
    .debt-empty-icon svg { width: 23px; height: 23px; }
    .debt-empty h3 { margin: 0; color: #aebdcb; font-size: 15px; }
    .debt-empty p { max-width: 340px; margin: 7px auto 0; color: #61758c; font-size: 12px; line-height: 1.6; }

    /* ---------- Modal rincian ---------- */
    .debt-modal { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050; display: none; align-items: center; justify-content: center; padding: 18px; }
    .debt-modal.is-open { display: flex; }
    .debt-modal-backdrop { position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: rgba(3, 8, 15, .72); }
    .debt-modal-dialog { position: relative; display: flex; flex-direction: column; width: 100%; max-width: 560px; max-height: 86vh; overflow: hidden; border: 1px solid rgba(125, 163, 201, .18); border-radius: 20px; background: linear-gradient(145deg, #12213a, #0a1424); box-shadow: 0 24px 70px rgba(0, 0, 0, .5); }
    .debt-modal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 18px 18px 12px; }
    .debt-modal-head h3 { margin: 0; color: #e8f0f8; font-size: 17px; font-weight: 700; word-break: break-word; }
    .debt-modal-close { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: 1px solid rgba(125, 163, 201, .16); border-radius: 10px; background: rgba(255, 255, 255, .03); color: #9fb2c6; font-size: 18px; line-height: 1; cursor: pointer; transition: .18s ease; }
    .debt-modal-close:hover { color: #fff; border-color: rgba(125, 163, 201, .35); }

    .debt-modal-summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding: 0 18px 14px; border-bottom: 1px solid rgba(125, 163, 201, .1); }
    .debt-modal-stat span { display: block; margin-bottom: 3px; color: #6f829b; font-size: 10px; letter-spacing: .08em; text-transform: uppercase; }
    .debt-modal-stat strong { color: #dce7f1; font-size: 13px; }
    .debt-modal-stat strong.remaining { color: #ffd98a; }

    .debt-modal-list { display: grid; gap: 9px; padding: 12px 18px 18px; overflow-y: auto; }

    .debt-row { display: flex; justify-content: space-between; gap: 12px; padding: 12px; border: 1px solid rgba(125, 163, 201, .1); border-radius: 13px; background: rgba(7, 14, 25, .55); }
    .debt-row-main { min-width: 0; }
    .debt-row-top { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
    .debt-row-date { color: #a7b5c5; font-size: 11px; font-weight: 600; }
    .debt-source { display: inline-flex; align-items: center; padding: 2px 7px; border-radius: 6px; background: rgba(120, 143, 167, .1); color: #7f95ad; font-size: 9px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
    .debt-source.opening { background: rgba(198, 167, 255, .1); color: #c6a7ff; }
    .debt-row-desc { margin-top: 5px; color: #8b9db1; font-size: 11px; line-height: 1.45; word-break: break-word; }
    .debt-row-meta { margin-top: 4px; color: #5f7389; font-size: 10px; }

    .debt-row-side { flex: 0 0 auto; display: flex; flex-direction: column; align-items: flex-end; gap: 4px; text-align: right; }
    .debt-row-amount { color: #e6eef6; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .debt-row-remaining { color: #7e91a7; font-size: 10px; white-space: nowrap; }
    .debt-row-actions { display: flex; align-items: center; gap: 6px; margin-top: 4px; }
    .debt-row-actions form { margin: 0; }

    .debt-row-link, .debt-row-delete { display: inline-flex; align-items: center; justify-content: center; min-height: 28px; padding: 0 10px; border: 1px solid rgba(120, 190, 230, .16); border-radius: 8px; background: rgba(255, 255, 255, .025); color: #9fc7e6; font-size: 10px; font-weight: 700; text-decoration: none; cursor: pointer; transition: .18s ease; }
    .debt-row-link:hover { color: #fff; border-color: rgba(120, 190, 230, .35); text-decoration: none; }
    .debt-row-delete { color: #ff9aa5; font-family: inherit; }
    .debt-row-delete:hover { color: #ffc2c9; border-color: rgba(255, 130, 145, .3); background: rgba(255, 130, 145, .06); }

    /* ---------- SweetAlert ---------- */
    .debt-swal-popup { width: min(420px, calc(100% - 30px)) !important; border: 1px solid rgba(120, 190, 230, .16); border-radius: 18px !important; box-shadow: 0 20px 60px rgba(0, 0, 0, .4); }
    .debt-swal-title { margin-top: 5px !important; color: #e8f0f8 !important; font-size: 1.1rem !important; font-weight: 800 !important; }
    .debt-swal-text { color: rgba(232, 240, 248, .58) !important; font-size: .82rem !important; line-height: 1.55 !important; }
    .debt-swal-text small { color: rgba(232, 240, 248, .45); font-size: .74rem; }
    .debt-swal-confirm, .debt-swal-cancel { min-width: 90px !important; border-radius: 10px !important; padding: 9px 15px !important; font-size: .78rem !important; font-weight: 700 !important; }

    @media (max-width: 575.98px)
    {
        .debt-page { padding-bottom: 90px; }
        .debt-header { align-items: flex-start; flex-wrap: wrap; margin-bottom: 19px; }
        .debt-header h1 { font-size: 24px; }
        .debt-summary { gap: 9px; }
        .debt-summary-card { padding: 14px; border-radius: 15px; }
        .debt-summary-value { font-size: 17px; }
        .debt-toolbar { display: block; }
        .debt-toolbar-title { margin-bottom: 11px; }
        .debt-filter { width: 100%; }
        .debt-filter a { flex: 1; }
        .debt-card { padding: 14px; border-radius: 15px; }
        .debt-card-top { gap: 8px; }
        .debt-party-name { max-width: 175px; }
        .debt-amount-value { font-size: 14px; }
        .debt-card-bottom { margin-top: 13px; }

        .debt-modal { align-items: flex-end; padding: 0; }
        .debt-modal-dialog { max-width: none; max-height: 88vh; border-radius: 20px 20px 0 0; }
        .debt-modal-summary { grid-template-columns: 1fr; gap: 8px; }
        .debt-row { flex-direction: column; }
        .debt-row-side { flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; text-align: left; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
<div class="debt-page">

    <div class="debt-header">
        <div>
            <div class="debt-eyebrow">
                Keuangan Keluarga
            </div>

            <h1>Hutang & Piutang</h1>

            <p>
                Total per pihak. Klik kartu untuk melihat rincian.
            </p>
        </div>

        <a href="{{ route('debt.opening.create') }}" class="debt-add-button">
            <span>＋</span>
            <span>Saldo Awal</span>
        </a>
    </div>

    @if(session('success'))
        <div class="debt-alert success">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="debt-alert error">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="debt-alert error">
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <section class="debt-summary">

        <div class="debt-summary-card hutang">
            <div class="debt-summary-label">
                Total Hutang
            </div>

            <div class="debt-summary-value">
                Rp {{ number_format($totalHutang, 0, ',', '.') }}
            </div>
        </div>

        <div class="debt-summary-card piutang">
            <div class="debt-summary-label">
                Total Piutang
            </div>

            <div class="debt-summary-value">
                Rp {{ number_format($totalPiutang, 0, ',', '.') }}
            </div>
        </div>

    </section>

    <div class="debt-toolbar">

        <div class="debt-toolbar-title">
            <h2>Daftar Pihak</h2>

            <span>
                {{ $groups->count() }} pihak · {{ $debts->count() }} catatan
            </span>
        </div>

        @php
            $currentArah = request('arah');
        @endphp

        <div class="debt-filter">

            <a
                href="{{ route('debt.index') }}"
                class="{{ !$currentArah ? 'active' : '' }}"
            >
                Semua
            </a>

            <a
                href="{{ route('debt.index', ['arah' => 'hutang']) }}"
                class="{{ $currentArah === 'hutang' ? 'active' : '' }}"
            >
                Hutang
            </a>

            <a
                href="{{ route('debt.index', ['arah' => 'piutang']) }}"
                class="{{ $currentArah === 'piutang' ? 'active' : '' }}"
            >
                Piutang
            </a>

        </div>

    </div>

    @if($groups->isEmpty())

        <div class="debt-empty">

            <div class="debt-empty-icon">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.6"
                >
                    <rect
                        x="3"
                        y="5"
                        width="18"
                        height="14"
                        rx="2"
                    ></rect>

                    <path d="M7 9h10"></path>
                    <path d="M7 13h6"></path>
                    <path d="M7 16h4"></path>
                </svg>
            </div>

            <h3>
                Belum ada hutang atau piutang
            </h3>

            <p>
                Catatan dari transaksi atau saldo awal
                akan muncul di halaman ini.
            </p>

        </div>

    @else

        <div class="debt-list">

            @foreach($groups as $index => $group)

                <div
                    class="debt-card"
                    role="button"
                    tabindex="0"
                    data-debt-modal="debt-modal-{{ $index }}"
                >

                    <div class="debt-card-top">

                        <div class="debt-party">

                            <span class="debt-type {{ $group['arah'] }}">
                                {{ $group['label'] }}
                            </span>

                            <div class="debt-party-name">
                                {{ $group['name'] }}
                            </div>

                            <div class="debt-description">
                                {{ $group['count'] }} catatan
                                @if($group['has_saldo_awal'])
                                    · termasuk saldo awal
                                @endif
                            </div>

                        </div>

                        <div class="debt-amount">

                            <div class="debt-amount-label">
                                Sisa
                            </div>

                            <div class="debt-amount-value">
                                Rp {{ number_format($group['remaining'], 0, ',', '.') }}
                            </div>

                        </div>

                    </div>

                    <div class="debt-card-bottom">

                        <div class="debt-meta">

                            <span>
                                Total Rp {{ number_format($group['total'], 0, ',', '.') }}
                            </span>

                            @if($group['paid'] > 0)
                                <span>•</span>

                                <span>
                                    Dibayar Rp {{ number_format($group['paid'], 0, ',', '.') }}
                                </span>
                            @endif

                        </div>

                        <div>

                            <span class="debt-status {{ $group['is_lunas'] ? 'lunas' : 'belum-lunas' }}">
                                {{ $group['is_lunas'] ? 'Lunas' : 'Belum lunas' }}
                            </span>

                            <span class="debt-arrow">
                                ›
                            </span>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- POPUP RINCIAN --}}
        @foreach($groups as $index => $group)

            <div
                class="debt-modal"
                id="debt-modal-{{ $index }}"
                aria-hidden="true"
            >

                <div class="debt-modal-backdrop" data-debt-modal-close></div>

                <div
                    class="debt-modal-dialog"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="debt-modal-title-{{ $index }}"
                >

                    <div class="debt-modal-head">

                        <div>
                            <span class="debt-type {{ $group['arah'] }}">
                                {{ $group['label'] }}
                            </span>

                            <h3 id="debt-modal-title-{{ $index }}">
                                {{ $group['name'] }}
                            </h3>
                        </div>

                        <button
                            type="button"
                            class="debt-modal-close"
                            data-debt-modal-close
                            aria-label="Tutup"
                        >
                            ×
                        </button>

                    </div>

                    <div class="debt-modal-summary">

                        <div class="debt-modal-stat">
                            <span>Total</span>
                            <strong>Rp {{ number_format($group['total'], 0, ',', '.') }}</strong>
                        </div>

                        <div class="debt-modal-stat">
                            <span>Dibayar</span>
                            <strong>Rp {{ number_format($group['paid'], 0, ',', '.') }}</strong>
                        </div>

                        <div class="debt-modal-stat">
                            <span>Sisa</span>
                            <strong class="remaining">Rp {{ number_format($group['remaining'], 0, ',', '.') }}</strong>
                        </div>

                    </div>

                    <div class="debt-modal-list">

                        @foreach($group['rows'] as $row)

                            <div class="debt-row">

                                <div class="debt-row-main">

                                    <div class="debt-row-top">

                                        <span class="debt-row-date">
                                            {{ $row['date_label'] }}
                                        </span>

                                        <span class="debt-source {{ $row['is_saldo_awal'] ? 'opening' : '' }}">
                                            {{ $row['is_saldo_awal'] ? 'Saldo awal' : 'Transaksi' }}
                                        </span>

                                    </div>

                                    @if($row['description'])
                                        <div class="debt-row-desc">
                                            {{ $row['description'] }}
                                        </div>
                                    @endif

                                    @if($row['member'] || $row['due_label'])
                                        <div class="debt-row-meta">
                                            @if($row['member'])
                                                {{ $row['member'] }}
                                            @endif

                                            @if($row['member'] && $row['due_label'])
                                                ·
                                            @endif

                                            @if($row['due_label'])
                                                Jatuh tempo {{ $row['due_label'] }}
                                            @endif
                                        </div>
                                    @endif

                                </div>

                                <div class="debt-row-side">

                                    <div class="debt-row-amount">
                                        Rp {{ number_format($row['amount'], 0, ',', '.') }}
                                    </div>

                                    @if($row['is_lunas'])
                                        <span class="debt-status lunas">Lunas</span>
                                    @else
                                        <div class="debt-row-remaining">
                                            Sisa Rp {{ number_format($row['remaining'], 0, ',', '.') }}
                                        </div>
                                    @endif

                                    <div class="debt-row-actions">

                                        <a
                                            href="{{ route('debt.show', $row['id']) }}"
                                            class="debt-row-link"
                                        >
                                            {{ $row['is_lunas'] ? 'Detail' : 'Detail / Bayar' }}
                                        </a>

                                        @if($row['can_delete'])
                                            <form
                                                method="POST"
                                                action="{{ route('debt.opening.destroy', $row['id']) }}"
                                                class="js-delete-opening-form"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="debt-row-delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @endforeach

    @endif

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function ()
{
    var openedModal = null;

    function openModal(id)
    {
        var modal = document.getElementById(id);

        if (!modal)
        {
            return;
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        openedModal = modal;
    }

    function closeModal()
    {
        if (!openedModal)
        {
            return;
        }

        openedModal.classList.remove('is-open');
        openedModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        openedModal = null;
    }

    document.querySelectorAll('[data-debt-modal]').forEach(function (card)
    {
        var target = card.getAttribute('data-debt-modal');

        card.addEventListener('click', function ()
        {
            openModal(target);
        });

        card.addEventListener('keydown', function (event)
        {
            if (event.key === 'Enter' || event.key === ' ')
            {
                event.preventDefault();
                openModal(target);
            }
        });
    });

    document.querySelectorAll('[data-debt-modal-close]').forEach(function (element)
    {
        element.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event)
    {
        if (event.key !== 'Escape' || !openedModal)
        {
            return;
        }

        if (window.Swal && Swal.isVisible())
        {
            return;
        }

        closeModal();
    });

    document.querySelectorAll('.js-delete-opening-form').forEach(function (form)
    {
        form.addEventListener('submit', function (event)
        {
            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Hapus saldo awal?',
                html: 'Catatan saldo awal ini akan dihapus.<br><br><small>Transaksi dan saldo wallet tidak akan diubah.</small>',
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
                    popup: 'debt-swal-popup',
                    title: 'debt-swal-title',
                    htmlContainer: 'debt-swal-text',
                    confirmButton: 'debt-swal-confirm',
                    cancelButton: 'debt-swal-cancel'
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
});
</script>
@endsection