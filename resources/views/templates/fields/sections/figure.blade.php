{{--
    Figure: the picture and its caption across the row. The width sets the picture's share (wide 9
    columns, medium 8, narrow 6) and the caption takes the rest, on the side the editor chose. On
    mobile the picture comes first.
--}}
@php
    $size = $block->size?->value ?? 'wide';
    $isRight = $block->caption_side?->value === 'right';
    $picture = ['wide' => 'lg:col-span-9', 'medium' => 'lg:col-span-8', 'narrow' => 'lg:col-span-6'][$size] ?? 'lg:col-span-9';
    $caption = ['wide' => 'lg:col-span-3', 'medium' => 'lg:col-span-4', 'narrow' => 'lg:col-span-6'][$size] ?? 'lg:col-span-3';
@endphp
<figure class="col-span-full grid grid-cols-subgrid gap-2" data-section="figure">
    <div @class(['keep-light col-span-4 overflow-hidden bg-panel lg:row-start-1', $picture, 'lg:order-2' => ! $isRight])>
        <x-lynx-image :image="$block->photo" :width="1800" sizes="(min-width: 1024px) 75vw, 100vw" class="size-full object-cover" :alt="(string) $block->caption_title" />
    </div>
    <figcaption @class(['col-span-4 flex flex-col justify-end gap-2 bg-canvas p-5 lg:row-start-1 lg:p-8', $caption, 'lg:order-1' => ! $isRight])>
        @if ($block->caption_title)
            <span class="text-[1.375rem] font-black">@field($block->caption_title)</span>
        @endif
        @if ($block->caption_text)
            <span class="text-[0.9375rem] text-muted">@field($block->caption_text)</span>
        @endif
    </figcaption>
</figure>
