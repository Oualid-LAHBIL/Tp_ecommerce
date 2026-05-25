<?php

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const KEY = 'cart';

    public function __construct(private RequestStack $requestStack)
    {
    }

    public function add(Product $product): void
    {
        $cart = $this->read();
        $id = $product->getId();

        if (!isset($cart[$id])) {
            $cart[$id] = 0;
        }

        $cart[$id]++;
        $this->write($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->read();
        unset($cart[$productId]);
        $this->write($cart);
    }

    public function clear(): void
    {
        $this->write([]);
    }

    public function getItems(): array
    {
        return $this->read();
    }

    private function read(): array
    {
        return $this->requestStack->getSession()->get(self::KEY, []);
    }

    private function write(array $cart): void
    {
        $this->requestStack->getSession()->set(self::KEY, $cart);
    }
}
