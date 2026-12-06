<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testConstructorRejectsValuesThatAreNotItems(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new GildedRose([new \stdClass()]);
    }

    /**
     * @dataProvider itemBehaviorCases
     */
    public function testUpdateQualityMatchesCurrentBehavior(
        string $name,
        int $initialSellIn,
        int $initialQuality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = [new Item($name, $initialSellIn, $initialQuality)];
        $gildedRose = new GildedRose($items);

        $gildedRose->updateQuality();

        $this->assertSame($expectedSellIn, $items[0]->sellIn);
        $this->assertSame($expectedQuality, $items[0]->quality);
    }

    public function itemBehaviorCases(): array
    {
        return [
            'ordinary item before sell date' => ['foo', 10, 20, 9, 19],
            'ordinary item on sell date' => ['foo', 0, 10, -1, 8],
            'ordinary item at zero quality' => ['foo', 0, 0, -1, 0],
            'aged brie before sell date' => ['Aged Brie', 2, 0, 1, 1],
            'aged brie on sell date' => ['Aged Brie', 0, 0, -1, 2],
            'aged brie at max quality' => ['Aged Brie', 2, 50, 1, 50],
            'backstage pass at 11 days' => ['Backstage passes to a TAFKAL80ETC concert', 11, 20, 10, 21],
            'backstage pass at 10 days' => ['Backstage passes to a TAFKAL80ETC concert', 10, 20, 9, 22],
            'backstage pass at 6 days' => ['Backstage passes to a TAFKAL80ETC concert', 6, 20, 5, 22],
            'backstage pass at 5 days' => ['Backstage passes to a TAFKAL80ETC concert', 5, 20, 4, 23],
            'backstage pass after concert' => ['Backstage passes to a TAFKAL80ETC concert', 0, 20, -1, 0],
            'backstage pass capped at max quality' => ['Backstage passes to a TAFKAL80ETC concert', 5, 49, 4, 50],
            'sulfuras unchanged' => ['Sulfuras, Hand of Ragnaros', 0, 80, 0, 80],
            'expired sulfuras unchanged' => ['Sulfuras, Hand of Ragnaros', -1, 80, -1, 80],
        ];
    }

    /**
     * @dataProvider conjuredBehaviorCases
     */
    public function testConjuredItemsDegradeTwiceAsFast(
        int $initialSellIn,
        int $initialQuality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = [new Item('Conjured Mana Cake', $initialSellIn, $initialQuality)];
        $gildedRose = new GildedRose($items);

        $gildedRose->updateQuality();

        $this->assertSame($expectedSellIn, $items[0]->sellIn);
        $this->assertSame($expectedQuality, $items[0]->quality);
    }

    public function conjuredBehaviorCases(): array
    {
        return [
            'before sell date loses two quality' => [10, 20, 9, 18],
            'after sell date loses four quality' => [0, 20, -1, 16],
            'quality never drops below zero' => [0, 1, -1, 0],
            'zero quality stays at zero' => [10, 0, 9, 0],
        ];
    }
}
