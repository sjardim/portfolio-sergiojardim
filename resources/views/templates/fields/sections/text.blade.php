{{--
    Text and note: heading (3 columns), text (6) and an aside (3) with the accent cell over the
    note, as the article's sections. Without a note, the aside keeps the accent over a white
    filler, so no track is left empty (DESIGN.md §5, rule 1).
--}}
<section class="col-span-full grid grid-cols-subgrid gap-2" data-section="text">
    <div class="col-span-4 bg-canvas px-5 py-5 lg:col-span-3 lg:px-8 lg:py-10">
        @if ($block->heading)
            <h2 class="text-[1.375rem] font-black lg:sticky lg:top-6 lg:text-[1.625rem]">@field($block->heading)</h2>
        @endif
    </div>
    <div class="prose-sj col-span-4 min-w-0 bg-canvas px-5 py-8 lg:col-span-6 lg:px-14 lg:py-12">@field($block->body)</div>
    <aside @class(['col-span-4 grid gap-2 lg:col-span-3 lg:grid-rows-[auto_1fr]', 'hidden lg:grid' => ! $block->note_text])>
        <div class="hidden aspect-square lg:block {{ $section->accentClass() }}" data-accent="{{ $section->accent }}" aria-hidden="true"></div>
        <div class="flex flex-col justify-end gap-2 bg-canvas p-5 lg:p-7">
            @if ($block->note_text)
                @if ($block->note_title)
                    <p class="eyebrow text-blue-fg">@field($block->note_title)</p>
                @endif
                <p class="text-[0.9375rem]">@field($block->note_text)</p>
            @endif
        </div>
    </aside>
</section>
