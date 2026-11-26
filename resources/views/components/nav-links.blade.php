@props(['current' => null, 'wrap' => null])
{{--
    The site's four menu entries, for the desktop and the mobile menu. Each label is a literal
    @string, so the admin can read it from this file. $wrap puts each link in that element (li).
--}}
@php
    $home = \App\Support\Site::home()?->url;
    $links = [
        'work' => \App\Support\Site::work()?->url,
        'journal' => \App\Support\Site::journal()?->url,
        'about' => $home.'#about',
        'contact' => $home.'#contact',
    ];
@endphp
@foreach ($links as $key => $url)
    @if ($wrap)<{{ $wrap }}>@endif
    <a {{ $attributes }} href="{{ $url }}" @if ($key === $current) aria-current="page" @endif>
        @switch($key)
            @case('work') @string('nav.work', ['en' => 'Work', 'pt' => 'Trabalho'], scope: 'site') @break
            @case('journal') @string('nav.journal', ['en' => 'Journal', 'pt' => 'Artigos'], scope: 'site') @break
            @case('about') @string('nav.about', ['en' => 'About', 'pt' => 'Sobre'], scope: 'site') @break
            @default @string('nav.contact', ['en' => 'Contact', 'pt' => 'Contacto'], scope: 'site')
        @endswitch
    </a>
    @if ($wrap)</{{ $wrap }}>@endif
@endforeach
