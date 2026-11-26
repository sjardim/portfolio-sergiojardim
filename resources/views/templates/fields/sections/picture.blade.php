<div>
    {{-- Picture block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @if ($block->photo)
        <x-lynx-image :image="$block->photo" :width="1200" />
    @endif

    @if ($block->caption_title)
        <p>@field($block->caption_title)</p>
    @endif

    @if ($block->caption_text)
        <p>@field($block->caption_text)</p>
    @endif

    @if ($block->caption_meta)
        <p>@field($block->caption_meta)</p>
    @endif
</div>
