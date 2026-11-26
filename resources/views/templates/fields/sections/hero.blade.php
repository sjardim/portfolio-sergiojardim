{{--
    Hero: the name large on the left (8 columns × 2 rows from lg), the accent cell beside it, and a
    small composition with the introduction below. "Display" sets the name at hero size, one word
    per line. $section->accent never matches the section before (App\Layout\Sections).
--}}
@php
    $isDisplay = $block->emphasis?->value === 'display';
    $words = array_map(e(...), preg_split('/\s+/', trim((string) $block->heading)) ?: []);
@endphp
<section id="about" class="col-span-full grid grid-cols-subgrid gap-2 lg:grid-rows-[1fr_auto]" aria-labelledby="hero-{{ $block->key() }}" data-section="hero">
    <div class="col-span-4 flex flex-col justify-between gap-14 bg-canvas px-5 pt-6 pb-7 lg:col-span-8 lg:row-span-2 lg:aspect-[3/2] lg:px-12 lg:pt-10 lg:pb-12">
        <p class="eyebrow">
            @field($block->hero_role)
            @if ($block->location)
                <span class="hidden lg:inline">— @field($block->location)</span>
            @endif
        </p>
        <h1 id="hero-{{ $block->key() }}" @class(['font-black', 'text-hero' => $isDisplay, 'text-title' => ! $isDisplay])>{!! $isDisplay ? implode('<br>', $words) : implode(' ', $words) !!}<span class="text-red">.</span></h1>
    </div>

    <div class="hidden lg:col-span-4 lg:block {{ $section->accentClass() }}" data-accent="{{ $section->accent }}" aria-hidden="true"></div>

    <div class="col-span-4 grid grid-cols-subgrid gap-2">
        <div class="col-span-1 grid grid-rows-[2fr_1fr] gap-2 lg:grid-rows-[1fr_auto]" aria-hidden="true">
            <div class="bg-blue"></div>
            <div class="bg-red lg:aspect-[2/1] lg:bg-canvas"></div>
        </div>
        <div class="col-span-3 flex flex-col justify-between gap-5 bg-canvas p-5 lg:p-7">
            @if ($block->lede)
                <p class="text-[1.0625rem] lg:text-xl">@field($block->lede)</p>
            @endif
            <a href="#work" class="eyebrow text-blue-fg hover:underline">@string('hero.to_work', ['en' => 'Selected work ↓', 'pt' => 'Trabalho selecionado ↓'], scope: 'site')</a>
        </div>
    </div>
</section>
