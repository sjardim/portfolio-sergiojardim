{{--
    Gallery: a header row, then the pictures indented under it in the editor. Each picture's width
    (wide, medium or narrow) becomes spans that fill every row, and the first picture of each row
    sets the row's height (App\Layout\CardRows). Figures are row-span-2 with grid-rows-subgrid, so
    captions in a row share a line.
--}}
@php
    $rows = \App\Layout\CardRows::arrange(array_map(fn ($picture) => $picture->size?->value ?? 'medium', $children));
@endphp
<section class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="gallery-{{ $block->key() }}" data-section="gallery">
    <div class="col-span-1 flex items-end bg-red px-3 py-4 text-white lg:col-span-3 lg:px-8 lg:py-6">
        <p class="eyebrow"><span class="lg:hidden">{{ $section->label() }}</span><span class="hidden lg:inline">{{ $section->label() }} / @string('section.gallery', ['en' => 'Gallery', 'pt' => 'Galeria'], scope: 'site')</span></p>
    </div>
    <div class="col-span-3 flex flex-col justify-end gap-2 bg-canvas px-5 py-5 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-6">
        <h2 id="gallery-{{ $block->key() }}" class="text-[clamp(2.25rem,3.9vw,3.5rem)] font-black">@field($block->heading)</h2>
        <p class="eyebrow-quiet text-xs lg:text-[0.8125rem]">
            @if ($children !== [])
                @string('gallery.count', ['en' => ':count images', 'pt' => ':count imagens'], scope: 'site', replace: ['count' => count($children)])
            @endif
            @if ($children !== [] && $block->gallery_credit)
                ·
            @endif
            @if ($block->gallery_credit)
                @field($block->gallery_credit)
            @endif
        </p>
    </div>
</section>

@if ($children !== [])
    <section class="col-span-full grid grid-cols-subgrid gap-2" aria-label="@string('gallery.label', ['en' => 'Project images', 'pt' => 'Imagens do projeto'], scope: 'site')">
        @foreach ($children as $picture)
            <figure class="row-span-2 grid grid-cols-1 grid-rows-subgrid gap-2 {{ $rows['cards'][$loop->index]['span'] }}" data-picture>
                <div class="keep-light overflow-hidden bg-panel {{ $rows['cards'][$loop->index]['picture'] }}">
                    @if ($picture->photo)
                        <x-lynx-image :image="$picture->photo" :width="1600" sizes="(min-width: 1024px) 66vw, 100vw" class="size-full object-cover" :alt="(string) $picture->caption_title" />
                    @endif
                </div>
                <figcaption class="flex flex-col gap-2 bg-canvas p-5 lg:flex-row lg:gap-6 lg:px-7 lg:pt-6 lg:pb-7">
                    <span class="eyebrow w-16 shrink-0 text-red-fg lg:pt-1">@string('gallery.figure', ['en' => 'Fig. :number', 'pt' => 'Fig. :number'], scope: 'site', replace: ['number' => sprintf('%02d', $loop->iteration)])</span>
                    <span class="flex flex-1 flex-col gap-1.5">
                        @if ($picture->caption_title)
                            <span class="card-title">@field($picture->caption_title)</span>
                        @endif
                        @if ($picture->caption_text)
                            <span class="card-text">@field($picture->caption_text)</span>
                        @endif
                    </span>
                    @if ($picture->caption_meta)
                        <span class="eyebrow-quiet shrink-0 text-xs lg:pt-1 lg:text-right">@field($picture->caption_meta)</span>
                    @endif
                </figcaption>
            </figure>
        @endforeach
    </section>
@endif
