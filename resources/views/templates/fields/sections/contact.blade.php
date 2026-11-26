{{--
    Contact: a composition (4 columns from lg) beside the heading, the email address and the
    links from the site settings. The accent colours the composition's large cell.
--}}
@php
    $site = \App\Support\Site::settings();
@endphp
<section id="contact" class="col-span-full grid grid-cols-subgrid gap-2" aria-labelledby="contact-{{ $block->key() }}" data-section="contact">
    <div class="hidden grid-rows-[1fr_auto] gap-2 lg:col-span-4 lg:grid lg:grid-cols-subgrid" aria-hidden="true">
        <div class="bg-canvas"></div><div class="col-span-3 {{ $section->accent === 'none' ? 'bg-blue' : $section->accentClass() }}" data-accent="{{ $section->accent }}"></div>
        <div class="col-span-2 bg-canvas"></div><div class="aspect-square bg-yellow"></div><div class="bg-canvas"></div>
    </div>
    <div class="col-span-4 flex flex-col justify-between gap-6 bg-canvas px-5 py-7 lg:col-span-8 lg:px-12 lg:pt-10 lg:pb-12">
        <p class="eyebrow text-red-fg">{{ $section->label() }} / @string('section.contact', ['en' => 'Contact', 'pt' => 'Contacto'], scope: 'site')</p>
        <div class="flex flex-col gap-6 lg:gap-7">
            <h2 id="contact-{{ $block->key() }}" class="text-[clamp(3rem,6.7vw,6rem)] font-black">@field($block->heading)</h2>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                @if ($site?->email)
                    <a href="mailto:{{ $site->email }}" class="text-[1.1875rem] font-medium text-blue-fg underline lg:text-2xl">{{ $site->email }}</a>
                @endif
                <ul class="flex gap-6 lg:gap-8">
                    @foreach ($site?->social_links ?? [] as $link)
                        <li><a class="eyebrow hover:underline" href="{{ $link->link_url }}" rel="me">@field($link->link_label)</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
