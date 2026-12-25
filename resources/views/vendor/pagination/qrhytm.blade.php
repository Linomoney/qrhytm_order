@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs text-on-surface-variant">
            Menampilkan <span class="font-semibold text-on-surface">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-on-surface">{{ $paginator->lastItem() }}</span> dari <span class="font-semibold text-on-surface">{{ $paginator->total() }}</span> menu
        </p>

        <div class="inline-flex items-center gap-1.5 bg-surface-container-lowest p-1.5 rounded-full shadow-sm">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Sebelumnya"
                      class="w-9 h-9 rounded-full flex items-center justify-center text-outline/50 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya"
                   class="w-9 h-9 rounded-full flex items-center justify-center text-primary hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-xs text-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="w-9 h-9 rounded-full bg-primary-container text-on-primary text-xs font-bold flex items-center justify-center shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="w-9 h-9 rounded-full text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low hover:text-primary flex items-center justify-center transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya"
                   class="w-9 h-9 rounded-full flex items-center justify-center text-primary hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </a>
            @else
                <span aria-disabled="true" aria-label="Berikutnya"
                      class="w-9 h-9 rounded-full flex items-center justify-center text-outline/50 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif

