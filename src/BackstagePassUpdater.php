<?php

declare(strict_types=1);

namespace GildedRose;

final class BackstagePassUpdater extends BaseItemUpdater
{
    private const DOUBLE_INCREASE_SELL_IN_THRESHOLD = 11;
    private const TRIPLE_INCREASE_SELL_IN_THRESHOLD = 6;

    protected function updateQualityBeforeSellDate(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::DOUBLE_INCREASE_SELL_IN_THRESHOLD) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < self::TRIPLE_INCREASE_SELL_IN_THRESHOLD) {
            $this->increaseQuality($item);
        }
    }

    protected function updateQualityAfterSellDate(Item $item): void
    {
        $item->quality = 0;
    }
}
