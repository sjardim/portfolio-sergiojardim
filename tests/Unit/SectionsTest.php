<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Layout\Sections;
use LynxCms\Core\Pages\Items\Item;
use PHPUnit\Framework\TestCase;

final class SectionsTest extends TestCase
{
    public function test_indented_blocks_belong_to_the_block_above_them(): void
    {
        $groups = Sections::group([
            $this->block('a', 'brief'), $this->block('b', 'result', depth: 1), $this->block('c', 'result', depth: 1),
            $this->block('d', 'gallery'), $this->block('e', 'picture', depth: 1),
            $this->block('f', 'quote'),
        ]);

        $this->assertSame(
            [['a', ['b', 'c']], ['d', ['e']], ['f', []]],
            array_map(fn (array $group): array => [$group['block']->key(), array_map(fn (Item $child): string => $child->key(), $group['children'])], $groups),
        );
    }

    public function test_switched_off_blocks_are_left_out_and_a_lone_indented_block_stands_alone(): void
    {
        $groups = Sections::group([$this->block('a', 'picture', depth: 1), $this->block('b', 'text', enabled: false), $this->block('c', 'quote')]);

        $this->assertSame(['a', 'c'], array_map(fn (array $group): string => $group['block']->key(), $groups));
    }

    public function test_two_touching_sections_never_show_the_same_accent(): void
    {
        $this->assertSame(['red', 'blue', 'red'], Sections::accents(['red', 'red', 'red']));
        $this->assertSame(['red', 'yellow', 'blue'], Sections::accents(['red', 'red', 'blue']));
        $this->assertSame(['red', 'none', 'red'], Sections::accents(['red', 'none', 'red']));
        $this->assertSame(['blue', 'none'], Sections::accents(['blue', 'none']));
    }

    private function block(string $key, string $type, int $depth = 0, bool $enabled = true): Item
    {
        return new Item(['key' => $key, 'type' => $type, 'enabled' => $enabled, 'depth' => $depth, 'values' => []], []);
    }
}
