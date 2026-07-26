<?php

namespace App\Http\Controllers;

use App\Http\Requests\Shop\ShopIndexRequest;
use App\Services\ShopService;
use App\Models\Category;

class ShopController extends Controller
{
    protected $shopService;

    public function __construct(ShopService $shopService)
    {
        $this->shopService = $shopService;
    }

    public function index(ShopIndexRequest $request)
    {
        $products = $this->shopService->getShopData($request->all());
        $categories = Category::all();

        return view('shop', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $data = $this->shopService->getProductData($slug);
            
        return view('product', $data);
    }
}
