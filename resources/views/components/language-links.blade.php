@props(['page', 'languages'])
{{--
    The page in the site's other languages, as "PT / EN": the current language as text, the others
    as links to the same page in that language (its default language address until it has one).
--}}
<p {{ $attributes }}>
    @foreach ([lynx()->languages->current(), ...$languages] as $language)
        @if ($loop->first)
            <span aria-current="true">{{ strtoupper($language->code) }}</span>
        @else
            / <a href="{{ $page->localUrl($language) }}" hreflang="{{ $language->code }}" lang="{{ $language->code }}" class="hover:underline">{{ strtoupper($language->code) }}</a>
        @endif
    @endforeach
</p>
