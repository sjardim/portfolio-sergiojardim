@props(['project', 'span', 'picture', 'meta' => true])
{{--
    A project in a card row: picture (the card picture, or a flat composition in its place) over
    a caption. The card is row-span-2 with grid-rows-subgrid, so captions in a row share a line
    (DESIGN.md §4.3). $span and $picture come from App\Layout\CardRows.
--}}
@php
    $placeholders = ['bg-blue', 'bg-yellow', 'bg-panel', 'bg-red'];
    $details = collect([...($project->categories ?? [])])->map(fn ($category) => (string) $category->title)->push($project->year)->filter()->implode(' · ');
@endphp
<article class="relative row-span-2 grid grid-cols-1 grid-rows-subgrid gap-2 {{ $span }}" data-card="{{ $project->id }}">
    @if ($project->card_image)
        {{-- The picture covers its cell like a background (absolute, object-cover), so the grid alone sizes the cell. --}}
        <div class="keep-light relative overflow-hidden {{ $picture }}">
            <x-lynx-image :image="$project->card_image" :width="1400" sizes="(min-width: 1024px) 60vw, 100vw" class="absolute inset-0 size-full object-cover" alt="" />
        </div>
    @else
        <div class="keep-light flex items-end p-6 lg:p-10 {{ $picture }} {{ $placeholders[$project->id % count($placeholders)] }}" aria-hidden="true">
            <span class="size-10 bg-ink lg:size-14"></span>
        </div>
    @endif
    <div class="flex flex-col gap-1 bg-canvas p-5 lg:flex-row lg:items-center lg:justify-between lg:gap-6 lg:px-8 lg:py-7">
        <div class="flex flex-col gap-1.5">
            <h3 class="card-title"><a href="{{ $project->url }}" class="after:absolute after:inset-0 hover:underline">@field($project->title)</a></h3>
            @if ($project->summary)
                <p class="card-text">@field($project->summary)</p>
            @endif
        </div>
        @if ($meta && $details !== '')
            <p class="eyebrow hidden shrink-0 lg:block">{{ $details }}</p>
        @endif
    </div>
</article>
