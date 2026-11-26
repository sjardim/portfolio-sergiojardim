<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Layout\CardRows;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CardRowsTest extends TestCase
{
    public function test_it_reproduces_the_designed_home_page(): void
    {
        $rows = CardRows::arrange(['wide', 'medium', 'narrow', 'medium'], withLink: true);

        $this->assertSame(['col-span-4 lg:col-span-7', 'col-span-2 lg:col-span-5', 'col-span-2 lg:col-span-4', 'col-span-4 lg:col-span-5'], array_column($rows['cards'], 'span'));
        $this->assertSame('col-span-4 lg:col-span-3', $rows['link']);
    }

    public function test_the_first_card_of_each_row_sets_the_picture_height(): void
    {
        $rows = CardRows::arrange(['wide', 'medium', 'narrow', 'medium'], withLink: true);

        $this->assertSame([
            'aspect-video lg:aspect-video',
            'aspect-square lg:aspect-auto',
            'aspect-square lg:aspect-[4/3]',
            'aspect-video lg:aspect-auto',
        ], array_column($rows['cards'], 'picture'));
    }

    /** @param  list<string>  $sizes */
    #[DataProvider('choices')]
    public function test_every_row_fills_its_columns(array $sizes, bool $withLink): void
    {
        $rows = CardRows::arrange($sizes, $withLink);
        $spans = array_column($rows['cards'], 'span');
        $desktop = array_map(fn (string $classes): int => (int) substr($classes, strrpos($classes, '-') + 1), [...$spans, ...array_filter([$rows['link']])]);
        $mobile = array_map(fn (string $classes): int => (int) substr($classes, 9, 1), $spans);

        $this->assertSame(0, array_sum($desktop) % 12, 'desktop rows of 12: '.implode(' ', $sizes));
        $this->assertSame(0, array_sum($mobile) % 4, 'mobile rows of 4: '.implode(' ', $sizes));
    }

    /** @return array<string, array{list<string>, bool}> */
    public static function choices(): array
    {
        return [
            'two wide' => [['wide', 'wide'], false],
            'all narrow' => [['narrow', 'narrow', 'narrow', 'narrow', 'narrow'], true],
            'medium pairs' => [['medium', 'medium', 'medium'], false],
            'one card with the link' => [['wide'], true],
            'a full row then the link' => [['narrow', 'narrow', 'narrow'], true],
            'unknown size' => [['huge', 'medium'], false],
        ];
    }

    public function test_a_card_that_does_not_fit_takes_the_largest_width_that_does(): void
    {
        $this->assertSame(['col-span-4 lg:col-span-7', 'col-span-4 lg:col-span-5'], array_column(CardRows::arrange(['wide', 'wide'])['cards'], 'span'));
    }

    public function test_the_link_gets_its_own_row_when_less_than_three_columns_are_left(): void
    {
        $rows = CardRows::arrange(['medium', 'medium'], withLink: true);

        $this->assertSame(['col-span-2 lg:col-span-5', 'col-span-2 lg:col-span-7'], array_column($rows['cards'], 'span'));
        $this->assertSame('col-span-4 lg:col-span-12', $rows['link']);
    }

    public function test_a_card_that_fills_its_row_alone_gets_a_wide_picture(): void
    {
        $this->assertSame('aspect-video lg:aspect-[21/9]', CardRows::arrange(['medium'])['cards'][0]['picture']);
        // On phones the two medium cards pair up, so this one is square there.
        $this->assertSame('aspect-square lg:aspect-[21/9]', CardRows::arrange(['wide', 'medium', 'medium'])['cards'][2]['picture']);
    }

    public function test_a_half_card_without_a_partner_takes_the_whole_mobile_row(): void
    {
        $this->assertSame('col-span-4 lg:col-span-12', CardRows::arrange(['medium'])['cards'][0]['span']);
    }
}
