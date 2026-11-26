{{--
    An article: header (title and summary across 9 columns, contents and date in the first 3),
    then one grid row per content block, so side cells only stretch as far as their own section
    (DESIGN.md §7), then the author and the next article. Sections with a heading are numbered
    01, 02… and listed in the contents; one without a heading is the introduction (00).
--}}
@php
    $blocks = \App\Layout\Sections::of($page->content ?? []);
    $number = 0;
    $labels = [];
    foreach ($blocks as $index => $block) {
        if ($block->block->type() === 'section') {
            $labels[$index] = $block->block->section_heading ? sprintf('%02d', ++$number) : '00';
        }
    }
    $contents = array_filter($labels, fn ($label) => $label !== '00');
    $siblings = [...($page->parent()?->children('template=post, sort=-published_on') ?? [])];
    $ids = array_map(fn ($post) => (int) $post->id, $siblings);
    $position = array_search((int) $page->id, $ids, true);
    $next = $position === false ? null : ($siblings[$position + 1] ?? null);
    $site = \App\Support\Site::settings();
    $tags = [...($page->tags ?? [])];
@endphp
<x-layouts.site :page="$page" current="journal">
    {{-- The first row (the title header) takes what a short page leaves; see the layout. --}}
    <article class="col-span-full grid grid-cols-subgrid grid-rows-[1fr] gap-2">
        <header class="col-span-full grid grid-cols-subgrid gap-2 lg:grid-rows-[1fr_auto]">
            <div class="col-span-4 flex flex-col justify-end gap-6 bg-canvas px-5 py-8 lg:col-start-4 lg:col-end-13 lg:row-start-1 lg:row-end-3 lg:aspect-[2/1] lg:gap-7 lg:p-12">
                <a href="{{ \App\Support\Site::journal()?->url }}" class="eyebrow mb-4 hover:underline lg:hidden">@string('post.back', ['en' => '← Journal', 'pt' => '← Diário'], scope: 'site')</a>
                <h1 class="text-article font-black">@field($page->title)<span class="text-red">.</span></h1>
                @if ($page->summary)
                    <p class="max-w-160 text-lg text-muted lg:text-[1.375rem]">@field($page->summary)</p>
                @endif
            </div>
            <div class="col-span-4 flex flex-col justify-between gap-8 bg-canvas p-5 lg:col-start-1 lg:col-end-4 lg:row-start-1 lg:p-8">
                <a href="{{ \App\Support\Site::journal()?->url }}" class="eyebrow hidden hover:underline lg:block">@string('post.back', ['en' => '← Journal', 'pt' => '← Diário'], scope: 'site')</a>
                @if ($contents !== [])
                    <nav aria-label="@string('post.contents', ['en' => 'Contents', 'pt' => 'Índice'], scope: 'site')" class="flex flex-col gap-2.5">
                        <p class="eyebrow-quiet pb-1">@string('post.contents', ['en' => 'Contents', 'pt' => 'Índice'], scope: 'site')</p>
                        @foreach ($contents as $index => $label)
                            <a href="#s{{ $label }}" class="text-base hover:underline"><span class="pr-2 font-mono text-xs text-red-fg">{{ $label }}</span>@field($blocks[$index]->block->section_heading)</a>
                        @endforeach
                    </nav>
                @endif
                <div class="flex flex-col gap-2">
                    <p class="eyebrow">
                        @if ($page->published_on)
                            <time datetime="{{ $page->published_on->toDateString() }}">{{ $page->published_on->locale(app()->getLocale())->isoFormat('ll') }}</time>
                        @endif
                        @if ($page->issue_number)
                            · @string('journal.issue', ['en' => 'No. :number', 'pt' => 'N.º :number'], scope: 'site', replace: ['number' => sprintf('%03d', $page->issue_number)])
                        @endif
                    </p>
                    @if ($page->reading_time)
                        <p class="eyebrow-quiet">@string('post.reading', ['en' => ':minutes min read', 'pt' => ':minutes min de leitura'], scope: 'site', replace: ['minutes' => $page->reading_time])</p>
                    @endif
                </div>
            </div>
            <div class="col-span-4 grid grid-cols-subgrid gap-2 lg:col-start-1 lg:col-end-4 lg:row-start-2">
                <p class="eyebrow col-span-3 flex flex-wrap items-center gap-x-2 bg-canvas px-5 py-4 text-blue-fg lg:col-span-2 lg:px-8 lg:py-6">
                    @foreach ($tags as $tag)
                        <a href="{{ $tag->url }}" class="hover:underline">@field($tag->title)</a>@unless ($loop->last)<span aria-hidden="true">·</span>@endunless
                    @endforeach
                </p>
                <div class="col-span-1 bg-yellow" aria-hidden="true"></div>
            </div>
        </header>

        @foreach ($blocks as $index => $section)
            @include('templates.fields.content.'.$section->block->type(), ['block' => $section->block, 'section' => $section, 'label' => $labels[$index] ?? null])
        @endforeach

        <footer class="col-span-full grid grid-cols-subgrid gap-2">
            <div class="col-span-4 flex flex-col justify-end gap-1 bg-canvas p-5 lg:col-span-3 lg:p-8">
                <p class="eyebrow-quiet">@string('post.written_by', ['en' => 'Written by', 'pt' => 'Escrito por'], scope: 'site')</p>
                <p class="text-[1.375rem] font-black">{{ $site?->owner_name }}</p>
                @if ($site?->owner_bio)
                    <p class="text-[0.9375rem] text-muted">@field($site->owner_bio)</p>
                @endif
            </div>
            @if ($next)
                <a href="{{ $next->url }}" class="group col-span-4 grid grid-cols-subgrid gap-2 lg:col-span-9">
                    <div class="col-span-3 flex flex-col justify-end gap-2.5 bg-canvas p-5 lg:col-span-8 lg:px-12 lg:py-7">
                        <span class="eyebrow text-blue-fg">@string('post.next', ['en' => 'Next article', 'pt' => 'Artigo seguinte'], scope: 'site')</span>
                        <span class="text-[clamp(1.5rem,3.1vw,2.75rem)] font-black group-hover:underline">@field($next->title)</span>
                    </div>
                    <span class="col-span-1 flex items-center justify-center bg-blue text-[2.5rem] font-black text-white" aria-hidden="true">→</span>
                </a>
            @else
                <div class="hidden bg-canvas lg:col-span-9 lg:block" aria-hidden="true"></div>
            @endif
        </footer>
    </article>
</x-layouts.site>
