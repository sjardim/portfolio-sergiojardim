{{-- Home: the sections an editor arranges (hero, work grid, latest articles, text, quote, contact). --}}
<x-layouts.site :page="$page">
    <x-sections :page="$page" :items="$page->sections" />
</x-layouts.site>
