@props(['terms', 'field'])
{{--
    Categories or tags as rows: the name across the row, how many pages carry it, and an arrow
    cell whose colour turns with the row. $field is the page field that carries them: categories
    or tags.
--}}
@php
    $arrows = ['bg-blue text-white', 'bg-yellow text-ink', 'bg-red text-white'];
@endphp
<ol class="col-span-full grid grid-cols-subgrid gap-2">
    @foreach ($terms as $term)
        @php
            $count = lynx()->pages->count("template=project|post, {$field}={$term->id}");
        @endphp
        <li class="relative col-span-full grid grid-cols-subgrid gap-2">
            <div class="col-span-3 flex items-center bg-canvas px-5 py-5 lg:col-span-9 lg:px-12 lg:py-7">
                <h2 class="card-title"><a href="{{ $term->url }}" class="after:absolute after:inset-0 hover:underline">@field($term->title)</a></h2>
            </div>
            <div class="hidden items-center bg-canvas px-8 lg:col-span-2 lg:flex">
                <p class="eyebrow-quiet">@string('terms.count', ['en' => 'Pages: :count', 'pt' => 'Páginas: :count'], scope: 'site', replace: ['count' => $count])</p>
            </div>
            <span class="col-span-1 flex items-center justify-center text-[1.75rem] font-black {{ $arrows[$loop->index % 3] }}" aria-hidden="true">→</span>
        </li>
    @endforeach
</ol>
