<div>
    {{-- Figure block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->photo)
        <x-lynx-image :image="$block->photo" :width="1200" />
    @endif

    @if ($block->caption_title)
        <p>@field($block->caption_title)</p>
    @endif

    @if ($block->caption_text)
        <p>@field($block->caption_text)</p>
    @endif

    @if ($block->caption_side)
        <p>{{ $block->caption_side }}</p>
    @endif

    @if ($block->size)
        <p>{{ $block->size }}</p>
    @endif
</div>
