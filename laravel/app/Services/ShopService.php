<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class ShopService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getShopData(array $filters)
    {
        return $this->productRepository->getFilteredProducts($filters);
    }

    public function getProductData(string $slug)
    {
        $product = $this->productRepository->findBySlug($slug);

        // If product is deactivated/hidden and current user is not admin, deny access
        $user = auth()->user();
        $isAdmin = $user && ($user->hasRole('admin') || $user->isAdmin());

        if (!$product->is_active && !$isAdmin) {
            abort(404, 'PRODUCT IS DEACTIVATED OR NOT AVAILABLE.');
        }

        $relatedProducts = $this->productRepository->getRelatedProducts($product->id);

        return [
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ];
    }
}
