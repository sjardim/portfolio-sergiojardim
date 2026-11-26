{{-- Quote: the accent cell (3 columns), the quote with a red rule (6), and a white filler (3). --}}
<section class="col-span-full grid grid-cols-subgrid gap-2" data-section="quote">
    <div class="hidden lg:col-span-3 lg:block {{ $section->accentClass() }}" data-accent="{{ $section->accent }}" aria-hidden="true"></div>
    <blockquote class="col-span-4 flex gap-6 bg-canvas px-5 py-8 lg:col-span-6 lg:px-14 lg:py-12">
        <span class="w-2 shrink-0 bg-red" aria-hidden="true"></span>
        <p class="text-[clamp(1.5rem,2.6vw,2.25rem)] font-black">@field($block->quote)</p>
    </blockquote>
    <div class="hidden bg-canvas lg:col-span-3 lg:block" aria-hidden="true"></div>
</section>
