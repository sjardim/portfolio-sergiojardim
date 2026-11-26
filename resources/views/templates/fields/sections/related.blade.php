{{--
    Related: two halves under one header row from lg, related work as two cards and related
    writing as numbered rows. On mobile the order is work header, cards, writing header, posts.
--}}
@php
    $projects = array_slice([...($block->related_projects ?? [])], 0, 2);
    $posts = array_slice([...($block->related_posts ?? [])], 0, 3);
    $minutes = ['bg-red text-white', 'bg-canvas', 'bg-yellow text-ink'];
@endphp
<section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('related.label', ['en' => 'Related', 'pt' => 'Relacionados'], scope: 'site')" data-section="related">
    <div class="order-1 col-span-4 flex items-end justify-between bg-canvas px-5 py-5 lg:order-none lg:col-span-6 lg:px-8 lg:py-6">
        <h2 class="text-[clamp(2rem,3.1vw,2.75rem)] font-black">@string('related.work', ['en' => 'Related work', 'pt' => 'Trabalho relacionado'], scope: 'site')</h2>
        <p class="eyebrow text-red-fg">{{ $section->label() }} / @string('section.related', ['en' => 'More', 'pt' => 'Mais'], scope: 'site')</p>
    </div>
    <div class="order-3 col-span-4 flex items-end justify-between bg-canvas px-5 py-5 lg:order-none lg:col-span-6 lg:px-8 lg:py-6">
        <h2 class="text-[clamp(2rem,3.1vw,2.75rem)] font-black">@string('related.writing', ['en' => 'Related writing', 'pt' => 'Escrita relacionada'], scope: 'site')</h2>
        <p class="eyebrow hidden text-blue-fg sm:block">@string('related.journal', ['en' => 'From the Journal', 'pt' => 'Do Diário'], scope: 'site')</p>
    </div>

    @foreach ($projects as $project)
        <x-project-card :project="$project" span="order-2 col-span-2 lg:order-none lg:col-span-3" picture="aspect-[4/3]" :meta="false" />
    @endforeach

    <ol class="order-4 col-span-4 grid grid-cols-subgrid gap-2 lg:order-none lg:col-span-6 lg:row-span-2 lg:grid-rows-3">
        @foreach ($posts as $post)
            <li class="relative col-span-full grid grid-cols-subgrid gap-2">
                <span class="col-span-1 bg-canvas px-3 py-5 font-mono text-[0.8125rem] font-medium tracking-[0.12em] lg:px-4">{{ sprintf('%03d', $post->issue_number ?? 0) }}</span>
                <div class="col-span-2 flex flex-col justify-center gap-1.5 bg-canvas p-4 lg:col-span-4 lg:px-6 lg:py-5">
                    <h3 class="text-[clamp(1rem,1.5vw,1.3125rem)] font-black"><a href="{{ $post->url }}" class="after:absolute after:inset-0 hover:underline">@field($post->title)</a></h3>
                    <p class="eyebrow text-xs text-blue-fg">{{ collect([...($post->tags ?? [])])->map(fn ($tag) => (string) $tag->title)->implode(' · ') }}</p>
                </div>
                <span class="col-span-1 flex flex-col items-center justify-center {{ $minutes[$loop->index % 3] }}"><span class="text-2xl font-black">{{ $post->reading_time ?? '–' }}</span><span class="font-mono text-xs tracking-[0.12em] uppercase">@string('journal.minutes', ['en' => 'min', 'pt' => 'min'], scope: 'site')</span></span>
            </li>
        @endforeach
    </ol>
</section>
