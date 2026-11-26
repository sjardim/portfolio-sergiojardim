<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Layout\WorkGrid;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WorkGridTest extends TestCase
{
    public function test_it_reproduces_the_designed_home_page(): void
    {
        $grid = WorkGrid::arrange(['wide', 'medium', 'narrow', 'medium'], withLink: true);

        $this->assertSame([
            'col-span-4 lg:col-span-7',
            'col-span-2 lg:col-span-5',
            'col-span-2 lg:col-span-4',
            'col-span-4 lg:col-span-5',
        ], $grid['cards']);
        $this->assertSame('col-span-4 lg:col-span-3', $grid['link']);
    }

    /** @param  list<string>  $sizes */
    #[DataProvider('choices')]
    public function test_every_desktop_row_adds_up_to_twelve_columns(array $sizes, bool $withLink): void
    {
        $grid = WorkGrid::arrange($sizes, $withLink);
        $spans = array_map(fn (string $classes): int => (int) substr($classes, strrpos($classes, '-') + 1), [...$grid['cards'], ...array_filter([$grid['link']])]);

        $this->assertSame(0, array_sum($spans) % 12, implode(' ', $sizes));
        $this->assertSame(0, array_sum(array_map(fn (string $classes): int => (int) substr($classes, 9, 1), $grid['cards'])) % 4, 'mobile rows of 4');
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
        $this->assertSame(['col-span-4 lg:col-span-7', 'col-span-4 lg:col-span-5'], WorkGrid::arrange(['wide', 'wide'])['cards']);
    }

    public function test_the_link_gets_its_own_row_when_less_than_three_columns_are_left(): void
    {
        $grid = WorkGrid::arrange(['medium', 'medium'], withLink: true);

        $this->assertSame(['col-span-2 lg:col-span-5', 'col-span-2 lg:col-span-7'], $grid['cards']);
        $this->assertSame('col-span-4 lg:col-span-12', $grid['link']);
    }

    public function test_a_half_card_without_a_partner_takes_the_whole_mobile_row(): void
    {
        $this->assertSame('col-span-4 lg:col-span-12', WorkGrid::arrange(['medium'])['cards'][0]);
    }
}
