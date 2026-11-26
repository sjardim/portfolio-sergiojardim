<div>
    {{-- Text and note block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->heading)
        <p>@field($block->heading)</p>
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

    {{-- The accent cell: the colour Sections settled on, never the same as the section before. --}}
    <div class="{{ $section->accentClass() }}" data-accent="{{ $section->accent }}"></div>
</div>
