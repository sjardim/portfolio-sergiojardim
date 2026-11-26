@props(['page', 'items'])
{{--
    A page's sections (App\Layout\Sections): each block renders templates/fields/sections/{type}
    with the blocks indented under it ($children) and the accent it shows ($section->accent), which
    never matches the section before it. Use it in place of @matrix where blocks are indented.
--}}
@foreach (\App\Layout\Sections::of($items) as $section)
    @include($section->view(), ['block' => $section->block, 'children' => $section->children, 'section' => $section, 'page' => $page])
@endforeach
