@extends('layouts.dashboard')

@section('title', 'Import Transaksi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/transaction.css') }}">
<link rel="stylesheet" href="{{ asset('css/transaction-import.css') }}">
@endsection

@section('content')

<div class="transaction-page">

    <div class="transaction-header">
        <div>
            <span class="transaction-eyebrow">IMPORT</span>
            <h1>Import Transaksi dari Excel</h1>
            <p>Unggah file, lengkapi kategori dan pemilik dana secara massal, lalu simpan sekaligus.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="transaction-alert transaction-alert-error">
            <div class="transaction-alert-icon">!</div>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <section class="transaction-card">

        <ol class="imp-steps">
            <li class="is-current">1. Unggah file</li>
            <li>2. Pilih kolom</li>
            <li>3. Periksa &amp; impor</li>
        </ol>

        <form
            method="POST"
            action="{{ route('transaction.import.upload') }}"
            enctype="multipart/form-data"
            id="uploadForm"
        >
            @csrf

            <label class="imp-drop" id="dropZone">
                <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv" hidden>
                <strong id="dropTitle">Klik untuk memilih file, atau seret ke sini</strong>
                <small>.xlsx, .xls, atau .csv &middot; maksimal 10 MB &middot; hingga 3.000 baris</small>
            </label>
        </form>

        <ul class="imp-tips">
            <li>File perlu memiliki <strong>tanggal</strong> dan <strong>keterangan</strong>, lalu nominal dalam satu kolom atau dua kolom <strong>Masuk</strong> dan <strong>Keluar</strong>. Kolom lain boleh ada.</li>
            <li>Header kolom dan format tanggal/nominal (mis. <em>31/12/2025</em>, <em>Rp 1.250.000</em>, <em>-50.000</em>) dikenali otomatis.</li>
            <li>Jika file berisi beberapa sheet, sistem membaca sheet aktif. Header seperti Tanggal, Keterangan, Masuk, dan Keluar akan dikenali otomatis.</li>
            <li>Transaksi yang sudah ada di database dengan tanggal, wallet, dan nominal sama akan diberi peringatan kemungkinan duplikat. Transaksi tetap dapat diimpor setelah diperiksa.</li>
        </ul>

    </section>

</div>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    var form = document.getElementById('uploadForm');
    var input = document.getElementById('fileInput');
    var zone = document.getElementById('dropZone');
    var title = document.getElementById('dropTitle');

    function submitNow() {
        if (!input.files || !input.files.length) {
            return;
        }

        title.textContent = 'Membaca ' + input.files[0].name + '…';
        zone.style.pointerEvents = 'none';
        form.submit();
    }

    input.addEventListener('change', submitNow);

    ['dragenter', 'dragover'].forEach(function (name) {
        zone.addEventListener(name, function (e) {
            e.preventDefault();
            zone.classList.add('is-over');
        });
    });

    ['dragleave', 'drop'].forEach(function (name) {
        zone.addEventListener(name, function (e) {
            e.preventDefault();
            zone.classList.remove('is-over');
        });
    });

    zone.addEventListener('drop', function (e) {
        if (e.dataTransfer && e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            submitNow();
        }
    });

});
</script>
@endsection