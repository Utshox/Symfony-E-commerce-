<?php

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// Controller for product listing and product detail pages.
// Simple, easy-to-read actions for demo purposes.
class ProductController extends AbstractController
{
    // List products: GET /products
    #[Route('/products', name: 'product_list')]
    public function list(EntityManagerInterface $em): Response
    {
        $products = $em->getRepository(Product::class)->findBy([], ['createdAt' => 'DESC']);

        return $this->render('product/list.html.twig', [
            'products' => $products,
        ]);
    }

    // Show a single product: GET /products/{id}
    #[Route('/products/{id}', name: 'product_show', requirements: ['id' => '\\d+'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}
