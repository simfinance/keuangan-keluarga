@extends('layouts.dashboard')

@section('title', $isEdit ? 'Edit Target Tabungan' : 'Buat Target Tabungan')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/saving-goals.css') }}">
@endsection

@section('content')
<div class="saving-page saving-form-page">
    <header class="saving-header">
        <div>
            <span class="saving-eyebrow">PERENCANAAN KEUANGAN</span>
            <h1>{{ $isEdit ? 'Edit Target Tabungan' : 'Buat Target Tabungan' }}</h1>
            <p>Tentukan tujuan, nominal, dan tanggal target tabungan keluarga.</p>
        </div>
        <div class="saving-header-actions">
            <a href="{{ route('saving-goals.index') }}" class="saving-btn saving-btn-ghost">‹ Kembali</a>
        </div>
    </header>

    @if ($errors->any())
        <div class="saving-alert saving-alert-error" role="alert">
            <strong>Periksa kembali data Anda.</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $isEdit ? route('saving-goals.update', $goal->id) : route('saving-goals.store') }}" class="saving-form">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="saving-form-intro">
            <div class="saving-target-icon large">◎</div>
            <div><h2>Informasi target</h2><p>Realisasi akan dihitung dari transaksi pengeluaran yang Anda hubungkan setelah target dibuat.</p></div>
        </div>

        <div class="saving-field">
            <label for="nama">Nama target</label>
            <input id="nama" name="nama" type="text" maxlength="255" required value="{{ old('nama', $isEdit ? $goal->nama : '') }}" placeholder="Contoh: Dana Darurat">
            @error('nama')<small class="saving-field-error">{{ $message }}</small>@enderror
        </div>

        <div class="saving-field">
            <label for="amount">Nominal target (Rp)</label>
            <input id="amount" name="amount" type="number" min="1" max="2147483647" step="1" required value="{{ old('amount', $isEdit ? $goal->amount : '') }}" placeholder="10000000">
            <small>Masukkan angka tanpa titik atau simbol mata uang.</small>
            @error('amount')<small class="saving-field-error">{{ $message }}</small>@enderror
        </div>

        <div class="saving-field">
            <label for="target_date">Tanggal target</label>
            <input id="target_date" name="target_date" type="date" required value="{{ old('target_date', $isEdit && $goal->target_date ? $goal->target_date->format('Y-m-d') : '') }}">
            @error('target_date')<small class="saving-field-error">{{ $message }}</small>@enderror
        </div>

        @if ($isEdit)
            <div class="saving-field">
                <label for="status">Status target</label>
                <select id="status" name="status" required>
                    <option value="1" @selected((string) old('status', (int) $goal->status) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('status', (int) $goal->status) === '0')>Nonaktif</option>
                </select>
                @error('status')<small class="saving-field-error">{{ $message }}</small>@enderror
            </div>
        @endif

        <div class="saving-form-note">
            <strong>Catatan saldo</strong>
            <p>Form ini hanya membuat atau memperbarui target. Saat transaksi dihubungkan sebagai realisasi, transaksi dan saldo wallet tidak dibuat ulang atau diubah.</p>
        </div>

        <div class="saving-form-actions">
            <a href="{{ route('saving-goals.index') }}" class="saving-btn saving-btn-ghost">Batal</a>
            <button type="submit" class="saving-btn saving-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Target' }}</button>
        </div>
    </form>
</div>
@endsection
