<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        foreach ($this->items as $item) {
            if (! ($item instanceof Item)) {
                throw new \InvalidArgumentException('Every inventory entry must be an Item.');
            }
        }
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            ItemUpdaterFactory::createFor($item)->update($item);
        }
    }
}
