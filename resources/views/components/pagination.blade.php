@if ($paginator->hasPages())
    @php
        $links = $paginator->onEachSide(1)->linkCollection();
        $lastIndex = $links->count() - 1;
    @endphp

    <nav class="mt-6 flex flex-col items-center justify-between gap-4 sm:flex-row" aria-label="Navigasi halaman">
        <p class="text-xs text-slate-500">
            Menampilkan <span class="font-bold text-slate-700">{{ $paginator->firstItem() }}</span>
            – <span class="font-bold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari <span class="font-bold text-slate-700">{{ $paginator->total() }}</span> data
        </p>

        <ul class="simpus-pagination">
            @foreach ($links as $index => $link)
                @php
                    $label = $index === 0 ? '‹' : ($index === $lastIndex ? '›' : $link['label']);
                    $classes = 'simpus-page'
                        . ($link['active'] ? ' simpus-page-current' : '')
                        . (is_null($link['url']) ? ' simpus-page-disabled' : '');
                @endphp
                <li>
                    @if (is_null($link['url']))
                        <span class="{{ $classes }}" aria-disabled="true">{{ $label }}</span>
                    @else
                        <a href="{{ $link['url'] }}" class="{{ $classes }}" @if ($link['active']) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
@endif
