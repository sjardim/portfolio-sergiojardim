{{--
    Work grid: a header row, then the projects the editor picked, in their order. Each project's
    width (wide, medium or narrow, on the project) becomes spans that fill every row on mobile and
    from lg up (App\Layout\CardRows); the "All projects" link closes the last row.
--}}
@php
    $projects = [...($block->projects ?? [])];
    $rows = \App\Layout\CardRows::arrange(array_map(fn ($project) => $project->size?->value ?? 'medium', $projects), (bool) $block->all_projects_link);
    $all = [...(\App\Support\Site::work()?->children('template=project') ?? [])];
    $years = array_filter(array_map(fn ($project) => $project->year, $all));
    $period = $years === [] ? '' : (min($years) === max($years) ? (string) min($years) : min($years).' — '.max($years));
@endphp
<section id="work" class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="work-{{ $block->key() }}" data-section="work">
    <div class="hidden flex-col justify-between bg-canvas p-8 lg:col-span-3 lg:flex">
        <p class="eyebrow text-red-fg">{{ $section->label() }} / @string('section.work', ['en' => 'Work', 'pt' => 'Trabalho'], scope: 'site')</p>
        <p class="eyebrow-quiet">{{ $period }}</p>
    </div>
    <div class="col-span-4 flex flex-col gap-4 bg-canvas px-5 pt-7 pb-6 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-8">
        <div class="flex justify-between lg:hidden">
            <p class="eyebrow text-red-fg">{{ $section->label() }} / @string('section.work', ['en' => 'Work', 'pt' => 'Trabalho'], scope: 'site')</p>
            <p class="eyebrow-quiet">{{ $period }}</p>
        </div>
        <h2 id="work-{{ $block->key() }}" class="text-h2 font-black">@field($block->heading)</h2>
        @if ($block->lede)
            <p class="hidden w-[300px] text-lg text-muted lg:block">@field($block->lede)</p>
        @endif
    </div>
</section>

<section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('work.projects', ['en' => 'Projects', 'pt' => 'Projetos'], scope: 'site')">
    @foreach ($projects as $index => $project)
        <x-project-card :project="$project" :span="$rows['cards'][$index]['span']" :picture="$rows['cards'][$index]['picture']" />
    @endforeach

    @if ($rows['link'] !== null)
        {{-- Mobile: one row of text and arrow. From lg: a composition over a dark label, row-span-2 like the cards. --}}
        <a href="{{ \App\Support\Site::work()?->url }}" class="group grid grid-cols-subgrid gap-2 lg:row-span-2 lg:grid-cols-1 lg:grid-rows-subgrid {{ $rows['link'] }}" data-all-projects>
            <div class="hidden grid-cols-3 grid-rows-[auto_1fr] gap-2 lg:grid" aria-hidden="true">
                <div class="col-span-2 row-span-2 bg-canvas"></div>
                <div class="aspect-square bg-blue"></div>
                <div class="bg-canvas"></div>
            </div>
            <div class="col-span-3 flex items-center justify-between bg-canvas px-5 py-5 lg:col-span-1 lg:flex-col lg:items-start lg:justify-start lg:gap-1.5 lg:bg-ink lg:px-8 lg:py-7">
                <span class="text-[1.375rem] font-black group-hover:underline lg:card-title lg:text-white">@string('work.all', ['en' => 'All projects', 'pt' => 'Todos os projetos'], scope: 'site')<span class="hidden lg:inline"> →</span></span>
                <span class="eyebrow-quiet lg:text-yellow">@string('work.count', ['en' => ':count case studies', 'pt' => ':count casos de estudo'], scope: 'site', replace: ['count' => count($all)])</span>
            </div>
            <div class="col-span-1 flex items-center justify-center bg-blue text-[1.75rem] font-black text-white lg:hidden" aria-hidden="true">→</div>
        </a>
    @endif
</section>
