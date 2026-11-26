{{-- Work: every project, in the order of the page tree, packed into rows by each one's width. --}}
@php
    $projects = [...$page->children('template=project')];
    $rows = \App\Layout\CardRows::arrange(array_map(fn ($project) => $project->size?->value ?? 'medium', $projects));
    $years = array_filter(array_map(fn ($project) => $project->year, $projects));
@endphp
<x-layouts.site :page="$page" current="work">
    <section class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="page-title">
        <div class="hidden flex-col justify-between bg-canvas p-8 lg:col-span-3 lg:flex">
            <p class="eyebrow text-red-fg">@string('work.count', ['en' => ':count case studies', 'pt' => ':count casos de estudo'], scope: 'site', replace: ['count' => count($projects)])</p>
            @if ($years !== [])
                <p class="eyebrow-quiet">{{ min($years) }} — {{ max($years) }}</p>
            @endif
        </div>
        <div class="col-span-4 flex flex-col gap-4 bg-canvas px-5 pt-7 pb-6 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-8">
            <h1 id="page-title" class="text-h2 font-black">@field($page->title)<span class="text-red">.</span></h1>
            @if ($page->summary)
                <p class="w-full text-lg text-muted lg:w-[300px]">@field($page->summary)</p>
            @endif
        </div>
    </section>

    <section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('work.projects', ['en' => 'Projects', 'pt' => 'Projetos'], scope: 'site')">
        @foreach ($projects as $project)
            <x-project-card :project="$project" :span="$rows['cards'][$loop->index]['span']" :picture="$rows['cards'][$loop->index]['picture']" />
        @endforeach
    </section>
</x-layouts.site>
