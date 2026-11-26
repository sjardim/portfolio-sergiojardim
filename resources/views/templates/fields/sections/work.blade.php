{{--
    Work grid: the editor picks the projects, their order and each one's width (on the project);
    App\Layout\WorkGrid turns the widths into spans that fill every row, on mobile and from lg up.
--}}
@php
    $projects = [...$block->projects];
    $grid = \App\Layout\WorkGrid::arrange(array_map(fn ($project) => $project->size?->value ?? 'medium', $projects), (bool) $block->all_projects_link);
@endphp
<section class="col-span-full grid grid-cols-subgrid gap-2" data-section="work">
    @if ($block->heading)
        <h2>@field($block->heading)</h2>
    @endif
    @if ($block->lede)
        <p>@field($block->lede)</p>
    @endif
    @foreach ($projects as $index => $project)
        <article class="relative row-span-2 grid grid-cols-1 grid-rows-subgrid gap-2 {{ $grid['cards'][$index] }}" data-card="{{ $project->id }}">
            @if ($project->card_image)
                <x-lynx-image :image="$project->card_image" :width="1200" alt="" />
            @endif
            <div>
                <h3><a href="{{ $project->url }}" class="after:absolute after:inset-0">@field($project->title)</a></h3>
                <p>@field($project->summary)</p>
            </div>
        </article>
    @endforeach
    @if ($grid['link'] !== null)
        <a href="{{ $page->children('template=projects')->first()?->url ?? lynx()->pages->findOne('template=projects')?->url }}" class="{{ $grid['link'] }} lg:row-span-2" data-all-projects>@string('work.all_projects', ['en' => 'All projects', 'pt' => 'Todos os projetos'])</a>
    @endif
</section>
