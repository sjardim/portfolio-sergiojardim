<?php

declare(strict_types=1);

namespace App\Layout;

use LynxCms\Core\Fields\Choices\Choice;
use LynxCms\Core\Pages\Items\Item;

/**
 * The sections of a page, as views render them: each block with the blocks indented under it, and
 * an accent that never matches the section before it. Two touching cells of one colour read as one
 * shape (DESIGN.md §2), so when an editor picks the same accent twice in a row, the second moves to
 * the next colour that differs from both neighbours. Editors choose; the composition stays valid.
 */
final class Sections
{
    public const array ACCENTS = ['red', 'blue', 'yellow'];

    /** Sections that show a number in their label, such as "01 / Work", counted in page order. */
    public const array NUMBERED = ['work', 'journal', 'contact', 'brief', 'gallery', 'related'];

    /**
     * @param  iterable<Item>  $items  the matrix's blocks, such as $page->sections
     * @return list<Section>
     */
    public static function of(iterable $items): array
    {
        $groups = self::group($items);
        $accents = self::accents(array_map(fn (array $group): string => self::accentOf($group['block']), $groups));

        $number = 0;
        $sections = [];

        foreach ($groups as $index => $group) {
            $isNumbered = in_array($group['block']->type(), self::NUMBERED, true);
            $sections[] = new Section($group['block'], $group['children'], $accents[$index], $isNumbered ? ++$number : null);
        }

        return $sections;
    }

    /**
     * Enabled blocks, each with the blocks indented under it. An indented block with nothing above
     * it stands on its own.
     *
     * @param  iterable<Item>  $items
     * @return list<array{block: Item, children: list<Item>}>
     */
    public static function group(iterable $items): array
    {
        $groups = [];

        foreach ($items as $item) {
            if (! $item->isEnabled()) {
                continue;
            }

            if ($item->depth() > 0 && $groups !== []) {
                $groups[array_key_last($groups)]['children'][] = $item;

                continue;
            }

            $groups[] = ['block' => $item, 'children' => []];
        }

        return $groups;
    }

    /**
     * The accents to show, given those chosen in order: a chosen accent equal to the one shown
     * before it moves to the first colour that differs from the one before and the one chosen after.
     *
     * @param  list<string>  $chosen  red, blue, yellow or none
     * @return list<string>
     */
    public static function accents(array $chosen): array
    {
        $shown = [];

        foreach ($chosen as $index => $accent) {
            $before = $shown[$index - 1] ?? 'none';

            if ($accent !== 'none' && $accent === $before) {
                $after = $chosen[$index + 1] ?? 'none';
                $accent = array_values(array_diff(self::ACCENTS, [$before, $after]))[0];
            }

            $shown[] = $accent;
        }

        return $shown;
    }

    private static function accentOf(Item $block): string
    {
        $accent = $block->get('accent');

        return $accent instanceof Choice && in_array($accent->value, self::ACCENTS, true) ? $accent->value : 'none';
    }
}
