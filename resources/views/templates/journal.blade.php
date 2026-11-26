{{-- Journal: every article, newest first, as rows that keep date, title, topics and time in lanes. --}}
@php
    $posts = [...$page->children('template=post, sort=-published_on')];
@endphp
<x-layouts.site :page="$page" current="journal">
    <section class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="page-title">
        <div class="col-span-3 flex flex-col justify-end gap-4 bg-canvas px-5 pt-7 pb-6 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-8">
            <h1 id="page-title" class="text-h2 font-black">@field($page->title)<span class="text-red">.</span></h1>
            @if ($page->summary)
                <p class="text-lg text-muted lg:w-[340px]">@field($page->summary)</p>
            @endif
        </div>
        <div class="col-span-1 flex flex-col justify-between bg-red px-3 py-4 text-white lg:col-span-3 lg:p-8">
            <p class="eyebrow">{{ count($posts) }}<span class="hidden lg:inline"> @string('journal.articles', ['en' => 'articles', 'pt' => 'artigos'], scope: 'site')</span></p>
        </div>
    </section>

    <ol class="col-span-full grid grid-cols-subgrid gap-2">
        @foreach ($posts as $post)
            <x-journal-row :post="$post" :index="$loop->index" />
        @endforeach
    </ol>
</x-layouts.site>
