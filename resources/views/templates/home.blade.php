<main>
    {{-- Home (home): written by lynx:make:view, yours to change. --}}

    <h1>@field($page->title)</h1>

    {{-- Each section renders templates/fields/sections/{type}.blade.php, with its indented blocks. --}}
    <x-sections :page="$page" :items="$page->sections" />
</main>
