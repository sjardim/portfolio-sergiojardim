<div>
    {{-- Quote block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->quote)
        <p>@field($block->quote)</p>
    @endif

    {{-- The accent cell: the colour Sections settled on, never the same as the section before. --}}
    <div class="{{ $section->accentClass() }}" data-accent="{{ $section->accent }}"></div>
</div>
