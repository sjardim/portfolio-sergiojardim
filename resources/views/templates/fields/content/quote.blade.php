<div>
    {{-- Quote block of content ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->quote)
        <p>@field($block->quote)</p>
    @endif

    @if ($block->accent)
        <p>{{ $block->accent }}</p>
    @endif
</div>
