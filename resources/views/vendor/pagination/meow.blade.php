@if ($paginator->hasPages())
    @php
        $prevLabel = trim(str_replace(['«', '»'], '', html_entity_decode(__('pagination.previous'), ENT_QUOTES, 'UTF-8')));
        $nextLabel = trim(str_replace(['«', '»'], '', html_entity_decode(__('pagination.next'), ENT_QUOTES, 'UTF-8')));
    @endphp
    <nav role="navigation"
         aria-label="{{ __('Pagination Navigation') }}"
         class="flex flex-col items-center gap-3 sm:flex-row sm:justify-between">

        <p class="text-xs sm:text-sm text-stone-500">
            {{ __('Showing') }}
            @if ($paginator->firstItem())
                <span class="font-bold text-stone-800">{{ $paginator->firstItem() }}</span>
                {{ __('to') }}
                <span class="font-bold text-stone-800">{{ $paginator->lastItem() }}</span>
            @else
                <span class="font-bold text-stone-800">{{ $paginator->count() }}</span>
            @endif
            {{ __('of') }}
            <span class="font-bold text-stone-800">{{ $paginator->total() }}</span>
            {{ __('results') }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      aria-label="{{ $prevLabel }}"
                      class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-stone-50 border border-stone-200/80 text-stone-300 flex items-center justify-center cursor-not-allowed">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   aria-label="{{ $prevLabel }}"
                   class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-stone-200 text-stone-600 hover:border-orange-300 hover:text-[#f97316] hover:bg-orange-50/60 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span aria-disabled="true"
                          class="w-6 h-9 sm:w-8 sm:h-10 flex items-center justify-center text-stone-400 text-xs sm:text-sm font-semibold select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-9 h-9 sm:min-w-10 sm:h-10 px-2.5 rounded-xl bg-[#f97316] text-white font-bold text-xs sm:text-sm shadow-sm shadow-orange-500/25 flex items-center justify-center cursor-default">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                               class="min-w-9 h-9 sm:min-w-10 sm:h-10 px-2.5 rounded-xl bg-white border border-stone-200 text-stone-700 hover:border-orange-300 hover:text-[#f97316] hover:bg-orange-50/60 font-semibold text-xs sm:text-sm flex items-center justify-center transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   aria-label="{{ $nextLabel }}"
                   class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-stone-200 text-stone-600 hover:border-orange-300 hover:text-[#f97316] hover:bg-orange-50/60 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span aria-disabled="true"
                      aria-label="{{ $nextLabel }}"
                      class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-stone-50 border border-stone-200/80 text-stone-300 flex items-center justify-center cursor-not-allowed">
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
