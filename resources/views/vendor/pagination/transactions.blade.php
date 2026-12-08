@if ($paginator->hasPages())
<nav class="transaction-pagination" role="navigation" aria-label="Navigasi halaman">

    <div class="transaction-pagination-info">
        Menampilkan
        <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
        dari
        <strong>{{ $paginator->total() }}</strong>
        transaksi
    </div>

    <ul class="transaction-pagination-list">

        @if ($paginator->onFirstPage())
            <li class="is-disabled" aria-disabled="true">
                <span class="transaction-pagination-link">‹</span>
            </li>
        @else
            <li>
                <a class="transaction-pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">‹</a>
            </li>
        @endif

        @foreach ($elements as $element)

            @if (is_string($element))
                <li class="is-dots" aria-disabled="true">
                    <span class="transaction-pagination-link">…</span>
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="is-active" aria-current="page">
                            <span class="transaction-pagination-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="is-page">
                            <a class="transaction-pagination-link" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif

        @endforeach

        @if ($paginator->hasMorePages())
            <li>
                <a class="transaction-pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">›</a>
            </li>
        @else
            <li class="is-disabled" aria-disabled="true">
                <span class="transaction-pagination-link">›</span>
            </li>
        @endif

    </ul>

</nav>
@endif