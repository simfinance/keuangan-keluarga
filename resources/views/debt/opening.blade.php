@extends('layouts.dashboard')

@section('title', 'Saldo Awal Hutang & Piutang')

@section('styles')
<style>
    .opening-page { max-width: 760px; margin: 0 auto; padding-bottom: 110px; }

    .opening-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 22px; }
    .opening-eyebrow { margin-bottom: 8px; color: #63c5ff; font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    .opening-header h1 { margin: 0; color: #e8f0f8; font-size: clamp(24px, 5vw, 32px); font-weight: 700; letter-spacing: -.03em; }
    .opening-header p { margin: 8px 0 0; color: #8090a5; font-size: 13px; line-height: 1.6; }

    .opening-back { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 42px; padding: 0 16px; border: 1px solid rgba(113, 139, 168, .24); border-radius: 12px; background: rgba(10, 18, 31, .72); color: #aab8c9; font-size: 13px; font-weight: 600; text-decoration: none; white-space: nowrap; transition: .2s ease; }
    .opening-back:hover { color: #fff; border-color: rgba(99, 197, 255, .45); text-decoration: none; }

    .opening-alert { padding: 14px 16px; margin-bottom: 18px; border: 1px solid rgba(248, 113, 113, .25); border-radius: 14px; background: rgba(239, 68, 68, .08); color: #ffb0b0; font-size: 13px; line-height: 1.55; }

    .opening-note { padding: 12px 14px; margin-bottom: 18px; border: 1px solid rgba(77, 157, 209, .16); border-radius: 12px; background: rgba(52, 152, 219, .045); color: #8fa8bd; font-size: 12px; line-height: 1.6; }
    .opening-note strong { color: #b9d8ec; }

    .opening-card { padding: 22px; border: 1px solid rgba(91, 123, 155, .18); border-radius: 18px; background: rgba(11, 19, 32, .84); }
    .opening-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .opening-group { min-width: 0; }
    .opening-group.full { grid-column: 1 / -1; }
    .opening-section { display: contents; }
    .opening-section[hidden] { display: none; }

    .opening-label { display: block; margin-bottom: 7px; color: #9aa9ba; font-size: 11px; font-weight: 600; }
    .opening-control { width: 100%; min-height: 46px; padding: 10px 13px; border: 1px solid rgba(105, 132, 160, .22); border-radius: 11px; outline: none; background: rgba(7, 14, 25, .85); color: #e7eef6; font-size: 13px; transition: .2s ease; }
    .opening-control:focus { border-color: rgba(74, 181, 239, .65); box-shadow: 0 0 0 3px rgba(74, 181, 239, .08); }
    .opening-control option { background: #0d1726; color: #e7eef6; }
    .opening-control::placeholder { color: #55657a; }
    textarea.opening-control { resize: vertical; }

    .opening-hint { margin-top: 6px; color: #617188; font-size: 10px; line-height: 1.5; }
    .opening-error { margin-top: 5px; color: #ff9f9f; font-size: 11px; }

    .opening-submit { display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; min-height: 50px; padding: 0 17px; margin-top: 20px; border: 1px solid rgba(84, 190, 245, .4); border-radius: 13px; background: linear-gradient(135deg, rgba(34, 132, 191, .95), rgba(36, 91, 145, .95)); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 30px rgba(20, 109, 163, .18); transition: .2s ease; }
    .opening-submit:hover { border-color: rgba(120, 214, 255, .7); transform: translateY(-1px); }
    .opening-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

    @media (max-width: 640px)
    {
        .opening-page { padding-bottom: 100px; }
        .opening-header { flex-direction: column; }
        .opening-back { width: 100%; }
        .opening-card { padding: 17px; border-radius: 16px; }
        .opening-grid { grid-template-columns: 1fr; }
        .opening-group.full { grid-column: auto; }
    }
</style>
@endsection

@section('content')
@php
    $tipe = old('tipe', 'external');
@endphp

<div class="opening-page">

    <div class="opening-header">
        <div>
            <div class="opening-eyebrow">Hutang / Piutang</div>
            <h1>Saldo Awal</h1>
            <p>Catat hutang atau piutang yang sudah ada sebelum aplikasi dipakai.</p>
        </div>

        <a href="{{ route('debt.index') }}" class="opening-back">
            ← <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="opening-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="opening-note">
        <strong>Tidak membuat transaksi dan tidak mengubah saldo wallet.</strong>
        Saldo awal hanya menjadi catatan hutang/piutang. Pembayarannya nanti dicatat
        seperti biasa dari halaman detail dan akan menjadi transaksi.
    </div>

    <form
        method="POST"
        action="{{ route('debt.opening.store') }}"
        class="opening-card"
        id="openingForm"
    >
        @csrf

        <div class="opening-grid">

            <div class="opening-group full">
                <label for="openingTipe" class="opening-label">Hubungan</label>

                <select name="tipe" id="openingTipe" class="opening-control" required>
                    <option value="external" {{ $tipe === 'external' ? 'selected' : '' }}>
                        Dengan pihak luar
                    </option>
                    <option value="internal" {{ $tipe === 'internal' ? 'selected' : '' }}>
                        Antar anggota keluarga
                    </option>
                </select>

                @error('tipe')
                    <div class="opening-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- ============ PIHAK LUAR ============ --}}
            <div class="opening-section" id="sectionExternal">

                <div class="opening-group">
                    <label for="openingArah" class="opening-label">Jenis</label>

                    <select name="arah" id="openingArah" class="opening-control" required>
                        <option value="hutang" {{ old('arah', 'hutang') === 'hutang' ? 'selected' : '' }}>
                            Hutang (keluarga berhutang)
                        </option>
                        <option value="piutang" {{ old('arah') === 'piutang' ? 'selected' : '' }}>
                            Piutang (keluarga memberi pinjaman)
                        </option>
                    </select>

                    @error('arah')
                        <div class="opening-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="opening-group">
                    <label for="openingUser" class="opening-label" id="openingUserLabel">
                        Anggota keluarga yang berhutang
                    </label>

                    <select name="user_id" id="openingUser" class="opening-control" required>
                        <option value="">Pilih anggota</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>

                    <div class="opening-hint">
                        Dipakai sebagai pemilik dana saat pembayaran dicatat.
                    </div>

                    @error('user_id')
                        <div class="opening-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="opening-group full">
                    <label for="openingPihak" class="opening-label" id="openingPihakLabel">
                        Nama pemberi pinjaman
                    </label>

                    <input
                        type="text"
                        name="pihak_nama"
                        id="openingPihak"
                        class="opening-control"
                        value="{{ old('pihak_nama') }}"
                        maxlength="255"
                        list="pihakNameList"
                        autocomplete="off"
                        placeholder="Contoh: Enis"
                        required
                    >

                    <datalist id="pihakNameList">
                        @foreach($pihakNames as $pihakName)
                            <option value="{{ $pihakName }}"></option>
                        @endforeach
                    </datalist>

                    <div class="opening-hint">
                        Pilih dari saran bila nama sudah pernah dipakai, agar otomatis terakumulasi.
                    </div>

                    @error('pihak_nama')
                        <div class="opening-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- ============ ANTAR KELUARGA ============ --}}
            <div class="opening-section" id="sectionInternal" hidden>

                <div class="opening-group">
                    <label for="openingDebitur" class="opening-label">
                        Peminjam (yang berhutang)
                    </label>

                    <select name="debitur_id" id="openingDebitur" class="opening-control">
                        <option value="">Pilih anggota</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('debitur_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('debitur_id')
                        <div class="opening-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="opening-group">
                    <label for="openingKreditur" class="opening-label">
                        Pemberi pinjaman (yang berpiutang)
                    </label>

                    <select name="kreditur_id" id="openingKreditur" class="opening-control">
                        <option value="">Pilih anggota</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('kreditur_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>

                    <div class="opening-hint">
                        Akan digabung otomatis dengan hutang antar anggota yang sama dari transaksi.
                    </div>

                    @error('kreditur_id')
                        <div class="opening-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="opening-group">
                <label for="openingAmount" class="opening-label">Nominal</label>

                <input
                    type="number"
                    name="amount"
                    id="openingAmount"
                    class="opening-control"
                    value="{{ old('amount') }}"
                    min="1"
                    placeholder="0"
                    required
                >

                @error('amount')
                    <div class="opening-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opening-group">
                <label for="openingDate" class="opening-label">Tanggal saldo awal</label>

                <input
                    type="date"
                    name="date"
                    id="openingDate"
                    class="opening-control"
                    value="{{ old('date', date('Y-m-d')) }}"
                    required
                >

                @error('date')
                    <div class="opening-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opening-group">
                <label for="openingDue" class="opening-label">Jatuh tempo (opsional)</label>

                <input
                    type="date"
                    name="due_date"
                    id="openingDue"
                    class="opening-control"
                    value="{{ old('due_date') }}"
                >

                @error('due_date')
                    <div class="opening-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="opening-group full">
                <label for="openingDesc" class="opening-label">Keterangan (opsional)</label>

                <textarea
                    name="deskripsi"
                    id="openingDesc"
                    class="opening-control"
                    rows="3"
                    maxlength="255"
                    placeholder="Contoh: Pinjaman modal usaha"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="opening-error">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <button type="submit" class="opening-submit" id="openingSubmit">
            <span>Simpan Saldo Awal</span>
            <span>→</span>
        </button>
    </form>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function ()
{
    var form = document.getElementById('openingForm');
    var tipe = document.getElementById('openingTipe');
    var sectionExternal = document.getElementById('sectionExternal');
    var sectionInternal = document.getElementById('sectionInternal');
    var arah = document.getElementById('openingArah');
    var userLabel = document.getElementById('openingUserLabel');
    var pihakLabel = document.getElementById('openingPihakLabel');
    var debitur = document.getElementById('openingDebitur');
    var kreditur = document.getElementById('openingKreditur');
    var submitButton = document.getElementById('openingSubmit');

    function toggleSection(section, active)
    {
        section.hidden = !active;

        section.querySelectorAll('input, select').forEach(function (field)
        {
            field.disabled = !active;
        });
    }

    function updateTipe()
    {
        var isInternal = tipe.value === 'internal';

        toggleSection(sectionExternal, !isInternal);
        toggleSection(sectionInternal, isInternal);

        debitur.required = isInternal;
        kreditur.required = isInternal;

        updateKrediturOptions();
    }

    function updateLabels()
    {
        if (arah.value === 'piutang')
        {
            userLabel.textContent = 'Anggota keluarga yang memberi pinjaman';
            pihakLabel.textContent = 'Nama peminjam';
        }
        else
        {
            userLabel.textContent = 'Anggota keluarga yang berhutang';
            pihakLabel.textContent = 'Nama pemberi pinjaman';
        }
    }

    function updateKrediturOptions()
    {
        Array.from(kreditur.options).forEach(function (option)
        {
            option.hidden = option.value !== '' && option.value === debitur.value;
        });

        if (kreditur.value && kreditur.value === debitur.value)
        {
            kreditur.value = '';
        }
    }

    tipe.addEventListener('change', updateTipe);
    arah.addEventListener('change', updateLabels);
    debitur.addEventListener('change', updateKrediturOptions);

    updateLabels();
    updateTipe();

    form.addEventListener('submit', function ()
    {
        submitButton.disabled = true;
        submitButton.querySelector('span:first-child').textContent = 'Menyimpan...';
    });
});
</script>
@endsection