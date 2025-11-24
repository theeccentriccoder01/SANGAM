@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display:flex;justify-content:center;margin:10px 0;">
        <ul style="display:flex;gap:8px;list-style:none;padding:0;margin:0;align-items:center;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li aria-disabled="true" aria-label="Previous">
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border:2px solid #7f1d1d;border-radius:12px;color:#7f1d1d;opacity:.5;font-size:20px;font-weight:800;">
                        &#x2039;
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"
                       style="display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border:2px solid #b91c1c;border-radius:12px;color:#fff;background:#b91c1c;text-decoration:none;font-weight:800;font-size:20px;">
                        &#x2039;
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- Ellipses --}}
                @if (is_string($element))
                    <li aria-disabled="true">
                        <span style="display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;border:2px solid #7f1d1d;border-radius:10px;color:#7f1d1d;padding:0 10px;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page">
                                <span style="display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;border:2px solid #dc2626;border-radius:10px;background:#dc2626;color:#fff;font-weight:800;padding:0 12px;">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" style="display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;border:2px solid #b91c1c;border-radius:10px;color:#b91c1c;background:transparent;text-decoration:none;font-weight:700;padding:0 12px;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                       style="display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border:2px solid #b91c1c;border-radius:12px;color:#fff;background:#b91c1c;text-decoration:none;font-weight:800;font-size:20px;">
                        &#x203A;
                    </a>
                </li>
            @else
                <li aria-disabled="true" aria-label="Next">
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border:2px solid #7f1d1d;border-radius:12px;color:#7f1d1d;opacity:.5;font-size:20px;font-weight:800;">
                        &#x203A;
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
