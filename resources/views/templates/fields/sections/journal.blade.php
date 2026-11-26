{{-- Latest articles: a header row, then the newest posts as journal rows (list_size, 3 by default). --}}
@php
    $posts = [...(\App\Support\Site::journal()?->children('template=post, sort=-published_on, limit='.max(1, (int) ($block->list_size ?? 3))) ?? [])];
@endphp
<section id="journal" class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="journal-{{ $block->key() }}" data-section="journal">
    <div class="col-span-3 flex flex-col justify-end bg-canvas px-5 pt-7 pb-6 lg:col-span-9 lg:flex-row lg:items-end lg:justify-between lg:px-12 lg:py-8">
        <h2 id="journal-{{ $block->key() }}" class="text-h2 font-black">@field($block->heading)</h2>
        @if ($block->lede)
            <p class="hidden w-[340px] text-lg text-muted lg:block">@field($block->lede)</p>
        @endif
    </div>
    <div class="col-span-1 flex flex-col justify-between bg-red px-3 py-4 text-white lg:col-span-3 lg:p-8">
        <p class="eyebrow"><span class="lg:hidden">{{ $section->label() }}</span><span class="hidden lg:inline">{{ $section->label() }} / @string('section.journal', ['en' => 'Journal', 'pt' => 'Diário'], scope: 'site')</span></p>
        <a class="eyebrow hidden hover:underline lg:block" href="{{ \App\Support\Site::journal()?->url }}">@string('journal.all', ['en' => 'All articles →', 'pt' => 'Todos os artigos →'], scope: 'site')</a>
    </div>

    <ol class="col-span-full grid grid-cols-subgrid gap-2">
        @foreach ($posts as $post)
            <x-journal-row :post="$post" :index="$loop->index" />
        @endforeach
    </ol>
</section>
