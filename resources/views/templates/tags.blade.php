{{-- Tags: every tag, with how many projects and articles carry it. --}}
@php
    $tags = [...$page->children('template=tag, sort=title')];
@endphp
<x-layouts.site :page="$page">
    <x-page-title :page="$page" :label="count($tags)" accent="bg-blue" />
    <x-term-list :terms="$tags" field="tags" />
</x-layouts.site>
