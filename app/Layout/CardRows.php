<?php

declare(strict_types=1);

namespace App\Layout;

/**
 * Turns the width an editor chose for each card (wide, medium or narrow) into column spans that
 * fill every row, so a work grid or a gallery holds whatever the editor picks.
 *
 * - From lg up, rows have 12 columns: wide 7, medium 5, narrow 4. A card that doesn't fit what is
 *   left of a row takes the largest width that does; when not even a narrow card fits, the row's
 *   last card grows to fill it.
 * - A closing link (such as "All projects") ends the last row when 3 or more columns are left, and
 *   takes what is left. Otherwise the last card fills its row and the link gets a row of its own.
 * - On mobile, rows have 4 columns: wide cards take all 4, the others 2. A half card with no
 *   partner beside it takes all 4, so no row ends with an empty cell.
 * - One lead picture per row sets the row's height (DESIGN.md §4): the first card of each lg row
 *   keeps a proportion and the others stretch to it: 21:9 when it fills the row alone, 16:9 from 7
 *   columns, 4:3 below. On mobile, full rows are 16:9 and halves square.
 *
 * Class names are written out in full, so Tailwind's scanner finds them (DESIGN.md §5, rule 6).
 */
final class CardRows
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

    private const array MOBILE_PICTURES = [2 => 'aspect-square', 4 => 'aspect-video'];

    /**
     * @param  list<string>  $sizes  each card's width, in order: wide, medium or narrow (anything else reads as medium)
     * @return array{cards: list<array{span: string, picture: string}>, link: string|null} each card's classes, and the link's when asked for
     */
    public static function arrange(array $sizes, bool $withLink = false): array
    {
        $desktop = self::desktop($sizes, $withLink);
        $mobile = self::mobile($sizes);
        $cards = [];

        foreach ($desktop['cards'] as $index => [$lg, $isLead]) {
            $cards[] = [
                'span' => self::MOBILE_SPANS[$mobile[$index]].' '.self::LG_SPANS[$lg],
                'picture' => self::MOBILE_PICTURES[$mobile[$index]].' '.self::leadPicture($lg, $isLead),
            ];
        }

        return [
            'cards' => $cards,
            'link' => $withLink ? self::MOBILE_SPANS[4].' '.self::LG_SPANS[$desktop['link']] : null,
        ];
    }

    private static function leadPicture(int $span, bool $isLead): string
    {
        return match (true) {
            ! $isLead => 'lg:aspect-auto',
            $span === self::COLUMNS => 'lg:aspect-[21/9]',
            $span >= self::WIDTHS['wide'] => 'lg:aspect-video',
            default => 'lg:aspect-[4/3]',
        };
    }

    /**
     * @param  list<string>  $sizes
     * @return array{cards: list<array{int, bool}>, link: int} each card's span and whether it starts its row
     */
    private static function desktop(array $sizes, bool $withLink): array
    {
        $cards = [];
        $used = 0;

        foreach ($sizes as $size) {
            $span = self::WIDTHS[$size] ?? self::WIDTHS['medium'];
            $left = self::COLUMNS - $used;

            if ($span > $left && $left >= self::NARROWEST) {
                $span = max(array_filter(self::WIDTHS, fn (int $width): bool => $width <= $left));
            } elseif ($span > $left) {
                $cards[array_key_last($cards)][0] += $left;
                $used = 0;
            }

            $cards[] = [$span, $used === 0];
            $used = ($used + $span) % self::COLUMNS;
        }

        $left = $used === 0 ? 0 : self::COLUMNS - $used;

        if ($withLink && $left >= self::LINK_MIN) {
            return ['cards' => $cards, 'link' => $left];
        }

        if ($left > 0) {
            $cards[array_key_last($cards)][0] += $left;
        }

        return ['cards' => $cards, 'link' => self::COLUMNS];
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
