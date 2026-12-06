<?php

declare(strict_types=1);

namespace GildedRose;

final class ConjuredItemUpdater extends BaseItemUpdater
{
    protected function updateQualityBeforeSellDate(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }

    protected function updateQualityAfterSellDate(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
    }
}
