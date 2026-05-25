<?php

namespace App\Cart;

use App\Repository\ProductRepository;

class CartHandler
{
    public function __construct(
        private CartInterface $cart,
        private ProductRepository $productRepository
    ) {
    }

    public function add(int $productId): void
    {
        $product = $this->productRepository->find($productId);

        if ($product) {
            $this->cart->add($product);
        }
    }

    public function remove(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function clear(): void
    {
        $this->cart->clear();
    }

    public function getCartDetails(): array
    {
        $details = [];
        $total = 0;

        foreach ($this->cart->getItems() as $productId => $quantity) {
            $product = $this->productRepository->find($productId);

            if (!$product) {
                continue;
            }

            $subtotal = $product->getPrice() * $quantity;
            $total += $subtotal;

            $details[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return [
            'items' => $details,
            'total' => $total,
        ];
    }
}
