@props(['page'])
{{--
    The site's languages as stacked squares, one per language in the site's order, each a white
    cell with the bar between them. The current language is marked; the others link to this page
    in that language (its default language address until it has one).
--}}
@php
    $languages = lynx()->languages->active();
    $current = lynx()->languages->current()->code;
    $rows = ['grid-rows-1', 'grid-rows-2', 'grid-rows-3', 'grid-rows-4'][min($languages->count(), 4) - 1] ?? 'grid-rows-2';
@endphp
<div {{ $attributes->class("grid gap-2 {$rows}") }}>
    @foreach ($languages as $language)
        @if ($language->code === $current)
            <span class="eyebrow flex items-center justify-center bg-ink font-semibold text-white dark:text-gray-400" aria-current="true" lang="{{ $language->code }}">{{ strtoupper($language->code) }}</span>
        @else
            <a href="{{ $page->localUrl($language) }}" hreflang="{{ $language->code }}" lang="{{ $language->code }}" class="eyebrow-quiet flex items-center justify-center bg-canvas dark:text-white font-semibold hover:text-fg hover:underline">{{ strtoupper($language->code) }}</a>
        @endif
    @endforeach
</div>
