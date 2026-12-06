<?php

declare(strict_types=1);

namespace GildedRose;

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityBeforeSellDate(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateQualityAfterSellDate(Item $item): void
    {
        $this->increaseQuality($item);
    }
}
