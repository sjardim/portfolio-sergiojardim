{{-- Brief: its results are the result blocks indented under it ($children), at most a row of three. --}}
<section class="col-span-full grid grid-cols-subgrid gap-2" data-section="brief">
    <h2>@field($block->heading)</h2>
    @if ($block->body)
        <div>@field($block->body)</div>
    @endif
    @if ($children !== [])
        <dl class="grid grid-cols-subgrid gap-2">
            @foreach (array_slice($children, 0, 3) as $result)
                <div data-result><dt>@field($result->result_label)</dt><dd>@field($result->result_value)</dd></div>
            @endforeach
        </dl>
    @endif
</section>
