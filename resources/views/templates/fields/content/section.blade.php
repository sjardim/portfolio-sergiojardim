{{--
    A section of an article: number and heading (3 columns, sticky from lg), text (6) and an aside
    (3): the accent cell over the note, or over a white filler with a link back to the contents.
    $label is 01, 02… or 00 for the introduction, which has no heading.
--}}
<section class="col-span-full grid grid-cols-subgrid gap-2" @if ($block->section_heading) aria-labelledby="s{{ $label }}" @else aria-label="@string('post.intro', ['en' => 'Introduction', 'pt' => 'Introdução'], scope: 'site')" @endif>
    <div class="col-span-4 bg-canvas px-5 py-5 lg:col-span-3 lg:px-8 lg:py-10">
        <div class="flex items-baseline gap-3 lg:sticky lg:top-6 lg:flex-col lg:gap-2">
            <span class="eyebrow text-red-fg">{{ $label }}</span>
            @if ($block->section_heading)
                <h2 id="s{{ $label }}" class="scroll-mt-6 text-[1.375rem] font-black lg:text-[1.625rem]">@field($block->section_heading)</h2>
            @else
                <p class="text-[1.375rem] font-black lg:text-[1.625rem]">@string('post.intro_label', ['en' => 'Intro', 'pt' => 'Introdução'], scope: 'site')</p>
            @endif
        </div>
    </div>
    <div class="prose-sj col-span-4 min-w-0 bg-canvas px-5 py-8 lg:col-span-6 lg:px-14 lg:py-12">@field($block->body)</div>
    <aside @class(['col-span-4 grid gap-2 lg:col-span-3 lg:grid-rows-[auto_1fr]', 'hidden lg:grid' => ! $block->note_text])>
        <div class="hidden aspect-square lg:block {{ $section->accent === 'none' ? 'bg-canvas' : $section->accentClass() }}" data-accent="{{ $section->accent }}" aria-hidden="true"></div>
        @if ($block->note_text)
            <div class="flex flex-col gap-2 bg-canvas p-5 lg:p-7">
                <p class="eyebrow text-blue-fg">
                    @if ($block->note_title)
                        @field($block->note_title)
                    @else
                        @string('post.note', ['en' => 'Note', 'pt' => 'Nota'], scope: 'site')
                    @endif
                </p>
                <p class="text-[0.9375rem]">@field($block->note_text)</p>
            </div>
        @else
            <div class="flex items-end bg-canvas p-7"><a href="#top" class="eyebrow-quiet hover:underline">@string('post.to_contents', ['en' => '↑ Contents', 'pt' => '↑ Índice'], scope: 'site')</a></div>
        @endif
    </aside>
</section>
