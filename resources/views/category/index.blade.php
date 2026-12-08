@extends('layouts.dashboard')

@section('title', 'Kategori')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/category.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')

<div class="category-page">

    <div class="category-header">

        <div class="category-header-text">
            <span class="category-eyebrow">
                KELOLA
            </span>

            <h1>
                Kategori
            </h1>

            <p>
                Kelola kategori transaksi keuangan keluarga.
            </p>
        </div>

        <button
            type="button"
            class="category-add-button"
            data-open-category-modal
        >
            <span>+</span>
            <strong>Tambah</strong>
        </button>

    </div>

    @if(session('success'))
        <div class="category-alert success">
            <span class="category-alert-icon">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="category-alert error">
            <span class="category-alert-icon">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="category-alert error">
            <span class="category-alert-icon">!</span>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="category-filter">

        <button
            type="button"
            class="category-filter-button active"
            data-filter="all"
        >
            Semua
        </button>

        <button
            type="button"
            class="category-filter-button"
            data-filter="income"
        >
            Pemasukan
        </button>

        <button
            type="button"
            class="category-filter-button"
            data-filter="expense"
        >
            Pengeluaran
        </button>

        <button
            type="button"
            class="category-filter-button"
            data-filter="ownership_transfer"
        >
            Kepemilikan
        </button>

        <button
            type="button"
            class="category-filter-button"
            data-filter="wallet_transfer"
        >
            Perpindahan Dana
        </button>

    </div>

    <div class="category-list">

        @forelse($categories as $category)

            <div
                class="category-card"
                data-category-type="{{ $category->type }}"
            >

                <div class="category-icon {{ $category->type }}">

                    @if($category->type === 'income')
                        ↑
                    @elseif($category->type === 'expense')
                        ↓
                    @elseif($category->type === 'ownership_transfer')
                        ⇄
                    @elseif($category->type === 'wallet_transfer')
                        ⇆
                    @else
                        •
                    @endif

                </div>

                <div class="category-content">

                    <h3>
                        {{ $category->nama }}
                    </h3>

                    @if($category->type === 'income')

                        <span class="category-type income">
                            Pemasukan
                        </span>

                    @elseif($category->type === 'expense')

                        <span class="category-type expense">
                            Pengeluaran
                        </span>

                    @elseif($category->type === 'ownership_transfer')

                        <span class="category-type transfer">
                            Perpindahan Kepemilikan
                        </span>

                    @elseif($category->type === 'wallet_transfer')

                        <span class="category-type wallet-transfer">
                            Perpindahan Dana
                        </span>

                    @else

                        <span class="category-type">
                            {{ $category->type }}
                        </span>

                    @endif

                </div>

                <div class="category-actions">

                    <button
                        type="button"
                        class="category-action-button edit"
                        data-edit-category
                        data-id="{{ $category->id }}"
                        data-name="{{ $category->nama }}"
                        data-type="{{ $category->type }}"
                    >
                        ✎
                    </button>

                    <form
                        method="POST"
                        action="{{ route('category.destroy', $category->id) }}"
                        class="js-delete-category-form"
                        data-name="{{ $category->nama }}"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="category-action-button delete"
                        >
                            ×
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="category-empty">

                <div class="category-empty-icon">
                    +
                </div>

                <h3>
                    Belum ada kategori
                </h3>

                <p>
                    Tambahkan kategori pertama untuk mulai mengelola transaksi.
                </p>

                <button
                    type="button"
                    class="category-empty-button"
                    data-open-category-modal
                >
                    Tambah Kategori
                </button>

            </div>

        @endforelse

    </div>

</div>

<div
    class="category-modal"
    id="categoryModal"
    aria-hidden="true"
