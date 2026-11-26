{{--
    Brief: number and heading (3 columns), the text (6), and the results indented under it in the
    editor (3), at most three, stacked. The middle result is blue, as in the design.
--}}
@php
    $results = array_slice($children, 0, 3);
@endphp
<section class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="brief-{{ $block->key() }}" data-section="brief">
    <div class="col-span-4 flex flex-col justify-between gap-10 bg-canvas p-5 lg:col-span-3 lg:p-8">
        <p class="eyebrow text-red-fg">{{ $section->label() }} / @string('section.brief', ['en' => 'Brief', 'pt' => 'Desafio'], scope: 'site')</p>
        <h2 id="brief-{{ $block->key() }}" class="text-[clamp(2rem,2.8vw,2.5rem)] font-black">@field($block->heading)</h2>
    </div>
    <div @class(['prose-sj col-span-4 bg-canvas px-5 py-8 lg:px-12 lg:py-10', 'lg:col-span-6' => $results !== [], 'lg:col-span-9' => $results === []])>
        @if ($block->body)
            @field($block->body)
        @endif
    </div>
    @if ($results !== [])
        <dl @class(['col-span-4 grid gap-2 lg:col-span-3', 'lg:grid-rows-2' => count($results) === 2, 'lg:grid-rows-3' => count($results) === 3])>
            @foreach ($results as $result)
                <div @class(['flex flex-row-reverse items-center justify-between px-5 py-4 lg:px-7', 'bg-blue text-white' => $loop->index === 1, 'bg-canvas' => $loop->index !== 1]) data-result>
                    <dt @class(['eyebrow-quiet text-right text-xs', 'text-white' => $loop->index === 1])>@field($result->result_label)</dt>
                    <dd class="text-[2.75rem] font-black lg:text-[clamp(2rem,3.1vw,2.75rem)]">@field($result->result_value)</dd>
                </div>
            @endforeach
        </dl>
    @endif
</section>
