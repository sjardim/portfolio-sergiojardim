@props(['post', 'index' => 0])
{{--
    An article in the journal list. Each row is a grid-cols-subgrid, so dates, titles, topics and
    reading times stay in lanes however long a title runs. The reading time cell's colour turns
    with the row, so two rows never stack the same colour.
--}}
@php
    $minutes = ['bg-yellow text-ink', 'bg-blue text-white', 'bg-canvas'];
    $topics = collect([...($post->topics ?? [])])->map(fn ($topic) => $topic->label())->implode(' · ');
@endphp
<li class="relative col-span-full grid grid-cols-subgrid gap-2">
    <div class="col-span-4 flex items-center justify-between bg-canvas px-5 py-3.5 lg:col-span-2 lg:flex-col lg:items-start lg:px-8 lg:py-7">
        @if ($post->published_on)
            <time class="eyebrow" datetime="{{ $post->published_on->toDateString() }}">{{ $post->published_on->locale(app()->getLocale())->isoFormat('ll') }}</time>
        @endif
        @if ($post->issue_number)
            <span class="eyebrow-quiet">@string('journal.issue', ['en' => 'No. :number', 'pt' => 'N.º :number'], scope: 'site', replace: ['number' => sprintf('%03d', $post->issue_number)])</span>
        @endif
    </div>
    <div class="col-span-4 flex flex-col justify-center gap-1.5 bg-canvas p-5 lg:col-span-7 lg:gap-2 lg:px-10 lg:py-7">
        <h3 class="card-title"><a href="{{ $post->url }}" class="after:absolute after:inset-0 hover:underline">@field($post->title)</a></h3>
        @if ($post->summary)
            <p class="card-text">@field($post->summary)</p>
        @endif
    </div>
    <div class="col-span-3 flex items-center bg-canvas px-5 py-4 lg:col-span-2 lg:px-8"><p class="eyebrow text-blue-fg">{{ $topics }}</p></div>
    <div class="col-span-1 flex items-center justify-center gap-1 lg:flex-col {{ $minutes[$index % count($minutes)] }}">
        <span class="text-xl font-black lg:text-[1.75rem]">{{ $post->reading_time ?? '–' }}</span>
        <span class="font-mono text-xs tracking-[0.12em] uppercase">@string('journal.minutes', ['en' => 'min', 'pt' => 'min'], scope: 'site')</span>
    </div>
</li>
