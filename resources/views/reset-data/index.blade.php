@extends('layouts.dashboard')

@section('title', 'Reset Data Transaksi')

@section('styles')
<style>
    .reset-page {
        max-width: 920px;
        margin: 0 auto;
        padding: 24px 16px 96px;
        color: #e8edf7;
    }

    .reset-header {
        margin-bottom: 24px;
    }

    .reset-eyebrow {
        display: inline-block;
        margin-bottom: 8px;
        color: #9caed0;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .reset-header h1 {
        margin: 0;
        color: #f8fafc;
        font-size: clamp(26px, 4vw, 34px);
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .reset-header p {
        max-width: 680px;
        margin: 10px 0 0;
        color: #a9b5ca;
        line-height: 1.7;
    }

    .reset-card {
        margin-bottom: 18px;
        padding: 22px;
        border: 1px solid rgba(148, 163, 184, .2);
        border-radius: 18px;
        background: #111b2d;
        box-shadow: 0 18px 45px rgba(0, 0, 0, .14);
    }

    .reset-warning {
        border-color: rgba(248, 113, 113, .42);
        background: linear-gradient(135deg, rgba(127, 29, 29, .22), #111b2d 68%);
    }

    .reset-warning h2,
    .reset-card h2 {
        margin: 0 0 10px;
        color: #f8fafc;
        font-size: 17px;
        font-weight: 750;
    }

    .reset-warning p,
    .reset-card p {
        margin: 0;
        color: #b6c1d3;
        line-height: 1.7;
    }

    .reset-table-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 18px;
    }

    .reset-table-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 13px;
        border: 1px solid rgba(148, 163, 184, .14);
        border-radius: 11px;
        background: rgba(15, 23, 42, .58);
    }

    .reset-table-name {
        overflow-wrap: anywhere;
        color: #dce5f3;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
    }

    .reset-table-count {
        flex: 0 0 auto;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 700;
    }

    .reset-field {
        margin-top: 20px;
    }

    .reset-field label {
        display: block;
        margin-bottom: 8px;
        color: #e2e8f0;
        font-size: 13px;
        font-weight: 700;
    }

    .reset-field input {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid rgba(148, 163, 184, .3);
        border-radius: 11px;
        outline: none;
        background: #0b1220;
        color: #f8fafc;
        font: inherit;
    }

    .reset-field input:focus {
        border-color: #fb7185;
        box-shadow: 0 0 0 3px rgba(251, 113, 133, .13);
    }

    .reset-help {
        display: block;
        margin-top: 8px;
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.6;
    }

    .reset-errors,
    .reset-success {
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 12px;
        line-height: 1.6;
    }

    .reset-errors {
        border: 1px solid rgba(248, 113, 113, .35);
        background: rgba(127, 29, 29, .2);
        color: #fecaca;
    }

    .reset-success {
        border: 1px solid rgba(52, 211, 153, .28);
        background: rgba(6, 95, 70, .22);
        color: #a7f3d0;
    }

    .reset-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .reset-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 12px 18px;
        border: 0;
        border-radius: 11px;
        cursor: pointer;
        font: inherit;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: transform .18s ease, opacity .18s ease;
    }

    .reset-button:hover {
        transform: translateY(-1px);
    }

    .reset-button-danger {
        background: #dc2626;
        color: #fff;
    }

    .reset-button-danger:disabled {
        cursor: not-allowed;
        opacity: .45;
        transform: none;
    }

    .reset-button-secondary {
        border: 1px solid rgba(148, 163, 184, .25);
        background: #1e293b;
        color: #e2e8f0;
    }

    @media (max-width: 600px) {
        .reset-page {
            padding: 18px 12px 90px;
        }

        .reset-card {
            padding: 17px;
            border-radius: 15px;
        }

        .reset-table-list {
            grid-template-columns: 1fr;
        }

        .reset-actions {
            flex-direction: column-reverse;
        }

        .reset-button {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="reset-page">
    <header class="reset-header">
        <span class="reset-eyebrow">Developer tools</span>
        <h1>Reset Data Transaksi</h1>
        <p>
            Kosongkan data uji coba agar pengujian transaksi dapat dimulai dari awal.
            Fitur ini menggunakan TRUNCATE pada MySQL/MariaDB dan menghapus isi tabel secara permanen.
        </p>
    </header>

    @if(session('success'))
        <div class="reset-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="reset-errors" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="reset-card reset-warning">
        <h2>Perhatian: tindakan permanen</h2>
        <p>
            Semua isi tabel di bawah akan dikosongkan untuk seluruh keluarga pada database ini,
            bukan hanya data milik akun yang sedang login. Salin/backup database terlebih dahulu
            jika ada data yang masih dibutuhkan. Fitur ini hanya aktif pada environment
            <strong>local</strong>.
        </p>
    </section>

    <section class="reset-card">
        <h2>Tabel yang akan dikosongkan</h2>
        <p>Jumlah baris saat ini ditampilkan sebagai pemeriksaan sebelum reset.</p>

        <div class="reset-table-list">
            @foreach($tables as $table)
                <div class="reset-table-item">
                    <span class="reset-table-name">{{ $table }}</span>
                    <span class="reset-table-count">
                        {{ $counts[$table] === null ? 'Tabel tidak ditemukan' : number_format($counts[$table], 0, ',', '.') . ' baris' }}
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="reset-card">
        <h2>Konfirmasi reset</h2>
        <p>
            Untuk mencegah reset yang tidak disengaja, ketik teks konfirmasi persis seperti yang diminta.
        </p>

        <form
            method="POST"
            action="{{ route('reset-data.run') }}"
            id="resetDataForm"
        >
            @csrf

            <div class="reset-field">
                <label for="resetConfirmation">Ketik RESET SEMUA DATA</label>
                <input
                    type="text"
                    name="confirmation"
                    id="resetConfirmation"
                    value="{{ old('confirmation') }}"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="RESET SEMUA DATA"
                    required
                >
                <span class="reset-help">
                    Tabel <code>debt_payments</code> juga ikut dikosongkan agar tidak menyisakan riwayat pembayaran yatim.
                </span>
            </div>

            <div class="reset-actions">
                <a href="{{ url()->previous() }}" class="reset-button reset-button-secondary">
                    Batal
                </a>

                <button
                    type="submit"
                    class="reset-button reset-button-danger"
                    id="resetDataButton"
                    disabled
                >
                    Reset Semua Data
                </button>
            </div>
        </form>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('resetConfirmation');
    var button = document.getElementById('resetDataButton');
    var form = document.getElementById('resetDataForm');

    function updateButtonState() {
        button.disabled = input.value.trim() !== 'RESET SEMUA DATA';
    }

    input.addEventListener('input', updateButtonState);

    form.addEventListener('submit', function (event) {
        if (input.value.trim() !== 'RESET SEMUA DATA') {
            event.preventDefault();
            return;
        }

        if (!window.confirm(
            'PERINGATAN TERAKHIR: Semua data pada tabel yang ditampilkan akan dihapus permanen. Lanjutkan?'
        )) {
            event.preventDefault();
        }
    });

    updateButtonState();
});
</script>
@endsection
