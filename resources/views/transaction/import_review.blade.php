@extends('layouts.dashboard')

@section('title', 'Import Transaksi - Periksa Data')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/transaction.css') }}">
<link rel="stylesheet" href="{{ asset('css/transaction-import.css') }}">
@endsection

@section('content')

<div class="transaction-page imp-page">

    <div class="transaction-header">
        <div>
            <span class="transaction-eyebrow">IMPORT</span>
            <h1>Periksa &amp; Lengkapi Data</h1>
            <p>Lengkapi transaksi seperti input manual. Pengaturan tambahan tersedia per baris, sementara pengaturan umum dapat diterapkan ke banyak baris sekaligus.</p>
        </div>
    </div>

    @if(!empty($flash['imported']))
        <div class="transaction-alert transaction-alert-success">
            <span class="transaction-alert-icon">✓</span>
            <span>{{ $flash['imported'] }} transaksi berhasil diimpor.</span>
        </div>
    @endif

    @if(!empty($flash['rolled_back']))
        <div class="transaction-alert transaction-alert-error" role="alert" aria-live="assertive">
            <div class="transaction-alert-icon">!</div>
            <div>
                <strong>Import dibatalkan. Tidak ada transaksi yang disimpan.</strong>
                <div>{{ $flash['failed'] }} baris menyebabkan proses gagal. Periksa rincian kesalahan berikut, perbaiki, lalu impor kembali.</div>
                @if(!empty($flash['messages']))
                    <ul class="imp-alert-list">
                        @foreach($flash['messages'] as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    @if(!empty($flash['failed']) && empty($flash['rolled_back']))
        <div class="transaction-alert transaction-alert-error" role="alert" aria-live="assertive">
            <div class="transaction-alert-icon">!</div>
            <div>{{ $flash['failed'] }} baris gagal disimpan. Periksa pesan kesalahan pada masing-masing baris.</div>
        </div>
    @endif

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

    <ol class="imp-steps">
        <li>1. Unggah file</li>
        <li>2. Pilih kolom</li>
        <li class="is-current">3. Periksa &amp; impor</li>
    </ol>

    {{-- FILTER / RINGKASAN --}}
    <div class="imp-duplicate-notice" id="impDuplicateNotice" role="status" aria-live="polite" style="display: none;">
        <strong>Ada kemungkinan transaksi duplikat.</strong>
        <span id="impDuplicateNoticeText"></span>
        <span>Transaksi tetap dapat diimpor. Periksa tanda pada baris sebelum melanjutkan.</span>
    </div>

    <div class="imp-chips" id="impChips">
        <button type="button" class="imp-chip is-active" data-filter="all">Semua <b id="cAll">0</b></button>
        <button type="button" class="imp-chip" data-filter="todo">Perlu dilengkapi <b id="cTodo">0</b></button>
        <button type="button" class="imp-chip" data-filter="ok">Siap <b id="cOk">0</b></button>
        <button type="button" class="imp-chip" data-filter="dup">Kemungkinan duplikat <b id="cDup">0</b></button>
        <button type="button" class="imp-chip" data-filter="skip">Dilewati <b id="cSkip">0</b></button>
    </div>

    {{-- TOOLBAR --}}
    <div class="imp-toolbar">
        <input type="search" id="impSearch" placeholder="Cari keterangan, nominal, atau tanggal…">

        <button type="button" class="imp-btn" id="selEmptyCat">Pilih yang belum berkategori</button>

        <div class="imp-bulk" id="impBulk">
            <span class="imp-sel-count"><span id="selCount">0</span> dipilih</span>

            <select id="bulkCat"></select>

            <select id="bulkType">
                <option value="">Jenis…</option>
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
                <option value="wallet_transfer">Pindah wallet</option>
                <option value="ownership_transfer">Alih kepemilikan</option>
            </select>

            <select id="bulkWallet"></select>
            <select id="bulkOwner"></select>

            <button type="button" class="imp-btn" id="bulkSkip">Lewati</button>
            <button type="button" class="imp-btn" id="bulkInclude">Sertakan</button>
            <button type="button" class="imp-btn" id="bulkClear">Batal pilih</button>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="imp-scroll">
        <table class="imp-table">
            <thead>
                <tr>
                    <th><input type="checkbox" id="selAll" title="Pilih semua baris yang tampil"></th>
                    <th>Baris</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th style="text-align: right">Nominal</th>
                    <th>Jenis</th>
                    <th>Wallet</th>
                    <th>Kategori</th>
                    <th>Pemilik dana</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="impBody"></tbody>
        </table>
        <div class="imp-empty" id="impEmpty" style="display: none;">Tidak ada baris yang cocok.</div>
    </div>

    <p class="imp-hint">
        Kotak biru pada kategori = disarankan otomatis dari riwayat transaksi atau nama kategori. Periksa sebelum menyimpan.
        Transaksi diproses urut tanggal, dan saldo wallet/pemilik tetap divalidasi seperti transaksi biasa.
    </p>

    {{-- BARIS TIDAK TERBACA --}}
    @if($skippedCount > 0)
        <details class="transaction-card imp-skipped" style="margin-top: 16px;">
            <summary>{{ $skippedCount }} baris tidak terbaca dan dilewati</summary>

            <div class="imp-scroll">
                <table class="imp-preview">
                    <thead>
                        <tr><th>Baris</th><th>Tanggal</th><th>Keterangan</th><th>Nominal</th><th>Alasan</th></tr>
                    </thead>
                    <tbody>
                        @foreach($skipped as $item)
                            <tr>
                                <td class="imp-num">{{ $item['r'] }}</td>
                                <td>{{ $item['date'] }}</td>
                                <td>{{ $item['notes'] }}</td>
                                <td>{{ $item['amount'] }}</td>
                                <td>{{ $item['reason'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($skippedCount > count($skipped))
                <p class="imp-hint">Menampilkan {{ count($skipped) }} dari {{ $skippedCount }} baris.</p>
            @endif
        </details>
    @endif

    {{-- SIMPAN --}}
    <form method="POST" action="{{ route('transaction.import.confirm') }}" id="confirmForm">

        @csrf
        <input type="hidden" name="payload" id="payload">

        <div class="transaction-actions">
            <a href="{{ route('transaction.import') }}" class="transaction-cancel">Batal</a>

            <button type="submit" class="transaction-submit" id="impSubmit">
                <span id="impSubmitLabel">Impor transaksi</span>
                <span>→</span>
            </button>
        </div>

    </form>

</div>

<div class="imp-toast" id="impToast"></div>

@endsection


@section('scripts')
<script>
(function () {

    var D = @json($payload);

    var rows = D.rows;
    var byId = {};
    var catById = {};
    var catsByType = { income: [], expense: [], wallet_transfer: [], ownership_transfer: [] };
    var state = { filter: 'all', q: '' };
    var dirty = false;

    rows.forEach(function (r) {
        r.sel = false;
        r.expanded = false;
        r.destination_wallet_id = r.destination_wallet_id || null;
        r.transfer_from_owner = r.transfer_from_owner || '';
        r.transfer_to_owner = r.transfer_to_owner || '';
        r.allocations = Array.isArray(r.allocations) ? r.allocations : [];
        if (!r.allocations.length && r.owner_id) {
            r.allocations.push({ user_id: r.owner_id, amount: r.amount });
        }
        r.debt = r.debt || null;
        byId[r.id] = r;
    });

    D.categories.forEach(function (c) {
        catById[c.id] = c;

        if (catsByType[c.type]) {
            catsByType[c.type].push(c);
        }
    });

    var tbody = document.getElementById('impBody');
    var emptyBox = document.getElementById('impEmpty');

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function money(n) {
        return 'Rp ' + Number(n).toLocaleString('id-ID');
    }

    function fmtDate(d) {
        return String(d).split('-').reverse().join('/');
    }

    function incomplete(r) {
        if (!r.wallet_id || !r.category_id) {
            return true;
        }

        if (r.type === 'wallet_transfer' && (!r.destination_wallet_id || String(r.destination_wallet_id) === String(r.wallet_id))) {
            return true;
        }

        if (r.type === 'wallet_transfer' || r.type === 'ownership_transfer') {
            return !r.transfer_from_owner || !r.transfer_to_owner ||
                String(r.transfer_from_owner) === String(r.transfer_to_owner);
        }

        var total = (r.allocations || []).reduce(function (sum, allocation) {
            return sum + Number(allocation.amount || 0);
        }, 0);

        if (!r.allocations.length || total !== Number(r.amount) || r.allocations.some(function (allocation) {
            return !allocation.user_id || Number(allocation.amount || 0) <= 0;
        })) {
            return true;
        }

        if (r.debt && r.type !== 'wallet_transfer' && r.type !== 'ownership_transfer') {
            if (r.debt.mode === 'external') {
                return !r.debt.family_user_id || !r.debt.pihak_nama;
            }

            return !r.debt.debitur || !r.debt.kreditur ||
                String(r.debt.debitur) === String(r.debt.kreditur);
        }

        return false;
    }

    function toast(message) {
        var el = document.getElementById('impToast');

        el.textContent = message;
        el.classList.add('is-show');

        clearTimeout(toast.t);
        toast.t = setTimeout(function () {
            el.classList.remove('is-show');
        }, 2600);
    }

    function options(list, selected, placeholder) {
        var html = placeholder ? '<option value="">' + placeholder + '</option>' : '';

        list.forEach(function (item) {
            html += '<option value="' + item.id + '"' +
                (String(item.id) === String(selected) ? ' selected' : '') + '>' +
                esc(item.name) + '</option>';
        });

        return html;
    }

    /* ---------- baris ---------- */

    function rowHtml(r) {
        var cls = ['imp-row'];

        if (r.skip) {
            cls.push('is-skipped');
        } else if (incomplete(r)) {
            cls.push('is-todo');
        }

        if (r.error) {
            cls.push('has-error');
        }

        var cats = catsByType[r.type] || [];
        var catCls = 'js-cat' + (!r.category_id && !r.skip ? ' is-empty' : '') + (r.sug ? ' is-suggested' : '');

        return '<tr class="' + cls.join(' ') + '" data-id="' + r.id + '">' +
            '<td><input type="checkbox" class="js-sel"' + (r.sel ? ' checked' : '') + '></td>' +
            '<td class="imp-num">' + r.src + '</td>' +
            '<td>' + fmtDate(r.date) + (r.dup ? '<span class="imp-tag imp-tag-dup">Duplikat?</span>' : '') + '</td>' +
            '<td class="imp-c-notes"><input type="text" class="js-notes" maxlength="1000" value="' + esc(r.notes) + '">' +
                (r.error ? '<div class="imp-error">' + esc(r.error) + '</div>' : '') + '</td>' +
            '<td class="imp-amt ' + (r.type === 'income' ? 'is-in' : 'is-out') + '">' +
                (r.type === 'income' ? '+ ' : '− ') + money(r.amount) + '</td>' +
            '<td><select class="js-type">' +
                '<option value="income"' + (r.type === 'income' ? ' selected' : '') + '>Pemasukan</option>' +
                '<option value="expense"' + (r.type === 'expense' ? ' selected' : '') + '>Pengeluaran</option>' +
                '<option value="wallet_transfer"' + (r.type === 'wallet_transfer' ? ' selected' : '') + '>Pindah wallet</option>' +
                '<option value="ownership_transfer"' + (r.type === 'ownership_transfer' ? ' selected' : '') + '>Alih kepemilikan</option>' +
            '</select></td>' +
            '<td><select class="js-wallet' + (!r.wallet_id && !r.skip ? ' is-empty' : '') + '">' +
                options(D.wallets, r.wallet_id, 'Pilih wallet') + '</select></td>' +
            '<td><select class="' + catCls + '" title="' + (r.sug ? 'Disarankan otomatis' : '') + '">' +
                options(cats, r.category_id, 'Pilih kategori') + '</select></td>' +
            '<td><select class="js-owner' + (!r.owner_id && !r.skip ? ' is-empty' : '') + '">' +
                options(D.users, r.owner_id, 'Pilih pemilik') + '</select></td>' +
            '<td><button type="button" class="imp-btn js-advanced">' + (r.expanded ? 'Tutup' : 'Detail') + '</button> ' +
                '<button type="button" class="imp-btn js-skip">' + (r.skip ? 'Sertakan' : 'Lewati') + '</button></td>' +
        '</tr>' + (r.expanded ? advancedHtml(r) : '');
    }

    function advancedHtml(r) {
        var html = '<tr class="imp-advanced-row" data-advanced-id="' + r.id + '"><td colspan="10">' +
            '<div class="imp-advanced-panel">';

        if (r.type === 'wallet_transfer' || r.type === 'ownership_transfer') {
            if (r.type === 'wallet_transfer') {
                html += '<label>Wallet tujuan<select class="js-destination">' +
                    options(D.wallets, r.destination_wallet_id, 'Pilih wallet tujuan') + '</select></label>';
            }

            html += '<label>Pemilik sumber<select class="js-transfer-from">' +
                options(D.users, r.transfer_from_owner, 'Pilih pemilik sumber') + '</select></label>' +
                '<label>Pemilik tujuan<select class="js-transfer-to">' +
                options(D.users, r.transfer_to_owner, 'Pilih pemilik tujuan') + '</select></label>';
        } else {
            html += '<strong>Alokasi pemilik dana</strong>';

            (r.allocations || []).forEach(function (allocation, index) {
                html += '<div class="imp-allocation-item">' +
                    '<select class="js-allocation-user" data-index="' + index + '">' +
                    options(D.users, allocation.user_id, 'Pilih pemilik') + '</select>' +
                    '<input type="number" min="1" class="js-allocation-amount" data-index="' + index + '" value="' + esc(allocation.amount) + '">' +
                    '<button type="button" class="imp-btn js-allocation-remove" data-index="' + index + '">Hapus</button></div>';
            });

            html += '<button type="button" class="imp-btn js-allocation-add">+ Tambah pemilik</button>' +
                '<span class="imp-field-help">Total seluruh alokasi harus sama dengan ' + money(r.amount) + '.</span>';
        }

        html += '<div class="imp-debt-settings"><label><input type="checkbox" class="js-debt-toggle"' +
            (r.debt ? ' checked' : '') + '> Catat hutang/piutang</label>';

        if (r.debt) {
            html += '<label>Jenis pihak<select class="js-debt-mode">' +
                '<option value="internal"' + (r.debt.mode !== 'external' ? ' selected' : '') + '>Antar keluarga</option>' +
                '<option value="external"' + (r.type === 'wallet_transfer' || r.type === 'ownership_transfer' ? ' disabled' : '') + (r.debt.mode === 'external' ? ' selected' : '') + '>Pihak luar</option></select></label>';

            if (r.debt.mode === 'external') {
                var externalRelation = r.type === 'income' ? 'family_borrows' : 'family_lends';
                html += '<label>Relasi<select class="js-debt-relation">' +
                    (r.type === 'income'
                        ? '<option value="family_borrows" selected>Keluarga berutang kepada pihak luar</option>'
                        : '<option value="family_lends" selected>Keluarga memberi pinjaman kepada pihak luar</option>') +
                    '</select></label>' +
                    '<label>Anggota keluarga<select class="js-debt-family">' +
                    options(D.users, r.debt.family_user_id, 'Pilih anggota') + '</select></label>' +
                    '<label>Nama pihak luar<input type="text" class="js-debt-party" value="' + esc(r.debt.pihak_nama || '') + '"></label>';
            } else if (r.type === 'income' || r.type === 'expense') {
                html += '<label>Debitur<select class="js-debt-debitur">' +
                    options(D.users, r.debt.debitur, 'Pilih debitur') + '</select></label>' +
                    '<label>Kreditur<select class="js-debt-kreditur">' +
                    options(D.users, r.debt.kreditur, 'Pilih kreditur') + '</select></label>';
            } else {
                html += '<span class="imp-field-help">Debitur mengikuti pemilik tujuan dan kreditur mengikuti pemilik sumber.</span>';
            }

            html += '<label>Jatuh tempo<input type="date" class="js-debt-due" value="' + esc(r.debt.due_date || '') + '"></label>' +
                '<label>Keterangan<input type="text" maxlength="255" class="js-debt-description" value="' + esc(r.debt.deskripsi || '') + '"></label>';
        }

        html += '</div></div></td></tr>';
        return html;
    }

    function matchesFilter(r) {
        switch (state.filter) {
            case 'todo': return !r.skip && incomplete(r);
            case 'ok':   return !r.skip && !incomplete(r);
            case 'dup':  return r.dup;
            case 'skip': return r.skip;
            default:     return true;
        }
    }

    function matchesSearch(r) {
        if (!state.q) {
            return true;
        }

        var hay = (r.notes + ' ' + r.amount + ' ' + r.date + ' ' + fmtDate(r.date)).toLowerCase();

        return hay.indexOf(state.q) !== -1;
    }

    function visibleRows() {
        return rows.filter(function (r) {
            return matchesFilter(r) && matchesSearch(r);
        });
    }

    function render() {
        var list = visibleRows();

        tbody.innerHTML = list.map(rowHtml).join('');
        emptyBox.style.display = list.length ? 'none' : 'block';

        document.getElementById('selAll').checked = list.length > 0 && list.every(function (r) {
            return r.sel;
        });

        updateStats();
        updateSelection();
    }

    function refreshRow(id) {
        render();
    }

    /* ---------- statistik & seleksi ---------- */

    function updateStats() {
        var ok = 0, todo = 0, dup = 0, skip = 0, go = 0;

        rows.forEach(function (r) {
            if (r.dup) {
                dup++;
            }

            if (r.skip) {
                skip++;
                return;
            }

            go++;

            if (incomplete(r)) {
                todo++;
            } else {
                ok++;
            }
        });

        document.getElementById('cAll').textContent = rows.length;
        document.getElementById('cTodo').textContent = todo;
        document.getElementById('cOk').textContent = ok;
        document.getElementById('cDup').textContent = dup;

        var duplicateNotice = document.getElementById('impDuplicateNotice');
        duplicateNotice.style.display = dup > 0 ? 'flex' : 'none';
        document.getElementById('impDuplicateNoticeText').textContent =
            dup > 0 ? dup + ' baris memiliki tanggal, wallet, dan nominal yang cocok dengan transaksi di database.' : '';
        document.getElementById('cSkip').textContent = skip;

        document.getElementById('impSubmitLabel').textContent = go > 0
            ? 'Impor ' + go + ' transaksi'
            : 'Tidak ada transaksi untuk diimpor';

        document.getElementById('impSubmit').dataset.todo = todo;
        document.getElementById('impSubmit').dataset.go = go;
    }

    function selectedRows() {
        return rows.filter(function (r) {
            return r.sel;
        });
    }

    function updateSelection() {
        var n = selectedRows().length;

        document.getElementById('selCount').textContent = n;
        document.getElementById('impBulk').classList.toggle('is-active', n > 0);
    }

    function markDirty() {
        dirty = true;
    }

    /* ---------- bilah massal ---------- */

    function buildBulk() {
        var cat = '<option value="">Kategori…</option>';

        [['income', 'Pemasukan'], ['expense', 'Pengeluaran'], ['wallet_transfer', 'Pindah wallet'], ['ownership_transfer', 'Alih kepemilikan']].forEach(function (g) {
            cat += '<optgroup label="' + g[1] + '">' + options(catsByType[g[0]], '', '') + '</optgroup>';
        });

        document.getElementById('bulkCat').innerHTML = cat;
        document.getElementById('bulkWallet').innerHTML = options(D.wallets, '', 'Wallet…');
        document.getElementById('bulkOwner').innerHTML = options(D.users, '', 'Pemilik…');
    }

    function finishBulk(select) {
        select.value = '';
        rows.forEach(function (r) {
            r.sel = false;
        });

        markDirty();
        render();
    }

    document.getElementById('bulkCat').addEventListener('change', function () {
        var cat = catById[this.value];

        if (!cat) {
            return;
        }

        var applied = 0, mismatch = 0;

        selectedRows().forEach(function (r) {
            if (r.type === cat.type) {
                r.category_id = cat.id;
                r.sug = false;
                applied++;
            } else {
                mismatch++;
            }
        });

        toast('Kategori diterapkan ke ' + applied + ' baris' +
            (mismatch ? ' · ' + mismatch + ' baris dilewati karena jenisnya berbeda' : ''));

        finishBulk(this);
    });

    document.getElementById('bulkType').addEventListener('change', function () {
        var type = this.value;

        if (!type) {
            return;
        }

        selectedRows().forEach(function (r) {
            r.type = type;
            r.debt = null;
            r.destination_wallet_id = null;
            r.transfer_from_owner = '';
            r.transfer_to_owner = '';

            if (type === 'income' || type === 'expense') {
                r.allocations = r.owner_id ? [{ user_id: r.owner_id, amount: r.amount }] : [];
            } else {
                r.allocations = [];
            }

            if (r.category_id && catById[r.category_id] && catById[r.category_id].type !== type) {
                r.category_id = null;
                r.sug = false;
            }
        });

        finishBulk(this);
    });

    document.getElementById('bulkWallet').addEventListener('change', function () {
        var v = this.value;

        if (v) {
            selectedRows().forEach(function (r) {
                r.wallet_id = parseInt(v, 10);
            });

            finishBulk(this);
        }
    });

    document.getElementById('bulkOwner').addEventListener('change', function () {
        var v = this.value;

        if (v) {
            selectedRows().forEach(function (r) {
                r.owner_id = parseInt(v, 10);
                if (r.allocations.length <= 1) {
                    r.allocations = [{ user_id: r.owner_id, amount: r.amount }];
                }
            });

            finishBulk(this);
        }
    });

    document.getElementById('bulkSkip').addEventListener('click', function () {
        selectedRows().forEach(function (r) {
            r.skip = true;
        });

        finishBulk(document.getElementById('bulkCat'));
    });

    document.getElementById('bulkInclude').addEventListener('click', function () {
        selectedRows().forEach(function (r) {
            r.skip = false;
        });

        finishBulk(document.getElementById('bulkCat'));
    });

    document.getElementById('bulkClear').addEventListener('click', function () {
        rows.forEach(function (r) {
            r.sel = false;
        });

        render();
    });

    document.getElementById('selEmptyCat').addEventListener('click', function () {
        var count = 0;

        rows.forEach(function (r) {
            r.sel = false;
        });

        visibleRows().forEach(function (r) {
            if (!r.skip && !r.category_id) {
                r.sel = true;
                count++;
            }
        });

        render();
        toast(count + ' baris belum berkategori dipilih');
    });

    document.getElementById('selAll').addEventListener('change', function () {
        var checked = this.checked;

        visibleRows().forEach(function (r) {
            r.sel = checked;
        });

        render();
    });

    /* ---------- filter & pencarian ---------- */

    document.getElementById('impChips').addEventListener('click', function (e) {
        var chip = e.target.closest('.imp-chip');

        if (!chip) {
            return;
        }

        state.filter = chip.dataset.filter;

        document.querySelectorAll('.imp-chip').forEach(function (c) {
            c.classList.toggle('is-active', c === chip);
        });

        render();
    });

    var searchTimer = null;

    document.getElementById('impSearch').addEventListener('input', function () {
        var value = this.value;

        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            state.q = value.trim().toLowerCase();
            render();
        }, 150);
    });

    /* ---------- edit per baris (delegasi event) ---------- */

    tbody.addEventListener('change', function (e) {
        var advanced = e.target.closest('tr[data-advanced-id]');

        if (advanced) {
            var advancedRow = byId[advanced.dataset.advancedId];
            var target = e.target;
            var index = parseInt(target.dataset.index || '-1', 10);

            if (target.classList.contains('js-destination')) {
                advancedRow.destination_wallet_id = target.value ? parseInt(target.value, 10) : null;
            } else if (target.classList.contains('js-transfer-from')) {
                advancedRow.transfer_from_owner = target.value;
            } else if (target.classList.contains('js-transfer-to')) {
                advancedRow.transfer_to_owner = target.value;
            } else if (target.classList.contains('js-allocation-user') && index >= 0) {
                advancedRow.allocations[index].user_id = target.value;
            } else if (target.classList.contains('js-debt-toggle')) {
                advancedRow.debt = target.checked
                    ? { mode: 'internal', arah: advancedRow.type === 'expense' ? 'piutang' : 'hutang' }
                    : null;
            } else if (target.classList.contains('js-debt-mode')) {
                advancedRow.debt.mode = target.value;
                advancedRow.debt.debitur = null;
                advancedRow.debt.kreditur = null;
                advancedRow.debt.family_user_id = null;
                advancedRow.debt.pihak_nama = '';
                advancedRow.debt.external_relation = 'family_borrows';
            } else if (target.classList.contains('js-debt-relation')) {
                advancedRow.debt.external_relation = target.value;
            } else if (target.classList.contains('js-debt-family')) {
                advancedRow.debt.family_user_id = target.value;
            } else if (target.classList.contains('js-debt-debitur')) {
                advancedRow.debt.debitur = target.value;
            } else if (target.classList.contains('js-debt-kreditur')) {
                advancedRow.debt.kreditur = target.value;
            } else if (target.classList.contains('js-debt-due')) {
                advancedRow.debt.due_date = target.value;
            }

            markDirty();
            render();
            return;
        }

        var tr = e.target.closest('tr');

        if (!tr) {
            return;
        }

        var r = byId[tr.dataset.id];
        var cls = e.target.classList;

        if (cls.contains('js-sel')) {
            r.sel = e.target.checked;
            updateSelection();
            return;
        }

        if (cls.contains('js-type')) {
            r.type = e.target.value;
            r.allocations = [];
            r.debt = null;
            r.destination_wallet_id = null;
            r.transfer_from_owner = '';
            r.transfer_to_owner = '';
            r.debt = null;
            if (r.type === 'income' || r.type === 'expense') {
                r.allocations = r.owner_id ? [{ user_id: r.owner_id, amount: r.amount }] : [];
            } else {
                r.allocations = [];
            }

            if (r.category_id && catById[r.category_id] && catById[r.category_id].type !== r.type) {
                r.category_id = null;
            }

            r.sug = false;
        } else if (cls.contains('js-wallet')) {
            r.wallet_id = e.target.value ? parseInt(e.target.value, 10) : null;
        } else if (cls.contains('js-cat')) {
            r.category_id = e.target.value ? parseInt(e.target.value, 10) : null;
            r.sug = false;
        } else if (cls.contains('js-owner')) {
            r.owner_id = e.target.value ? parseInt(e.target.value, 10) : null;
            if (r.allocations.length <= 1) {
                r.allocations = r.owner_id ? [{ user_id: r.owner_id, amount: r.amount }] : [];
            }
        } else {
            return;
        }

        markDirty();
        refreshRow(r.id);
    });

    tbody.addEventListener('input', function (e) {
        var advanced = e.target.closest('tr[data-advanced-id]');

        if (advanced) {
            var advancedRow = byId[advanced.dataset.advancedId];
            var index = parseInt(e.target.dataset.index || '-1', 10);

            if (e.target.classList.contains('js-allocation-amount') && index >= 0) {
                advancedRow.allocations[index].amount = Number(e.target.value || 0);
            } else if (e.target.classList.contains('js-debt-party')) {
                advancedRow.debt.pihak_nama = e.target.value;
            } else if (e.target.classList.contains('js-debt-description')) {
                advancedRow.debt.deskripsi = e.target.value;
            } else {
                return;
            }

            markDirty();
            return;
        }

        if (!e.target.classList.contains('js-notes')) {
            return;
        }

        var tr = e.target.closest('tr');

        byId[tr.dataset.id].notes = e.target.value;
        markDirty();
    });

    tbody.addEventListener('click', function (e) {
        var addAllocation = e.target.closest('.js-allocation-add');
        var removeAllocation = e.target.closest('.js-allocation-remove');

        if (addAllocation || removeAllocation) {
            var advanced = e.target.closest('tr[data-advanced-id]');
            var advancedRow = byId[advanced.dataset.advancedId];

            if (addAllocation) {
                advancedRow.allocations.push({ user_id: '', amount: 0 });
            } else {
                advancedRow.allocations.splice(parseInt(removeAllocation.dataset.index, 10), 1);
            }

            markDirty();
            render();
            return;
        }

        var detailButton = e.target.closest('.js-advanced');

        if (detailButton) {
            var detailRow = byId[detailButton.closest('tr[data-id]').dataset.id];
            detailRow.expanded = !detailRow.expanded;
            render();
            return;
        }

        var btn = e.target.closest('.js-skip');

        if (!btn) {
            return;
        }

        var r = byId[btn.closest('tr').dataset.id];

        r.skip = !r.skip;
        markDirty();
        refreshRow(r.id);
    });

    function buildDebtPayload(r) {
        var debt = Object.assign({}, r.debt);

        if (r.type === 'wallet_transfer' || r.type === 'ownership_transfer') {
            debt.debitur = Number(r.transfer_to_owner || 0);
            debt.kreditur = Number(r.transfer_from_owner || 0);
            debt.arah = 'hutang';
        } else if (debt.mode === 'external') {
            debt.debitur = debt.external_relation === 'family_borrows' ? Number(debt.family_user_id || 0) : null;
            debt.kreditur = debt.external_relation === 'family_lends' ? Number(debt.family_user_id || 0) : null;
            debt.arah = r.type === 'expense' ? 'piutang' : 'hutang';
        } else {
            debt.arah = r.type === 'expense' ? 'piutang' : 'hutang';
        }

        return debt;
    }

    /* ---------- simpan ---------- */

    document.getElementById('confirmForm').addEventListener('submit', function (e) {
        var submit = document.getElementById('impSubmit');
        var todo = parseInt(submit.dataset.todo || '0', 10);
        var go = parseInt(submit.dataset.go || '0', 10);

        if (go === 0) {
            e.preventDefault();
            toast('Tidak ada baris yang akan diimpor.');
            return;
        }

        if (todo > 0) {
            e.preventDefault();

            state.filter = 'todo';
            state.q = '';
            document.getElementById('impSearch').value = '';

            document.querySelectorAll('.imp-chip').forEach(function (c) {
                c.classList.toggle('is-active', c.dataset.filter === 'todo');
            });

            render();
            toast(todo + ' baris belum lengkap. Periksa detail transaksi, alokasi, wallet, kategori, atau hutang/piutang.');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        var payload = rows.map(function (r) {
            return {
                id: r.id,
                src: r.src,
                date: r.date,
                notes: r.notes,
                amount: r.amount,
                type: r.type,
                wallet_id: r.wallet_id,
                destination_wallet_id: r.destination_wallet_id || null,
                category_id: r.category_id,
                owner_id: r.owner_id,
                                allocations: r.type === 'wallet_transfer' || r.type === 'ownership_transfer'
                    ? [
                        { user_id: r.transfer_from_owner, direction: 'debit', amount: r.amount },
                        { user_id: r.transfer_to_owner, direction: 'credit', amount: r.amount }
                    ]
                    : (r.allocations || []).map(function (allocation) {
                        return {
                            user_id: allocation.user_id,
                            direction: r.type === 'income' ? 'credit' : 'debit',
                            amount: Number(allocation.amount || 0),
                            notes: allocation.notes || null
                        };
                    }),
                debt: r.debt ? buildDebtPayload(r) : null,
                skip: !!r.skip
            };
        });

        document.getElementById('payload').value = JSON.stringify(payload);

        dirty = false;
        submit.disabled = true;
        document.getElementById('impSubmitLabel').textContent = 'Mengimpor ' + go + ' transaksi… jangan tutup halaman';
    });

    window.addEventListener('beforeunload', function (e) {
        if (dirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    buildBulk();
    render();

})();
</script>
@endsection