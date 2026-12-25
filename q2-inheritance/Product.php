<?php
declare(strict_types=1);

// Name: Zephaniah Kwaku Akuffo
// Student ID: 22460437
// Question 2: Inheritance (Campus Shop Products)

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: no subclass can change how the SKU is returned
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if (!($percent >= 0 && $percent <= 100)) {
            throw new InvalidArgumentException('Discount must be from 0 to 100');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
