{{-- Gallery: its pictures are the picture blocks indented under it ($children). --}}
<section class="col-span-full grid grid-cols-subgrid gap-2" data-section="gallery">
    @if ($block->heading)
        <h2>@field($block->heading)</h2>
    @endif
    @if ($block->gallery_credit)
        <p>@field($block->gallery_credit)</p>
    @endif
    @foreach ($children as $picture)
        <figure @class(['row-span-2 grid grid-rows-subgrid gap-2', 'col-span-4 lg:col-span-6' => $block->per_row?->value === 'two', 'col-span-4 lg:col-span-4' => $block->per_row?->value !== 'two']) data-picture>
            @if ($picture->photo)
                <x-lynx-image :image="$picture->photo" :width="1200" alt="" />
            @endif
            <figcaption>
                <span>@string('gallery.figure', ['en' => 'Fig.', 'pt' => 'Fig.']) {{ sprintf('%02d', $loop->iteration) }}</span>
                @if ($picture->caption_title)<span>@field($picture->caption_title)</span>@endif
                @if ($picture->caption_text)<span>@field($picture->caption_text)</span>@endif
                @if ($picture->caption_meta)<span>@field($picture->caption_meta)</span>@endif
            </figcaption>
        </figure>
    @endforeach
</section>
