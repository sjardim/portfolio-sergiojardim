{{--
    Light and dark mode as two stacked squares beside the availability cell: white with a sun on
    top, black with a moon below, with the bar between them. The pressed square is the mode in use
    (resources/js/app.js keeps aria-pressed in step, also when the system changes).
--}}
<div {{ $attributes->class('grid grid-rows-2 gap-2') }}>
    <button type="button" class="keep-light flex items-center justify-center bg-white text-ink/40 hover:text-ink aria-pressed:text-red" data-theme-set="light" aria-pressed="false" aria-label="@string('theme.light_mode', ['en' => 'Light mode', 'pt' => 'Modo claro'], scope: 'site')">
        <x-lucide-sun class="size-5" aria-hidden="true" />
    </button>
    <button type="button" class="keep-light flex items-center justify-center bg-ink text-white/40 hover:text-white aria-pressed:text-yellow" data-theme-set="dark" aria-pressed="false" aria-label="@string('theme.dark_mode', ['en' => 'Dark mode', 'pt' => 'Modo escuro'], scope: 'site')">
        <x-lucide-moon class="size-5 fill-current" aria-hidden="true" />
    </button>
</div>
