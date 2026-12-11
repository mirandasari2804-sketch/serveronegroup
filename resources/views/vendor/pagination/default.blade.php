@if ($paginator->hasPages())
    <nav class="d-flex flex-wrap align-items-center justify-content-between gap-3 w-100 so-pagination-wrapper py-2" role="navigation" aria-label="Navigasi Halaman">
        <!-- Results Counter -->
        <div class="so-pagination-info text-muted small">
            Menampilkan <span class="fw-bold text-dark">{{ $paginator->firstItem() }}</span> sampai <span class="fw-bold text-dark">{{ $paginator->lastItem() }}</span> dari <span class="fw-bold text-primary">{{ $paginator->total() }}</span> data
        </div>

        <!-- Pagination Controls -->
        <div class="so-pagination-controls">
            <ul class="pagination pagination-sm m-0 gap-1 align-items-center">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
                        <span class="page-link so-page-btn so-page-prev-next d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                            <i data-lucide="chevron-left" style="width: 16px; height: 16px;"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link so-page-btn so-page-prev-next d-inline-flex align-items-center justify-content-center" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">
                            <i data-lucide="chevron-left" style="width: 16px; height: 16px;"></i>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link so-page-btn so-page-dots border-0 bg-transparent text-muted">{{ $element }}</span>
                        </li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link so-page-btn so-page-num active">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link so-page-btn so-page-num" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link so-page-btn so-page-prev-next d-inline-flex align-items-center justify-content-center" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Selanjutnya">
                            <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="Selanjutnya">
                        <span class="page-link so-page-btn so-page-prev-next d-inline-flex align-items-center justify-content-center" aria-hidden="true">
                            <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
