<div>
    {{-- Latest articles block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->heading)
        <p>@field($block->heading)</p>
    @endif

    @if ($block->list_size !== null)
        <p>{{ $block->list_size }}</p>
    @endif
</div>
