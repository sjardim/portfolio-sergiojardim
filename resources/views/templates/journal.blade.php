<main>
    {{-- Journal (journal): written by lynx:make:view, yours to change. --}}

    <h1>@field($page->title)</h1>

    @if ($page->summary)
        <p>@field($page->summary)</p>
    @endif
</main>
