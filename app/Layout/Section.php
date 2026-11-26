<?php

declare(strict_types=1);

namespace App\Layout;

use LynxCms\Core\Pages\Items\Item;

/**
 * One section of a page: its block, the blocks indented under it (a brief's results, a gallery's
 * pictures), the accent it shows once Sections has kept touching sections apart, and its number
 * in the page's "01 / Work" labels, null for sections that show none.
 */
final readonly class Section
{
    /** @param  list<Item>  $children */
    public function __construct(public Item $block, public array $children, public string $accent, public ?int $number = null) {}

    /** The number as the labels show it: 01, 02… */
    public function label(): string
    {
        return sprintf('%02d', $this->number ?? 0);
    }

    /** The section's view: templates/fields/sections/{type}.blade.php. */
    public function view(): string
    {
        return 'templates.fields.sections.'.$this->block->type();
    }

    /** Full class names for the accent cell, so Tailwind's scanner finds them. */
    public function accentClass(): string
    {
        return match ($this->accent) {
            'red' => 'bg-red',
            'blue' => 'bg-blue',
            'yellow' => 'bg-yellow',
            default => 'bg-canvas',
        };
    }
}
