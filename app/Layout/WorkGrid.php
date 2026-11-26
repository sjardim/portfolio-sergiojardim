<?php

declare(strict_types=1);

namespace App\Layout;

/**
 * Turns the width an editor chose for each project card (wide, medium or narrow) into column spans
 * that fill every row of the work grid, so the composition holds whatever the editor picks.
 *
 * - From lg up, rows have 12 columns: wide 7, medium 5, narrow 4. A card that doesn't fit what is
 *   left of a row takes the largest width that does; when not even a narrow card fits, the row's
 *   last card grows to fill it.
 * - The "All projects" link closes the last row when 3 or more columns are left, and takes what is
 *   left. Otherwise the last card fills its row and the link gets a row of its own.
 * - On mobile, rows have 4 columns: wide cards take all 4, the others 2. A half card with no
 *   partner beside it takes all 4, so no row ends with an empty cell.
 *
 * Class names are written out in full, so Tailwind's scanner finds them (DESIGN.md §5, rule 6).
 */
final class WorkGrid
{
    public const array WIDTHS = ['wide' => 7, 'medium' => 5, 'narrow' => 4];

    private const int COLUMNS = 12;

    private const int LINK_MIN = 3;

    private const int NARROWEST = 4;

    private const array LG_SPANS = [
        3 => 'lg:col-span-3', 4 => 'lg:col-span-4', 5 => 'lg:col-span-5', 6 => 'lg:col-span-6',
        7 => 'lg:col-span-7', 8 => 'lg:col-span-8', 9 => 'lg:col-span-9', 10 => 'lg:col-span-10',
        11 => 'lg:col-span-11', 12 => 'lg:col-span-12',
    ];

    private const array MOBILE_SPANS = [2 => 'col-span-2', 4 => 'col-span-4'];

    /**
     * @param  list<string>  $sizes  each card's width, in order: wide, medium or narrow (anything else reads as medium)
     * @return array{cards: list<string>, link: string|null} the classes of each card, and of the link when asked for
     */
    public static function arrange(array $sizes, bool $withLink = false): array
    {
        $desktop = self::desktop($sizes, $withLink);
        $mobile = self::mobile($sizes);
        $cards = array_map(fn (int $lg, int $small): string => self::MOBILE_SPANS[$small].' '.self::LG_SPANS[$lg], $desktop['cards'], $mobile);

        return [
            'cards' => $cards,
            'link' => $withLink ? self::MOBILE_SPANS[4].' '.self::LG_SPANS[$desktop['link']] : null,
        ];
    }

    /**
     * @param  list<string>  $sizes
     * @return array{cards: list<int>, link: int}
     */
    private static function desktop(array $sizes, bool $withLink): array
    {
        $spans = [];
        $used = 0;

        foreach ($sizes as $size) {
            $span = self::WIDTHS[$size] ?? self::WIDTHS['medium'];
            $left = self::COLUMNS - $used;

            if ($span > $left && $left >= self::NARROWEST) {
                $span = max(array_filter(self::WIDTHS, fn (int $width): bool => $width <= $left));
            } elseif ($span > $left) {
                $spans[array_key_last($spans)] += $left;
                $used = 0;
            }

            $spans[] = $span;
            $used = ($used + $span) % self::COLUMNS;
        }

        $left = $used === 0 ? 0 : self::COLUMNS - $used;

        if ($withLink && $left >= self::LINK_MIN) {
            return ['cards' => $spans, 'link' => $left];
        }

        if ($left > 0) {
            $spans[array_key_last($spans)] += $left;
        }

        return ['cards' => $spans, 'link' => self::COLUMNS];
    }

    /**
     * @param  list<string>  $sizes
     * @return list<int>
     */
    private static function mobile(array $sizes): array
    {
        $spans = array_map(fn (string $size): int => $size === 'wide' ? 4 : 2, $sizes);

        foreach ($spans as $index => $span) {
            $isOpenHalf = $span === 2 && ($spans[$index + 1] ?? 4) !== 2;
            $startsRow = array_sum(array_slice($spans, 0, $index)) % 4 === 0;

            if ($isOpenHalf && $startsRow) {
                $spans[$index] = 4;
            }
        }

        return $spans;
    }
}
