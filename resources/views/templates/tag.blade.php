{{-- A tag: the projects that carry it, then the articles, newest first. --}}
@php
    $projects = [...lynx()->pages->find('template=project, tags='.$page->id)];
    $posts = [...lynx()->pages->find('template=post, tags='.$page->id.', sort=-published_on')];
    $rows = \App\Layout\CardRows::arrange(array_map(fn ($project) => $project->size?->value ?? 'medium', $projects));
@endphp
<x-layouts.site :page="$page">
    <x-page-title :page="$page" :label="$page->parent()?->title" accent="bg-blue" />

    @if ($projects !== [])
        <section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('work.projects', ['en' => 'Projects', 'pt' => 'Projetos'], scope: 'site')">
            @foreach ($projects as $project)
                <x-project-card :project="$project" :span="$rows['cards'][$loop->index]['span']" :picture="$rows['cards'][$loop->index]['picture']" />
            @endforeach
        </section>
    @endif

    @if ($posts !== [])
        <ol class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('section.journal', ['en' => 'Journal', 'pt' => 'Diário'], scope: 'site')">
            @foreach ($posts as $post)
                <x-journal-row :post="$post" :index="$loop->index" />
            @endforeach
        </ol>
    @endif
</x-layouts.site>
