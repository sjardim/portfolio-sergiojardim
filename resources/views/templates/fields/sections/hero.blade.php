<div>
    {{-- Hero block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->heading)
        <p>@field($block->heading)</p>
    @endif

    @if ($block->hero_role)
        <p>@field($block->hero_role)</p>
    @endif

    @if ($block->location)
        <p>@field($block->location)</p>
    @endif

    @if ($block->lede)
        <p>@field($block->lede)</p>
    @endif

    @if ($block->emphasis)
        <p>{{ $block->emphasis }}</p>
    @endif

    {{-- The accent cell: the colour Sections settled on, never the same as the section before. --}}
    <div class="{{ $section->accentClass() }}" data-accent="{{ $section->accent }}"></div>
</div>
