<main>
    {{-- Project (project): written by lynx:make:view, yours to change. --}}

    <h1>@field($page->title)</h1>

    @if ($page->summary)
        <p>@field($page->summary)</p>
    @endif

    @if ($page->lede)
        <p>@field($page->lede)</p>
    @endif

    {{-- Card --}}

    @if ($page->card_image)
        <x-lynx-image :image="$page->card_image" :width="1200" />
    @endif

    @if ($page->size)
        <p>{{ $page->size }}</p>
    @endif

    @if ($page->year !== null)
        <p>{{ $page->year }}</p>
    @endif

    @foreach ($page->disciplines as $discipline)
        <span>{{ $discipline->label() }}</span>
    @endforeach

    {{-- Each section renders templates/fields/sections/{type}.blade.php, with its indented blocks. --}}
    <x-sections :page="$page" :items="$page->sections" />

    {{-- On the facts tab, not printed here: client, client_note, partners, roles, stack, project_languages, live_url --}}
</main>
