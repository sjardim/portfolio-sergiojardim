@props(['page', 'current' => null])
{{--
    Every page: one grid on the dark body (DESIGN.md §4). Every bar is gap-2 showing through, so
    each region is a col-span-full subgrid and nothing draws a border. $current marks the menu
    entry of the page's part of the site (work or journal). Texts here are site texts: one for
    the whole site, editable under Site texts.
--}}
@php
    $site = \App\Support\Site::settings();
    $language = lynx()->languages->current();
    $others = lynx()->languages->active()->reject(fn ($other) => $other->code === $language->code);
    $owner = $site?->owner_name ?? config('app.name');
@endphp
<!doctype html>
<html lang="{{ $language->code }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    {{-- A saved theme, before the first paint, so a dark page never flashes white. --}}
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||t==='light')document.documentElement.dataset.theme=t}catch(e){}</script>
    @seo($page)
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-2" id="top">
{{-- At least the window's height (less the body's 0.5rem padding top and bottom). On a short page <main>
     takes what is left, and its first row (the page's title section) grows, so the dark body never
     shows below the footer. --}}
<div class="grid min-h-[calc(100dvh-1rem)] grid-cols-4 grid-rows-[auto_1fr_auto] gap-2 lg:grid-cols-12">
    <header class="col-span-full grid grid-cols-subgrid gap-2">
        <a href="{{ \App\Support\Site::home()?->url }}" class="col-span-3 flex items-center gap-3 bg-canvas px-4 py-4 lg:gap-3 lg:px-5 lg:py-7 xl:gap-3.5 xl:px-8">
            <span class="keep-light grid size-7 shrink-0 grid-cols-[13px_1fr] grid-rows-2 gap-[3px] bg-ink p-[3px]" aria-hidden="true">
                <span class="row-span-2 bg-red"></span><span class="bg-canvas"></span><span class="bg-blue"></span>
            </span>
            <span class="text-[1.1875rem] font-black whitespace-nowrap xl:text-[1.375rem]">{{ $owner }}</span>
        </a>

        {{-- The menu, and the language squares stacked beside it. --}}
        <div class="hidden gap-2 lg:col-span-7 lg:grid lg:grid-cols-[1fr_2.5rem]">
            <nav class="flex items-center bg-canvas lg:px-6 xl:px-8" aria-label="@string('nav.primary', ['en' => 'Primary', 'pt' => 'Principal'])">
                <ul class="flex items-center lg:gap-6 xl:gap-10">
                    <x-nav-links :current="$current" wrap="li" class="eyebrow text-[1.21875rem]! hover:underline" />
                </ul>
            </nav>
            <x-language-squares :page="$page" />
        </div>

        {{-- The yellow availability cell, and the light and dark mode squares stacked beside it. --}}
        <div class="hidden gap-2 lg:col-span-2 lg:grid lg:grid-cols-[1fr_2.5rem]">
            @if ($site?->availability)
                {{-- "Available · Q1" stacks at the dot, one part per line, under a small square. --}}
                <p class="eyebrow flex flex-col justify-center gap-1.5 bg-yellow whitespace-nowrap text-ink lg:px-3 xl:px-5">
                    <span class="size-2.5 shrink-0 bg-ink" aria-hidden="true"></span>
                    @foreach (preg_split('/\s*·\s*/u', (string) $site->availability) as $part)
                        <span>{{ $part }}</span>
                    @endforeach
                </p>
            @else
                <div class="bg-yellow" aria-hidden="true"></div>
            @endif
            <x-theme-squares />
        </div>

        <button id="menu-btn" type="button" class="col-span-1 flex flex-col items-center justify-center gap-1.5 bg-yellow text-ink lg:hidden" aria-expanded="false" aria-controls="mobile-menu">
            <span class="sr-only">@string('nav.menu', ['en' => 'Menu', 'pt' => 'Menu'])</span>
            <span class="h-1 w-7 bg-ink" aria-hidden="true"></span>
            <span class="h-1 w-7 bg-ink" aria-hidden="true"></span>
            <span class="h-1 w-[18px] bg-ink" aria-hidden="true"></span>
        </button>

        <nav id="mobile-menu" class="col-span-full hidden grid-cols-subgrid gap-2 lg:hidden" aria-label="@string('nav.mobile', ['en' => 'Mobile', 'pt' => 'Telemóvel'])">
            <x-nav-links :current="$current" class="eyebrow col-span-4 bg-canvas px-5 py-4 text-[1.21875rem]!" />
            <x-theme-toggle class="eyebrow-quiet col-span-4 bg-canvas px-5 py-4 text-left" />
            <x-language-links :page="$page" :languages="$others" @class(['eyebrow-quiet bg-canvas px-5 py-4', 'col-span-2' => (bool) $site?->availability, 'col-span-4' => ! $site?->availability]) />
            @if ($site?->availability)
                <p class="eyebrow col-span-2 bg-yellow px-5 py-4 text-ink">@field($site->availability)</p>
            @endif
        </nav>
    </header>

    <main class="col-span-full grid grid-cols-subgrid grid-rows-[1fr] gap-2">
        {{ $slot }}
    </main>

    <footer class="col-span-full grid grid-cols-subgrid gap-2">
        <div class="col-span-1 bg-yellow text-ink lg:hidden" aria-hidden="true"></div>
        <p class="eyebrow-quiet col-span-3 flex items-center bg-canvas px-5 py-4 lg:col-span-4 lg:px-8 lg:py-5">© {{ now()->year }} {{ $owner }}</p>
        <div class="hidden items-center justify-between bg-canvas px-12 lg:col-span-8 lg:flex">
            <p class="eyebrow-quiet">
                @if ($site?->footer_text)
                    @field($site->footer_text)
                @endif
            </p>
            <a href="#top" class="eyebrow-quiet hover:underline">@string('footer.top', ['en' => 'Back to top ↑', 'pt' => 'Voltar ao topo ↑'])</a>
        </div>
    </footer>
</div>
</body>
</html>
