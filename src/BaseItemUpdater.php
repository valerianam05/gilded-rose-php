<?php

declare(strict_types=1);

namespace GildedRose;

abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    final public function update(Item $item): void
    {
        $this->updateQualityBeforeSellDate($item);
        $this->decreaseSellIn($item);

        if ($item->sellIn < 0) {
            $this->updateQualityAfterSellDate($item);
        }
    }

    abstract protected function updateQualityBeforeSellDate(Item $item): void;

    abstract protected function updateQualityAfterSellDate(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }

    protected function decreaseSellIn(Item $item): void
    {
        $item->sellIn--;
    }
}
