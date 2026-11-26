{{--
    Switches between light and dark (resources/js/app.js). The label names the mode it switches
    to, written whole in each language, since word order differs ("Dark mode", "Modo escuro").
--}}
<button type="button" {{ $attributes }} data-theme-toggle>
    <span data-theme-label data-dark="@string('theme.to_dark', ['en' => 'Dark mode', 'pt' => 'Modo escuro'], scope: 'site')" data-light="@string('theme.to_light', ['en' => 'Light mode', 'pt' => 'Modo claro'], scope: 'site')">@string('theme.to_dark', ['en' => 'Dark mode', 'pt' => 'Modo escuro'], scope: 'site')</span>
</button>
