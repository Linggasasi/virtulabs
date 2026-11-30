@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="w-full">
        {{-- Mobile --}}
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1.5 rounded-xl border border-[#e4eeea] bg-[#f4f8f6] px-3.5 py-2 text-xs font-semibold text-[#9eb2b3] cursor-not-allowed">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 rounded-xl border border-[#d4e4de] bg-white/90 px-3.5 py-2 text-xs font-semibold text-[#266c5d] shadow-xs transition hover:border-[#9ec8ba] hover:bg-[#edf7f3] hover:text-[#1d5d50]">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 rounded-xl border border-[#d4e4de] bg-white/90 px-3.5 py-2 text-xs font-semibold text-[#266c5d] shadow-xs transition hover:border-[#9ec8ba] hover:bg-[#edf7f3] hover:text-[#1d5d50]">
                    Berikutnya
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-xl border border-[#e4eeea] bg-[#f4f8f6] px-3.5 py-2 text-xs font-semibold text-[#9eb2b3] cursor-not-allowed">
                    Berikutnya
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </div>

        {{-- Desktop --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between sm:gap-4">
            <div>
                <p class="text-xs font-medium text-[#7d9294]">
                    Menampilkan
                    @if ($paginator->firstItem())
                        <span class="font-bold text-[#18343a]">{{ $paginator->firstItem() }}</span>
                        –
                        <span class="font-bold text-[#18343a]">{{ $paginator->lastItem() }}</span>
                    @else
                        <span class="font-bold text-[#18343a]">{{ $paginator->count() }}</span>
                    @endif
                    dari
                    <span class="font-bold text-[#18343a]">{{ $paginator->total() }}</span>
                    hasil
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 rtl:flex-row-reverse">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                        <span class="inline-flex size-9 items-center justify-center rounded-xl border border-[#e4eeea] bg-[#f4f8f6] text-[#9eb2b3] cursor-not-allowed" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex size-9 items-center justify-center rounded-xl border border-[#d4e4de] bg-white/90 text-[#266c5d] shadow-xs transition hover:border-[#9ec8ba] hover:bg-[#edf7f3] hover:text-[#1d5d50] focus:outline-none focus:ring-2 focus:ring-[#2c7e6d]/25" aria-label="{{ __('pagination.previous') }}">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true">
                            <span class="inline-flex size-9 items-center justify-center rounded-xl text-xs font-semibold text-[#7d9294] cursor-default">{{ $element }}</span>
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page">
                                    <span class="inline-flex size-9 items-center justify-center rounded-xl border border-[#2c7e6d] bg-gradient-to-br from-[#328876] to-[#23685a] text-xs font-bold text-white shadow-[0_4px_12px_rgba(29,93,80,0.20)] cursor-default">{{ $page }}</span>
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex size-9 items-center justify-center rounded-xl border border-[#d4e4de] bg-white/90 text-xs font-semibold text-[#24474d] shadow-xs transition hover:border-[#9ec8ba] hover:bg-[#edf7f3] hover:text-[#1d5d50] focus:outline-none focus:ring-2 focus:ring-[#2c7e6d]/25" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex size-9 items-center justify-center rounded-xl border border-[#d4e4de] bg-white/90 text-[#266c5d] shadow-xs transition hover:border-[#9ec8ba] hover:bg-[#edf7f3] hover:text-[#1d5d50] focus:outline-none focus:ring-2 focus:ring-[#2c7e6d]/25" aria-label="{{ __('pagination.next') }}">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                        <span class="inline-flex size-9 items-center justify-center rounded-xl border border-[#e4eeea] bg-[#f4f8f6] text-[#9eb2b3] cursor-not-allowed" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
