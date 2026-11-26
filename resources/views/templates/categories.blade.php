{{-- Categories: every category, with how many projects carry it. --}}
@php
    $categories = [...$page->children('template=category')];
@endphp
<x-layouts.site :page="$page" current="work">
    <x-page-title :page="$page" :label="count($categories)" />
    <x-term-list :terms="$categories" field="categories" />
</x-layouts.site>
