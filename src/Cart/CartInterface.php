<?php

namespace App\Cart;

use App\Entity\Product;

interface CartInterface
{
    public function add(Product $product): void;

    public function remove(int $productId): void;

    public function clear(): void;

    public function getItems(): array;
}
