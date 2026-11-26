<div>
    {{-- Section block of content ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->section_heading)
        <p>@field($block->section_heading)</p>
    @endif

    @if ($block->body)
        <div>@field($block->body)</div>
    @endif

    @if ($block->note_title)
        <p>@field($block->note_title)</p>
    @endif

    @if ($block->note_text)
        <p>@field($block->note_text)</p>
    @endif

    @if ($block->accent)
        <p>{{ $block->accent }}</p>
    @endif
</div>
