<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Session\SessionInterface;

// A minimal session-backed cart service for demo purposes.
// Stores cart as [productId => quantity] in session under key 'cart'.
class CartService
{
    private SessionInterface $session;
    private const CART_KEY = 'cart';

    public function __construct(SessionInterface $session)
    {
        $this->session = $session;
    }

    // Add quantity to product in cart
    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->session->get(self::CART_KEY, []);
        if (!isset($cart[$productId])) {
            $cart[$productId] = 0;
        }
        $cart[$productId] += $quantity;

        $this->session->set(self::CART_KEY, $cart);
    }

    // Remove product from cart
    public function remove(int $productId): void
    {
        $cart = $this->session->get(self::CART_KEY, []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $this->session->set(self::CART_KEY, $cart);
        }
    }

    // Get raw cart items [id => qty]
    public function getCart(): array
    {
        return $this->session->get(self::CART_KEY, []);
    }

    public function clear(): void
    {
        $this->session->remove(self::CART_KEY);
    }
}
