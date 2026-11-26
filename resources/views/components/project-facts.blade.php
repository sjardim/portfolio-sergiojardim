@props(['project'])
{{--
    The facts strip: client, partners, role, stack, year and languages. Each fact is row-span-2
    with grid-rows-subgrid, so labels share one line and values the next (DESIGN.md §6). Every cell
    always shows, so the row stays 12 columns (4 on mobile) whatever is filled in.
--}}
@php
    $lines = fn ($text) => array_values(array_filter(array_map(trim(...), explode("\n", (string) $text))));
    $cell = 'row-span-2 grid grid-cols-1 grid-rows-subgrid gap-2 p-5 lg:pt-7 lg:pb-8';
@endphp
<dl class="col-span-full grid grid-cols-subgrid gap-2" data-facts>
    <div class="{{ $cell }} col-span-4 bg-canvas lg:col-span-3 lg:px-8">
        <dt class="eyebrow text-red-fg">@string('facts.client', ['en' => 'Client', 'pt' => 'Cliente'], scope: 'site')</dt>
        <dd class="flex flex-col gap-1">
            <span class="text-2xl font-black">@field($project->client)</span>
            @if ($project->client_note)
                <span class="text-base text-muted">@field($project->client_note)</span>
            @endif
        </dd>
    </div>
    <div class="{{ $cell }} col-span-4 bg-canvas lg:col-span-3 lg:px-8">
        <dt class="eyebrow text-red-fg">@string('facts.partners', ['en' => 'Partners', 'pt' => 'Parceiros'], scope: 'site')</dt>
        <dd>
            <ul class="flex flex-col gap-1 text-[1.0625rem]">
                @foreach ($project->partners ?? [] as $partner)
                    <li><strong class="font-bold">@field($partner->partner_name)</strong>@if ($partner->partner_role) — @field($partner->partner_role)@endif</li>
                @endforeach
            </ul>
        </dd>
    </div>
    <div class="{{ $cell }} col-span-2 bg-canvas lg:px-6">
        <dt class="eyebrow text-red-fg">@string('facts.role', ['en' => 'My role', 'pt' => 'O meu papel'], scope: 'site')</dt>
        <dd class="text-[1.0625rem]">{!! implode('<br>', array_map(e(...), $lines($project->roles))) !!}</dd>
    </div>
    <div class="{{ $cell }} col-span-2 bg-canvas lg:px-6">
        <dt class="eyebrow text-red-fg">@string('facts.stack', ['en' => 'Stack', 'pt' => 'Tecnologia'], scope: 'site')</dt>
        <dd class="text-[1.0625rem]">{!! implode('<br>', array_map(e(...), $lines($project->stack))) !!}</dd>
    </div>
    <div class="{{ $cell }} col-span-2 bg-yellow text-ink lg:col-span-1 lg:px-2.5 xl:px-4">
        <dt class="eyebrow">@string('facts.year', ['en' => 'Year', 'pt' => 'Ano'], scope: 'site')</dt>
        <dd class="text-xl font-black xl:text-2xl">{{ $project->year }}</dd>
    </div>
    <div class="{{ $cell }} col-span-2 bg-canvas lg:col-span-1 lg:px-2.5 xl:px-4">
        <dt class="eyebrow text-red-fg">@string('facts.languages', ['en' => 'Lang', 'pt' => 'Línguas'], scope: 'site')</dt>
        <dd class="text-xl font-black xl:text-2xl">{!! collect([...($project->project_languages ?? [])])->map(fn ($code) => e($code->label()))->implode('<br>') !!}</dd>
    </div>
</dl>
