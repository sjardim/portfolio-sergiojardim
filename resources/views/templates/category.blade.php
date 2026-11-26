{{-- A category: its projects, packed into rows by each one's width (App\Layout\CardRows). --}}
@php
    $projects = [...lynx()->pages->find('template=project, categories='.$page->id)];
    $rows = \App\Layout\CardRows::arrange(array_map(fn ($project) => $project->size?->value ?? 'medium', $projects));
@endphp
<x-layouts.site :page="$page" current="work">
    <x-page-title :page="$page" :label="$page->parent()?->title" />
    <section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('work.projects', ['en' => 'Projects', 'pt' => 'Projetos'], scope: 'site')">
        @foreach ($projects as $project)
            <x-project-card :project="$project" :span="$rows['cards'][$loop->index]['span']" :picture="$rows['cards'][$loop->index]['picture']" />
        @endforeach
    </section>
</x-layouts.site>
