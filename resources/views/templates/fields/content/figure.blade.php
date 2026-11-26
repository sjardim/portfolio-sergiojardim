{{-- A figure in an article: caption (3 columns) and picture (9), the picture first on mobile; "right" puts the caption after it. --}}
@php
    $isRight = $block->caption_side?->value === 'right';
@endphp
<figure class="col-span-full grid grid-cols-subgrid gap-2">
    <div @class(['keep-light col-span-4 overflow-hidden bg-panel lg:col-span-9 lg:row-start-1', 'lg:col-start-4' => ! $isRight, 'lg:col-start-1' => $isRight])>
        <x-lynx-image :image="$block->photo" :width="1800" sizes="(min-width: 1024px) 75vw, 100vw" class="size-full object-cover" :alt="(string) $block->caption_title" />
    </div>
    <figcaption @class(['col-span-4 flex flex-col justify-end gap-2 bg-canvas p-5 lg:col-span-3 lg:row-start-1 lg:p-8', 'lg:col-start-1' => ! $isRight, 'lg:col-start-10' => $isRight])>
        @if ($block->caption_title)
            <span class="text-[1.375rem] font-black">@field($block->caption_title)</span>
        @endif
        @if ($block->caption_text)
            <span class="text-[0.9375rem] text-muted">@field($block->caption_text)</span>
        @endif
    </figcaption>
</figure>
