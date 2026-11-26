<div>
    {{-- Result block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->result_value)
        <p>@field($block->result_value)</p>
    @endif

    @if ($block->result_label)
        <p>@field($block->result_label)</p>
    @endif
</div>
