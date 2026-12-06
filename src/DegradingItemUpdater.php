<?php

declare(strict_types=1);

namespace GildedRose;

final class DegradingItemUpdater extends BaseItemUpdater
{
    public function __construct(
        private int $qualityLossPerPhase = 1
    ) {
        if ($this->qualityLossPerPhase < 1) {
            throw new \InvalidArgumentException('Quality loss per phase must be positive.');
        }
    }

    protected function updateQualityBeforeSellDate(Item $item): void
    {
        $this->degradeQuality($item);
    }

    protected function updateQualityAfterSellDate(Item $item): void
    {
        $this->degradeQuality($item);
    }

    private function degradeQuality(Item $item): void
    {
        for ($i = 0; $i < $this->qualityLossPerPhase; $i++) {
            $this->decreaseQuality($item);
        }
    }
}