>

    <div
        class="category-modal-backdrop"
        data-close-category-modal
    ></div>

    <div class="category-modal-panel">

        <div class="category-modal-header">

            <div>

                <span class="category-modal-eyebrow">
                    KATEGORI
                </span>

                <h2 id="categoryModalTitle">
                    Tambah Kategori
                </h2>

            </div>

            <button
                type="button"
                class="category-modal-close"
                data-close-category-modal
            >
                ×
            </button>

        </div>

        <form
            method="POST"
            id="categoryForm"
            action="{{ route('category.store') }}"
        >

            @csrf

            <div id="categoryMethod"></div>

            <div class="category-form-body">

                <div class="category-form-group">

                    <label for="categoryName">
                        Nama Kategori
                    </label>

                    <input
                        type="text"
                        id="categoryName"
                        name="nama"
                        placeholder="Contoh: Gaji"
                        maxlength="100"
                        autocomplete="off"
                        required
                    >

                </div>

                <div class="category-form-group">

                    <label for="categoryType">
                        Tipe Kategori
                    </label>

                    <select
                        id="categoryType"
                        name="type"
                        required
                    >

                        <option value="income">
                            Pemasukan
                        </option>

                        <option value="expense">
                            Pengeluaran
                        </option>

                        <option value="ownership_transfer">
                            Perpindahan Kepemilikan
                        </option>

                        <option value="wallet_transfer">
                            Perpindahan Dana
                        </option>

                    </select>

                </div>

            </div>

            <div class="category-modal-footer">

                <button
                    type="button"
                    class="category-cancel-button"
                    data-close-category-modal
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="category-save-button"
                >
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');
    const methodContainer = document.getElementById('categoryMethod');
    const modalTitle = document.getElementById('categoryModalTitle');
    const nameInput = document.getElementById('categoryName');
    const typeInput = document.getElementById('categoryType');

    function openModal()
    {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');

        setTimeout(function () {
            nameInput.focus();
        }, 100);
    }

    function closeModal()
    {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-open-category-modal]').forEach(function (button) {

        button.addEventListener('click', function () {

            form.action = "{{ route('category.store') }}";
            methodContainer.innerHTML = '';
            modalTitle.textContent = 'Tambah Kategori';

            nameInput.value = '';
            typeInput.value = 'income';

            openModal();

        });

    });

    document.querySelectorAll('[data-edit-category]').forEach(function (button) {

        button.addEventListener('click', function () {

            const id = button.dataset.id;
            const name = button.dataset.name;
            const type = button.dataset.type;

            form.action = "{{ url('/kategori') }}/" + id;

            methodContainer.innerHTML =
                '<input type="hidden" name="_method" value="PUT">';

            modalTitle.textContent = 'Edit Kategori';

            nameInput.value = name;
            typeInput.value = type;

            openModal();

        });

    });

    document.querySelectorAll('[data-close-category-modal]').forEach(function (button) {

        button.addEventListener('click', function () {
            closeModal();
        });

    });

    document.querySelectorAll('.category-filter-button').forEach(function (button) {

        button.addEventListener('click', function () {

            const filter = button.dataset.filter;

            document.querySelectorAll('.category-filter-button').forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            document.querySelectorAll('.category-card').forEach(function (card) {

                if (
                    filter === 'all' ||
                    card.dataset.categoryType === filter
                )
                {
                    card.style.display = '';
                }
                else
                {
                    card.style.display = 'none';
                }

            });

        });

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            modal.classList.contains('show')
        )
        {
            closeModal();
        }

    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    function escapeHtml(value)
    {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    document.querySelectorAll('.js-delete-category-form').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Hapus kategori?',
                html: 'Kategori <strong>' + escapeHtml(form.dataset.name) + '</strong> akan dihapus.<br><br><small>Tindakan ini tidak dapat dibatalkan.</small>',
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
                    popup: 'category-swal-popup',
                    title: 'category-swal-title',
                    htmlContainer: 'category-swal-text',
                    confirmButton: 'category-swal-confirm',
                    cancelButton: 'category-swal-cancel'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });

});
</script>

<style>
.category-swal-popup
{
    width: min(420px, calc(100% - 30px)) !important;
    border: 1px solid rgba(120,190,230,.16);
    border-radius: 18px !important;
    box-shadow: 0 20px 60px rgba(0,0,0,.4);
}

.category-swal-title
{
    margin-top: 5px !important;
    color: #e8f0f8 !important;
    font-size: 1.1rem !important;
    font-weight: 800 !important;
}

.category-swal-text
{
    color: rgba(232,240,248,.58) !important;
    font-size: .82rem !important;
    line-height: 1.55 !important;
}

.category-swal-text strong
{
    color: #e8f0f8;
}

.category-swal-text small
{
    color: rgba(232,240,248,.45);
    font-size: .74rem;
}

.category-swal-confirm,
.category-swal-cancel
{
    min-width: 90px !important;
    border-radius: 10px !important;
    padding: 9px 15px !important;
    font-size: .78rem !important;
    font-weight: 700 !important;
}
</style>

@endsection