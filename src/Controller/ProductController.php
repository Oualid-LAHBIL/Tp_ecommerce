<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/products')]
class ProductController extends AbstractController
{
    #[Route('/all', name: 'app_product_all', priority: 10)]
    public function all(ProductRepository $productRepository): Response
    {
        return $this->render('product/list.html.twig', [
            'title' => 'Tous les produits',
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/category/{slug}', name: 'app_product_category')]
    public function byCategory(Category $category, ProductRepository $productRepository): Response
    {
        return $this->render('product/list.html.twig', [
            'title' => $category->getName(),
            'products' => $productRepository->findByCategory($category),
        ]);
    }

    #[Route('/{id}', name: 'app_product_show', requirements: ['id' => '\d+'])]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function categories(CategoryRepository $categoryRepository): Response
    {
        return $this->render('product/categories.html.twig', [
            'categories' => $categoryRepository->findForMenu(),
        ]);
    }
}
