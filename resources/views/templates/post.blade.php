<main>
    {{-- Article (post): written by lynx:make:view, yours to change. --}}

    <h1>@field($page->title)</h1>

    @if ($page->summary)
        <p>@field($page->summary)</p>
    @endif

    @if ($page->published_on)
        <time datetime="{{ $page->published_on->toAtomString() }}">{{ $page->published_on?->isoFormat('LL') }}</time>
    @endif

    @if ($page->issue_number !== null)
        <p>{{ $page->issue_number }}</p>
    @endif

    @if ($page->reading_time !== null)
        <p>{{ $page->reading_time }}</p>
    @endif

    @foreach ($page->topics as $topic)
        <span>{{ $topic->label() }}</span>
    @endforeach

    {{-- Each block renders templates/fields/content/{type}.blade.php --}}
    @matrix($page->content)
</main>
