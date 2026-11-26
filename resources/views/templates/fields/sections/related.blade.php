<div>
    {{-- Related block of sections ($block, $page, $loop): written by lynx:make:view, yours to change. --}}

    @foreach ($block->related_projects as $relatedProject)
        <a href="{{ $relatedProject->url }}">@field($relatedProject->title)</a>
    @endforeach

    @foreach ($block->related_posts as $relatedPost)
        <a href="{{ $relatedPost->url }}">@field($relatedPost->title)</a>
    @endforeach
</div>
