{{--
    A project: header (title, lede and a composition with the live site link), the facts strip,
    the case study's sections, and links to the previous and next project in the tree.
--}}
@php
    $siblings = [...($page->parent()?->children('template=project') ?? [])];
    $ids = array_map(fn ($project) => (int) $project->id, $siblings);
    $position = array_search((int) $page->id, $ids, true);
    $previous = $position === false ? null : ($siblings[$position - 1] ?? null);
    $next = $position === false ? null : ($siblings[$position + 1] ?? $siblings[0] ?? null);
    $next = $next?->id === $page->id ? null : $next;
@endphp
<x-layouts.site :page="$page" current="work">
    {{-- The first row (the title header) takes what a short page leaves; see the layout. --}}
    <article class="col-span-full grid grid-cols-subgrid grid-rows-[1fr] gap-2">
        <header class="col-span-full grid grid-cols-subgrid gap-2">
            <div class="col-span-4 flex flex-col justify-between gap-12 bg-canvas px-5 pt-6 pb-8 lg:col-span-9 lg:aspect-[16/9] lg:px-12 lg:pt-10 lg:pb-12">
                <div class="flex justify-between">
                    <a href="{{ \App\Support\Site::work()?->url }}" class="eyebrow hover:underline">@string('project.back', ['en' => '← All work', 'pt' => '← Todo o trabalho'], scope: 'site')</a>
                    @if ($position !== false)
                        <p class="eyebrow-quiet">@string('project.case', ['en' => 'Case :number / :total', 'pt' => 'Caso :number / :total'], scope: 'site', replace: ['number' => sprintf('%02d', $position + 1), 'total' => sprintf('%02d', count($siblings))])</p>
                    @endif
                </div>
                <div class="flex flex-col gap-6 lg:gap-7">
                    <h1 class="text-title font-black">@field($page->title)<span class="text-red">.</span></h1>
                    @if ($page->lede)
                        <p class="max-w-175 text-lg text-muted lg:text-2xl">@field($page->lede)</p>
                    @endif
                </div>
            </div>
            {{-- Rows: white, yellow and red, then the live site link when there is one. No empty track, so no doubled bar. --}}
            <div @class(['col-span-4 grid grid-cols-subgrid gap-2 lg:col-span-3', 'lg:grid-rows-[auto_1fr_auto]' => (bool) $page->live_url, 'lg:grid-rows-[auto_1fr]' => ! $page->live_url])>
                <div class="hidden bg-canvas lg:col-span-3 lg:block lg:aspect-[2/1]" aria-hidden="true"></div>
                <div class="col-span-1 aspect-square bg-yellow lg:aspect-auto" aria-hidden="true"></div>
                <div @class(['bg-red lg:col-span-2', 'col-span-1' => (bool) $page->live_url, 'col-span-3' => ! $page->live_url]) aria-hidden="true"></div>
                @if ($page->live_url)
                    <a href="{{ $page->live_url }}" class="col-span-2 flex items-center justify-between bg-canvas px-5 py-5 text-blue-fg hover:underline lg:col-span-3 lg:px-6" rel="external">
                        <span class="eyebrow">@string('project.live', ['en' => 'Visit live site', 'pt' => 'Ver o site'], scope: 'site')</span><span class="text-[1.375rem] font-black" aria-hidden="true">↗</span>
                    </a>
                @endif
            </div>
        </header>

        @if ($page->client || $page->year)
            <x-project-facts :project="$page" />
        @endif

        <x-sections :page="$page" :items="$page->sections" />

        @if ($next)
            <nav class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('project.more', ['en' => 'More case studies', 'pt' => 'Mais casos de estudo'], scope: 'site')">
                @if ($previous)
                    <a href="{{ $previous->url }}" class="hidden flex-col justify-between bg-canvas px-8 py-7 hover:underline lg:col-span-3 lg:flex">
                        <span class="eyebrow-quiet">@string('project.previous', ['en' => '← Previous', 'pt' => '← Anterior'], scope: 'site')</span>
                        <span class="text-[1.625rem] font-black">@field($previous->title)</span>
                    </a>
                @else
                    <div class="hidden bg-canvas lg:col-span-3 lg:block" aria-hidden="true"></div>
                @endif
                <a href="{{ $next->url }}" class="group col-span-4 grid grid-cols-subgrid gap-2 lg:col-span-9">
                    <div class="col-span-3 flex flex-col justify-end gap-4 bg-canvas p-5 lg:col-span-8 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-7">
                        <span class="flex flex-col gap-2.5">
                            <span class="eyebrow text-red-fg">@string('project.next', ['en' => 'Next case', 'pt' => 'Caso seguinte'], scope: 'site')</span>
                            <span class="text-[clamp(2.25rem,4.5vw,4rem)] font-black group-hover:underline">@field($next->title)</span>
                        </span>
                        @if ($next->summary)
                            <span class="hidden w-80 text-lg text-muted lg:block">@field($next->summary)</span>
                        @endif
                    </div>
                    <span class="col-span-1 flex items-center justify-center bg-blue text-[2.5rem] font-black text-white" aria-hidden="true">→</span>
                </a>
            </nav>
        @endif
    </article>
</x-layouts.site>
