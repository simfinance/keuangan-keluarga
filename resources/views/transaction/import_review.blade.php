<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Transaksi - Periksa Data</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root
        {
            --bg: #0a1120;
            --side: #0e1728;
            --card: #121d31;
            --field: #0b1424;
            --ink: #e8eef8;
            --mute: #93a4bd;
            --line: rgba(148, 163, 184, .16);
            --line-strong: rgba(148, 163, 184, .28);
            --brand: #38bdf8;
            --on-brand: #04121f;
            --ok: #34d399;
            --warn: #fbbf24;
            --bad: #fb7185;
            color-scheme: dark;
        }

        *
        {
            box-sizing: border-box;
        }

        body
        {
            margin: 0;
            color: var(--ink);
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 13px;
            line-height: 1.45;
        }

        .imp-app
        {
            display: grid;
            grid-template-columns: 256px minmax(0, 1fr);
            height: 100vh;
            height: 100dvh;
        }

        .imp-side
        {
            display: flex;
            flex-direction: column;
            gap: 12px;
            overflow-y: auto;
            padding: 14px;
            background: var(--side);
            border-right: 1px solid var(--line);
        }

        .imp-main
        {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
        }

        .imp-bar
        {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
        }

        .imp-list
        {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 12px 14px 24px;
        }

        h1
        {
            margin: 0;
            font-size: 16px;
        }

        a,
        button,
        input,
        select
        {
            font: inherit;
        }

        .imp-back,
        .imp-btn
        {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 12px;
            color: var(--ink);
            background: var(--card);
            border: 1px solid var(--line-strong);
            border-radius: 9px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .imp-back:hover,
        .imp-btn:hover
        {
            color: var(--brand);
            border-color: var(--brand);
        }

        input[type="search"],
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select
        {
            width: 100%;
            min-height: 36px;
            padding: 0 9px;
            color: var(--ink);
            background-color: var(--field);
            border: 1px solid var(--line-strong);
            border-radius: 9px;
        }

        input[type="checkbox"]
        {
            width: 19px;
            height: 19px;
            margin: 0;
            accent-color: var(--brand);
        }

        input:focus,
        select:focus,
        button:focus-visible,
        a:focus-visible
        {
            outline: 3px solid rgba(56, 189, 248, .4);
        }

        select.is-empty
        {
            background-color: rgba(251, 191, 36, .10);
            border-color: rgba(251, 191, 36, .65);
        }

        select.is-suggested
        {
            background-color: rgba(56, 189, 248, .10);
            border-color: var(--brand);
        }

        .imp-card
        {
            padding: 10px 12px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
        }

        .imp-muted
        {
            color: var(--mute);
            font-size: 11.5px;
        }

        .imp-progress
        {
            height: 6px;
            margin-top: 7px;
            overflow: hidden;
            background: var(--field);
            border-radius: 99px;
        }

        .imp-progress i
        {
            display: block;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, #38bdf8, #34d399);
            transition: width .4s;
        }

        .imp-totals div
        {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-variant-numeric: tabular-nums;
        }

        .imp-chips
        {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .imp-chip
        {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            min-height: 34px;
            padding: 0 11px;
            color: var(--mute);
            background: transparent;
            border: 1px solid transparent;
            border-radius: 9px;
            cursor: pointer;
        }

        .imp-chip.is-active
        {
            color: var(--brand);
            background: rgba(56, 189, 248, .12);
            border-color: rgba(56, 189, 248, .45);
        }

        .imp-bulk
        {
            display: none;
            flex-direction: column;
            gap: 7px;
            padding: 11px;
            background: rgba(56, 189, 248, .08);
            border: 1px solid rgba(56, 189, 248, .35);
            border-radius: 12px;
        }

        .imp-bulk.is-active
        {
            display: flex;
        }

        .imp-bulk-buttons
        {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .imp-finish
        {
            margin-top: auto;
        }

        .imp-submit
        {
            width: 100%;
            min-height: 44px;
            margin-top: 7px;
            color: var(--on-brand);
            background: linear-gradient(135deg, #38bdf8, #34d399);
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .imp-submit:disabled
        {
            opacity: .65;
            cursor: wait;
        }

        #impSearch
        {
            flex: 1;
            width: auto;
            min-width: 170px;
        }

        .imp-view
        {
            display: flex;
        }

        .imp-view button
        {
            border-radius: 0;
        }

        .imp-view button:first-child
        {
            border-radius: 9px 0 0 9px;
        }

        .imp-view button:last-child
        {
            border-radius: 0 9px 9px 0;
        }

        .imp-view button.is-active
        {
            color: var(--on-brand);
            background: var(--brand);
            border-color: var(--brand);
        }

        #impToast
        {
            display: none;
            flex-basis: 100%;
            color: var(--brand);
        }

        #impToast.is-show
        {
            display: block;
        }

        .imp-selectall
        {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 8px 13px;
            color: var(--mute);
        }

        .imp-row
        {
            display: grid;
            grid-template-columns: 20px minmax(0, 1fr);
            gap: 10px;
            margin-bottom: 7px;
            padding: 9px 11px;
            background: var(--card);
            border: 1px solid var(--line);
            border-left: 3px solid var(--ok);
            border-radius: 11px;
        }

        .imp-row > div:first-child
        {
            padding-top: 8px;
        }

        .imp-row.is-todo
        {
            border-left-color: var(--warn);
        }

        .imp-row.has-error
        {
            border-left-color: var(--bad);
        }

        .imp-row.is-skipped
        {
            opacity: .65;
            border-left-color: #64748b;
        }

        .imp-row.is-skipped .imp-fields
        {
            display: none;
        }

        .imp-row-top
        {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 6px;
        }

        .imp-meta
        {
            flex: none;
            width: 82px;
            color: var(--mute);
            font-size: 11px;
        }

        .imp-meta b
        {
            display: block;
            color: var(--ink);
            font-size: 12px;
        }

        .imp-notes-wrap
        {
            flex: 1;
            min-width: 0;
        }

        .imp-amt
        {
            flex: none;
            min-width: 108px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            text-align: right;
        }

        .is-in
        {
            color: var(--ok);
        }

        .is-out
        {
            color: var(--bad);
        }

        .imp-fields
        {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
            gap: 6px;
        }

        label
        {
            display: block;
            color: var(--mute);
            font-size: 11px;
        }

        .imp-fields label > span,
        .imp-fields label
        {
            min-width: 0;
        }

        .imp-row-foot
        {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-top: 7px;
        }

        .imp-row-foot .imp-btn
        {
            min-height: 32px;
            font-size: 12px;
        }

        .imp-status
        {
            flex: 1;
            min-width: 160px;
            color: var(--ok);
            font-size: 11.5px;
        }

        .is-todo .imp-status
        {
            color: var(--warn);
        }

        .imp-tag
        {
            display: inline-block;
            padding: 0 6px;
            color: #fcd34d;
            background: rgba(251, 191, 36, .14);
            border-radius: 99px;
            font-size: 10px;
        }

        .imp-error
        {
            margin-top: 3px;
            color: var(--bad);
            font-size: 11.5px;
        }

        .imp-extra,
        .imp-advanced-panel
        {
            margin-top: 8px;
            padding: 10px;
            background: var(--field);
            border: 1px dashed var(--line-strong);
            border-radius: 10px;
        }

        .imp-extra,
        .imp-debt-settings
        {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 7px;
        }

        .imp-debt-settings
        {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid var(--line);
        }

        .imp-debt-check
        {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .imp-allocation-item
        {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 130px auto;
            gap: 7px;
            margin: 6px 0;
        }

        .imp-field-help
        {
            display: block;
            margin-top: 5px;
            color: var(--mute);
            font-size: 11.5px;
        }

        .imp-group
        {
            margin-bottom: 8px;
            padding: 11px 12px;
            background: var(--card);
            border: 1px solid var(--line);
            border-left: 3px solid var(--ok);
            border-radius: 11px;
        }

        .imp-group.is-todo
        {
            border-left-color: var(--warn);
        }

        .imp-group-top
        {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
        }

        .imp-group-top strong
        {
            flex: 1;
            min-width: 140px;
            overflow-wrap: anywhere;
        }

        .imp-alert
        {
            margin-bottom: 10px;
            padding: 10px 13px;
            border: 1px solid;
            border-radius: 11px;
        }

        .imp-alert.is-success
        {
            color: var(--ok);
            border-color: rgba(52, 211, 153, .35);
        }

        .imp-alert.is-error
        {
            color: var(--bad);
            border-color: rgba(251, 113, 133, .35);
        }

        .imp-duplicate-notice
        {
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            padding: 9px 12px;
            color: #fcd34d;
            border: 1px solid rgba(251, 191, 36, .3);
            border-radius: 11px;
        }

        .imp-empty
        {
            padding: 30px;
            color: var(--mute);
            border: 1px dashed var(--line-strong);
            border-radius: 11px;
            text-align: center;
        }

        .imp-skipped
        {
            margin-top: 12px;
        }

        .imp-scroll
        {
            overflow-x: auto;
        }

        .imp-preview
        {
            width: 100%;
        }

        .imp-preview th,
        .imp-preview td
        {
            padding: 5px 7px;
            border-bottom: 1px solid var(--line);
            text-align: left;
        }

        @media (max-width: 699px)
        {
            .imp-app
            {
                display: block;
                height: auto;
            }

            .imp-list
            {
                overflow: visible;
            }

            .imp-row-top
            {
                flex-wrap: wrap;
            }

            .imp-notes-wrap
            {
                flex-basis: 100%;
                order: 3;
            }

            .imp-amt
            {
                margin-left: auto;
            }
        }
    </style>
</head>
<body>

<div class="imp-app">

    <aside class="imp-side">
        <div>
            <a href="{{ route('transaction.import') }}" class="imp-back">← Kembali</a>
        </div>
        <div>
            <div class="imp-muted">Impor · langkah 3 dari 3</div>
            <h1>Periksa &amp; Lengkapi</h1>
        </div>
        <div class="imp-card">
            <b id="impReadyText">0 dari 0 siap</b>
            <div class="imp-progress">
                <i id="impProgress"></i>
            </div>
        </div>
        <div class="imp-chips" id="impChips">
            <button type="button" class="imp-chip is-active" data-filter="all">Semua <b id="cAll">0</b></button>
            <button type="button" class="imp-chip" data-filter="todo">Perlu dilengkapi <b id="cTodo">0</b></button>
            <button type="button" class="imp-chip" data-filter="ok">Siap <b id="cOk">0</b></button>
            <button type="button" class="imp-chip" data-filter="dup">Kemungkinan duplikat <b id="cDup">0</b></button>
            <button type="button" class="imp-chip" data-filter="skip">Dilewati <b id="cSkip">0</b></button>
        </div>
        <div class="imp-bulk" id="impBulk">
            <b><span id="selCount">0</span> baris dipilih</b>
            <select id="bulkCat" aria-label="Kategori massal"></select>
            <select id="bulkType" aria-label="Jenis massal">
                <option value="">Jenis…</option>
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
                <option value="wallet_transfer">Pindah wallet</option>
                <option value="ownership_transfer">Alih kepemilikan</option>
            </select>
            <select id="bulkWallet" aria-label="Wallet massal"></select>
            <select id="bulkOwner" aria-label="Pemilik massal"></select>
            <div class="imp-bulk-buttons">
                <button type="button" class="imp-btn" id="bulkSkip">Lewati</button>
                <button type="button" class="imp-btn" id="bulkInclude">Sertakan</button>
                <button type="button" class="imp-btn" id="bulkClear">Batal pilih</button>
            </div>
        </div>
        <div class="imp-card imp-totals">
            <div>
                <span class="imp-muted">Pemasukan</span>
                <b class="is-in" id="impTotalIn">Rp 0</b>
            </div>
            <div>
                <span class="imp-muted">Pengeluaran</span>
                <b class="is-out" id="impTotalOut">Rp 0</b>
            </div>
            <div>
                <span class="imp-muted">Selisih</span>
                <b id="impTotalNet">Rp 0</b>
            </div>
        </div>
        <form method="POST" action="{{ route('transaction.import.confirm') }}" id="confirmForm" class="imp-finish">
            @csrf
            <input type="hidden" name="payload" id="payload">
            <div class="imp-muted" id="impDockText"></div>
            <button type="submit" class="imp-submit" id="impSubmit">
                <span id="impSubmitLabel">Impor transaksi</span>
                <span>→</span>
            </button>
        </form>
    </aside>

    <main class="imp-main">
        <div class="imp-bar">
            <div class="imp-view" id="impView">
                <button type="button" class="imp-btn is-active" data-view="group">Per kelompok</button>
                <button type="button" class="imp-btn" data-view="row">Per baris</button>
            </div>
            <input type="search" id="impSearch" placeholder="Cari keterangan, nominal, atau tanggal…">
            <button type="button" class="imp-btn" id="impNext">Lengkapi berikutnya ↓</button>
            <button type="button" class="imp-btn" id="selEmptyCat">Pilih tanpa kategori</button>
            <div id="impToast" role="status"></div>
        </div>
        <div class="imp-list" id="impList">
            @if(!empty($flash['imported']))
                <div class="imp-alert is-success">
                    ✓ {{ $flash['imported'] }} transaksi berhasil diimpor.
                </div>
            @endif

            @if(!empty($flash['rolled_back']))
                <div class="imp-alert is-error" role="alert" aria-live="assertive">
                    <strong>Import dibatalkan. Tidak ada transaksi yang disimpan.</strong>
                    <div>{{ $flash['failed'] }} baris menyebabkan proses gagal. Periksa rincian kesalahan berikut, perbaiki, lalu impor kembali.</div>
                    @if(!empty($flash['messages']))
                        <ul>
                            @foreach($flash['messages'] as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            @if(!empty($flash['failed']) && empty($flash['rolled_back']))
                <div class="imp-alert is-error" role="alert" aria-live="assertive">
                    {{ $flash['failed'] }} baris gagal disimpan. Periksa pesan kesalahan pada masing-masing baris.
                </div>
            @endif

            @if($errors->any())
                <div class="imp-alert is-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="imp-duplicate-notice" id="impDuplicateNotice" role="status" aria-live="polite" style="display: none;">
                <strong>Ada kemungkinan transaksi duplikat.</strong>
                <span id="impDuplicateNoticeText"></span>
                <span>Transaksi tetap dapat diimpor.</span>
                <button type="button" class="imp-btn" id="impSkipDup">Lewati semua duplikat</button>
            </div>

            <label class="imp-selectall" id="impSelectAll">
                <input type="checkbox" id="selAll">
                Pilih semua yang tampil
            </label>
            <div id="impGroups"></div>
            <div id="impBody"></div>
            <div class="imp-empty" id="impEmpty" style="display: none;">Tidak ada baris yang cocok.</div>
            <p class="imp-muted">Kategori berkotak biru disarankan otomatis. Transaksi diproses urut tanggal, dan saldo tetap divalidasi.</p>
            {{-- BARIS TIDAK TERBACA --}}
            @if($skippedCount > 0)
                <details class="imp-skipped">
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

        </div>
    </main>

</div>

<script>
(function () {

    var D = @json($payload);

    var rows = D.rows;
    var byId = {};
    var catById = {};
    var catsByType = { income: [], expense: [], wallet_transfer: [], ownership_transfer: [] };
    var state = { filter: 'all', q: '', view: 'group' };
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

    function missing(r)
    {
        var list = [];
        var transfer = r.type === 'wallet_transfer' || r.type === 'ownership_transfer';

        if (!r.wallet_id) { list.push('wallet'); }
        if (!r.category_id) { list.push('kategori'); }

        if (r.type === 'wallet_transfer' && (!r.destination_wallet_id || String(r.destination_wallet_id) === String(r.wallet_id)))
        {
            list.push('wallet tujuan (harus berbeda)');
        }

        if (transfer)
        {
            if (!r.transfer_from_owner || !r.transfer_to_owner || String(r.transfer_from_owner) === String(r.transfer_to_owner))
            {
                list.push('pemilik sumber dan tujuan (harus berbeda)');
            }
        }
        else
        {
            var total = r.allocations.reduce(function (sum, a) { return sum + Number(a.amount || 0); }, 0);

            if (!r.allocations.length || r.allocations.some(function (a) { return !a.user_id || Number(a.amount || 0) <= 0; }))
            {
                list.push('pemilik dana');
            }
            else if (total !== Number(r.amount))
            {
                list.push('total alokasi harus ' + money(r.amount));
            }
        }

        if (!list.length && incomplete(r))
        {
            list.push('data hutang/piutang');
        }

        return list;
    }

    function similarRows(r)
    {
        var key = String(r.notes || '').trim().toLowerCase();

        if (!key || r.skip || (r.type !== 'income' && r.type !== 'expense'))
        {
            return [];
        }

        return rows.filter(function (x)
        {
            return x !== r && !x.skip && x.type === r.type &&
                String(x.notes || '').trim().toLowerCase() === key &&
                ((r.wallet_id && !x.wallet_id) || (r.category_id && !x.category_id) || (r.owner_id && !x.owner_id));
        });
    }

    function field(label, cls, list, selected, placeholder, empty)
    {
        return '<label>' + label + '<select class="' + cls + (empty ? ' is-empty' : '') + '">' +
            options(list, selected, placeholder) + '</select></label>';
    }

    function typeField(r)
    {
        var html = '<label>Jenis<select class="js-type">';

        [['income', 'Pemasukan'], ['expense', 'Pengeluaran'], ['wallet_transfer', 'Pindah wallet'], ['ownership_transfer', 'Alih kepemilikan']].forEach(function (t)
        {
            html += '<option value="' + t[0] + '"' + (r.type === t[0] ? ' selected' : '') + '>' + t[1] + '</option>';
        });

        return html + '</select></label>';
    }

    function transferHtml(r)
    {
        var html = '<div class="imp-extra" data-advanced-id="' + r.id + '">';

        if (r.type === 'wallet_transfer')
        {
            html += field('Wallet tujuan', 'js-destination', D.wallets, r.destination_wallet_id, 'Pilih wallet tujuan',
                !r.destination_wallet_id || String(r.destination_wallet_id) === String(r.wallet_id));
        }

        return html +
            field('Pemilik sumber', 'js-transfer-from', D.users, r.transfer_from_owner, 'Pilih pemilik sumber', !r.transfer_from_owner) +
            field('Pemilik tujuan', 'js-transfer-to', D.users, r.transfer_to_owner, 'Pilih pemilik tujuan', !r.transfer_to_owner) +
            '</div>';
    }

    function rowHtml(r)
    {
        var cls = ['imp-row'];
        var transfer = r.type === 'wallet_transfer' || r.type === 'ownership_transfer';
        var lacks = r.skip ? [] : missing(r);
        var similar = similarRows(r).length;
        var cats = catsByType[r.type] || [];
        var catCls = 'js-cat' + (!r.category_id ? ' is-empty' : '') + (r.sug ? ' is-suggested' : '');
        var owner = '';

        if (r.skip)
        {
            cls.push('is-skipped');
        }
        else if (incomplete(r))
        {
            cls.push('is-todo');
        }

        if (r.error)
        {
            cls.push('has-error');
        }

        if (!transfer)
        {
            owner = r.allocations.length > 1
                ? '<label>Pemilik dana<button type="button" class="imp-btn js-advanced" style="width: 100%; margin-top: 3px">Dibagi ' + r.allocations.length + ' pemilik</button></label>'
                : field('Pemilik dana', 'js-owner', D.users, r.owner_id, 'Pilih pemilik', !r.owner_id);
        }

        return '<article class="' + cls.join(' ') + '" data-id="' + r.id + '">' +
            '<div><input type="checkbox" class="js-sel" aria-label="Pilih baris ' + r.src + '"' + (r.sel ? ' checked' : '') + '></div>' +
            '<div class="imp-row-main">' +
                '<div class="imp-row-top">' +
                    '<div class="imp-meta">Baris ' + r.src + '<b>' + fmtDate(r.date) + '</b>' + (r.dup ? '<span class="imp-tag">Duplikat?</span>' : '') + '</div>' +
                    '<div class="imp-notes-wrap"><input type="text" class="js-notes" maxlength="1000" aria-label="Keterangan" value="' + esc(r.notes) + '">' +
                        (r.error ? '<div class="imp-error">' + esc(r.error) + '</div>' : '') + '</div>' +
                    '<div class="imp-amt ' + (r.type === 'income' ? 'is-in' : 'is-out') + '">' + (r.type === 'income' ? '+ ' : '− ') + money(r.amount) + '</div>' +
                '</div>' +
                '<div class="imp-fields">' +
                    typeField(r) +
                    field(r.type === 'wallet_transfer' ? 'Wallet sumber' : 'Wallet', 'js-wallet', D.wallets, r.wallet_id, 'Pilih wallet', !r.wallet_id) +
                    '<label>Kategori<select class="' + catCls + '">' + options(cats, r.category_id, 'Pilih kategori') + '</select></label>' +
                    owner +
                '</div>' +
                (transfer && !r.skip ? transferHtml(r) : '') +
                '<div class="imp-row-foot">' +
                    '<span class="imp-status">' + (r.skip ? 'Dilewati, tidak akan diimpor' : (lacks.length ? 'Belum lengkap: ' + lacks.join(', ') : '✓ Siap diimpor')) + '</span>' +
                    (similar ? '<button type="button" class="imp-btn js-similar">Isi ' + similar + ' baris serupa</button>' : '') +
                    (r.skip ? '' : '<button type="button" class="imp-btn js-advanced">' + (r.expanded ? 'Tutup detail' : (transfer ? 'Hutang/piutang' : 'Bagi dana & hutang')) + '</button>') +
                    '<button type="button" class="imp-btn js-skip">' + (r.skip ? 'Sertakan' : 'Lewati') + '</button>' +
                '</div>' +
                (r.expanded && !r.skip ? advancedHtml(r) : '') +
            '</div>' +
        '</article>';
    }

    function advancedHtml(r) {
        var html = '<div class="imp-advanced-panel" data-advanced-id="' + r.id + '">';

        if (r.type === 'income' || r.type === 'expense') {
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

        html += '<div class="imp-debt-settings"><label class="imp-debt-check"><input type="checkbox" class="js-debt-toggle"' +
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
                html += '<label>Orang yang berutang<select class="js-debt-debitur">' +
                    options(D.users, r.debt.debitur, 'Pilih orang yang berutang') + '</select></label>' +
                    '<label>Orang yang memberi pinjaman<select class="js-debt-kreditur">' +
                    options(D.users, r.debt.kreditur, 'Pilih orang yang memberi pinjaman') + '</select></label>';
            } else {
                html += '<span class="imp-field-help">Yang berhutang mengikuti pemilik tujuan, dan yang dihutangi mengikuti pemilik sumber.</span>';
            }

            html += '<label>Jatuh tempo<input type="date" class="js-debt-due" value="' + esc(r.debt.due_date || '') + '"></label>' +
                '<label>Keterangan<input type="text" maxlength="255" class="js-debt-description" value="' + esc(r.debt.deskripsi || '') + '"></label>';
        }

        html += '</div></div>';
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

        var active = document.activeElement;
        var focusKey = null;

        if (active && tbody.contains(active) && active.className)
        {
            focusKey = '.imp-row[data-id="' + active.closest('.imp-row').dataset.id + '"] .' +
                active.className.split(' ')[0] +
                (active.dataset.index ? '[data-index="' + active.dataset.index + '"]' : '');
        }

        var grouped = state.view === 'group';

        tbody.innerHTML = grouped ? '' : list.map(rowHtml).join('');
        groupBox.innerHTML = grouped ? groupsOf(list).map(groupHtml).join('') : '';
        document.getElementById('impSelectAll').style.display = grouped ? 'none' : 'flex';

        if (focusKey && tbody.querySelector(focusKey))
        {
            tbody.querySelector(focusKey).focus({ preventScroll: true });
        }
        emptyBox.style.display = list.length ? 'none' : 'block';

        document.getElementById('selAll').checked = list.length > 0 && list.every(function (r) {
            return r.sel;
        });

        updateStats();
        updateSelection();
    }

    /* ---------- tampilan per kelompok ---------- */

    var groupBox = document.getElementById('impGroups');
    var groups = [];

    function groupsOf(list)
    {
        var map = {};

        groups = [];

        list.forEach(function (r)
        {
            var key = r.type + '|' + String(r.notes || '').trim().toLowerCase() + '|' + (r.skip ? 1 : 0);

            if (!map[key])
            {
                map[key] = [];
                groups.push(map[key]);
            }

            map[key].push(r);
        });

        return groups.slice().sort(function (a, b) { return b.length - a.length; });
    }

    function common(items, key)
    {
        return items.every(function (r) { return r[key] === items[0][key]; }) ? items[0][key] : null;
    }

    function groupSelect(label, key, list, items)
    {
        var value = common(items, key);
        var empty = items.some(function (r) { return !r[key]; });
        var mixed = items.some(function (r) { return r[key] !== items[0][key]; });

        return '<label>' + label + '<select data-key="' + key + '" class="' + (empty ? 'is-empty' : '') + '">' +
            options(list, value, mixed ? 'Berbeda-beda' : 'Pilih ' + label.toLowerCase()) + '</select></label>';
    }

    function groupHtml(items)
    {
        var first = items[0];
        var income = first.type === 'income';
        var simple = income || first.type === 'expense';
        var names = { income: 'Pemasukan', expense: 'Pengeluaran', wallet_transfer: 'Pindah wallet', ownership_transfer: 'Alih kepemilikan' };
        var todo = first.skip ? 0 : items.filter(incomplete).length;
        var total = items.reduce(function (sum, r) { return sum + Number(r.amount); }, 0);
        var split = items.some(function (r) { return r.allocations.length > 1; });

        return '<article class="imp-group' + (todo ? ' is-todo' : '') + '" data-group="' + groups.indexOf(items) + '">' +
            '<div class="imp-group-top">' +
                '<strong>' + esc(first.notes || '(tanpa keterangan)') + '</strong>' +
                '<span class="imp-muted">' + names[first.type] + ' · ' + items.length + ' transaksi' + (todo ? ' · ' + todo + ' belum lengkap' : '') + (first.skip ? ' · dilewati' : '') + '</span>' +
                '<b class="' + (income ? 'is-in' : 'is-out') + '">' + money(total) + '</b>' +
                '<button type="button" class="imp-btn" data-open>Lihat baris</button>' +
            '</div>' +
            (first.skip ? '' : '<div class="imp-fields">' +
                groupSelect('Kategori', 'category_id', catsByType[first.type] || [], items) +
                groupSelect('Wallet', 'wallet_id', D.wallets, items) +
                (simple && !split ? groupSelect('Pemilik dana', 'owner_id', D.users, items) : '') +
            '</div>') +
        '</article>';
    }

    function setView(name)
    {
        state.view = name;

        document.querySelectorAll('#impView button').forEach(function (b)
        {
            b.classList.toggle('is-active', b.dataset.view === name);
        });

        render();
    }

    groupBox.addEventListener('change', function (e)
    {
        var key = e.target.dataset.key;
        var value = parseInt(e.target.value, 10);

        if (!key || !value)
        {
            return;
        }

        var index = e.target.closest('.imp-group').dataset.group;
        var items = groups[index];

        items.forEach(function (r)
        {
            r[key] = value;

            if (key === 'category_id')
            {
                r.sug = false;
            }

            if (key === 'owner_id' && r.allocations.length <= 1)
            {
                r.allocations = [{ user_id: value, amount: r.amount }];
            }
        });

        markDirty();
        render();
        toast('Diterapkan ke ' + items.length + ' transaksi.');
    });

    groupBox.addEventListener('click', function (e)
    {
        if (!e.target.closest('[data-open]'))
        {
            return;
        }

        var items = groups[e.target.closest('.imp-group').dataset.group];

        state.q = String(items[0].notes || '').trim().toLowerCase();
        document.getElementById('impSearch').value = items[0].notes || '';
        setView('row');
    });

    document.getElementById('impView').addEventListener('click', function (e)
    {
        var button = e.target.closest('button');

        if (button)
        {
            setView(button.dataset.view);
        }
    });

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

        var totalIn = 0;
        var totalOut = 0;

        rows.forEach(function (r)
        {
            if (!r.skip && r.type === 'income') { totalIn += Number(r.amount); }
            if (!r.skip && r.type === 'expense') { totalOut += Number(r.amount); }
        });

        document.getElementById('impTotalIn').textContent = money(totalIn);
        document.getElementById('impTotalOut').textContent = money(totalOut);
        document.getElementById('impTotalNet').textContent = (totalIn < totalOut ? '− ' : '') + money(Math.abs(totalIn - totalOut));
        document.getElementById('impReadyText').textContent = ok + ' dari ' + go + ' siap';
        document.getElementById('impProgress').style.width = (go ? Math.round(ok / go * 100) : 0) + '%';
        document.getElementById('impDockText').textContent = todo ? todo + ' baris masih perlu dilengkapi' : (go ? 'Semua baris siap diimpor' : '');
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
        setView('row');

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
        var advanced = e.target.closest('[data-advanced-id]');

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
            setTimeout(render, 0);
            return;
        }

        var tr = e.target.closest('.imp-row');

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

        if (cls.contains('js-cat') && r.category_id)
        {
            focusNextCategory(r);
        }
    });

    function focusNextCategory(current)
    {
        var next = rows.slice(rows.indexOf(current) + 1).find(function (r) { return !r.skip && !r.category_id; });
        var field = next && tbody.querySelector('.imp-row[data-id="' + next.id + '"] .js-cat');

        if (field)
        {
            field.focus({ preventScroll: true });
            field.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    tbody.addEventListener('input', function (e) {
        var advanced = e.target.closest('[data-advanced-id]');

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

        var tr = e.target.closest('.imp-row');

        byId[tr.dataset.id].notes = e.target.value;
        markDirty();
    });

    tbody.addEventListener('click', function (e) {
        var addAllocation = e.target.closest('.js-allocation-add');
        var removeAllocation = e.target.closest('.js-allocation-remove');

        if (addAllocation || removeAllocation) {
            var advanced = e.target.closest('[data-advanced-id]');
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

        var similarButton = e.target.closest('.js-similar');

        if (similarButton)
        {
            var source = byId[similarButton.closest('.imp-row').dataset.id];
            var targets = similarRows(source);

            targets.forEach(function (x)
            {
                x.wallet_id = x.wallet_id || source.wallet_id;

                if (!x.category_id && source.category_id)
                {
                    x.category_id = source.category_id;
                    x.sug = false;
                }

                if (!x.owner_id && source.owner_id)
                {
                    x.owner_id = source.owner_id;

                    if (x.allocations.length <= 1)
                    {
                        x.allocations = [{ user_id: x.owner_id, amount: x.amount }];
                    }
                }
            });

            markDirty();
            render();
            toast(targets.length + ' baris serupa diisi. Hanya kolom yang masih kosong.');
            return;
        }

        var detailButton = e.target.closest('.js-advanced');

        if (detailButton) {
            var detailRow = byId[detailButton.closest('.imp-row').dataset.id];
            detailRow.expanded = !detailRow.expanded;
            render();
            return;
        }

        var btn = e.target.closest('.js-skip');

        if (!btn) {
            return;
        }

        var r = byId[btn.closest('.imp-row').dataset.id];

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
            setView('row');
            document.getElementById('impList').scrollTop = 0;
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

    function setFilter(name)
    {
        document.querySelector('.imp-chip[data-filter="' + name + '"]').click();
    }

    document.getElementById('impSkipDup').addEventListener('click', function ()
    {
        var count = 0;

        rows.forEach(function (r)
        {
            if (r.dup && !r.skip)
            {
                r.skip = true;
                count++;
            }
        });

        if (count)
        {
            markDirty();
            render();
        }

        toast(count + ' baris duplikat dilewati');
    });

    var lastNext = null;

    document.getElementById('impNext').addEventListener('click', function ()
    {
        var pending = rows.filter(function (r) { return !r.skip && incomplete(r); });

        if (!pending.length)
        {
            toast('Semua baris sudah lengkap.');
            return;
        }

        var next = pending.find(function (r) { return rows.indexOf(r) > rows.indexOf(lastNext); }) || pending[0];

        lastNext = next;

        if (state.view !== 'row')
        {
            setView('row');
        }

        if (visibleRows().indexOf(next) === -1)
        {
            state.q = '';
            document.getElementById('impSearch').value = '';
            setFilter('all');
        }

        var card = tbody.querySelector('.imp-row[data-id="' + next.id + '"]');
        var target = card.querySelector('select.is-empty');

        card.scrollIntoView({ behavior: 'smooth', block: 'center' });

        if (target)
        {
            target.focus({ preventScroll: true });
        }
    });

    buildBulk();
    render();

})();
</script>

</body>
</html>