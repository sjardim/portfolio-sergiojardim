@props(['page', 'label' => null, 'accent' => 'bg-red'])
{{--
    The title row of a listing page: the title (with the summary from lg) across 9 columns, and an
    accent cell with a short label, such as a count. On a short page this row grows (see the layout).
--}}
<section class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="page-title">
    <div class="col-span-3 flex flex-col justify-end gap-4 bg-canvas px-5 pt-7 pb-6 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-8">
        <h1 id="page-title" class="text-h2 font-black">@field($page->title)<span class="text-red">.</span></h1>
        @if ($page->summary)
            <p class="text-lg text-muted lg:w-[340px]">@field($page->summary)</p>
        @endif
    </div>
    <div class="col-span-1 flex flex-col justify-between px-3 py-4 text-white lg:col-span-3 lg:p-8 {{ $accent }}">
        <p class="eyebrow">{{ $label }}</p>
    </div>
</section>
