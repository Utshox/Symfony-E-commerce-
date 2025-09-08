<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// Controller for simple cart interactions: add/remove/show.
class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart_show')]
    public function show(CartService $cartService, EntityManagerInterface $em): Response
    {
        $cart = $cartService->getCart();

        $products = [];
        $total = 0.0;
        if ($cart) {
            $repo = $em->getRepository(Product::class);
            $ids = array_keys($cart);
            $entities = $repo->findBy(['id' => $ids]);
            foreach ($entities as $product) {
                $qty = $cart[$product->getId()] ?? 0;
                $subtotal = (float) $product->getPrice() * $qty;
                $products[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => number_format($subtotal, 2),
                ];
                $total += $subtotal;
            }
        }

        return $this->render('cart/show.html.twig', [
            'items' => $products,
            'total' => number_format($total, 2),
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add', requirements: ['id' => '\\d+'])]
    public function add(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->add($id, 1);
        return $this->redirectToRoute('cart_show');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove', requirements: ['id' => '\\d+'])]
    public function remove(int $id, CartService $cartService): RedirectResponse
    {
        $cartService->remove($id);
        return $this->redirectToRoute('cart_show');
    }
}
