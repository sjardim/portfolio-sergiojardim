<div>
    {{-- Contact block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->heading)
        <p>@field($block->heading)</p>
    @endif

    {{-- The accent cell: the colour Sections settled on, never the same as the section before. --}}
    <div class="{{ $section->accentClass() }}" data-accent="{{ $section->accent }}"></div>
</div>
