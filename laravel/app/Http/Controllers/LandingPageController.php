<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ensure default landing page categories exist
        $defaultCategories = [
            ['name' => 'Gaming', 'slug' => 'gaming'],
            ['name' => 'Audio', 'slug' => 'audio'],
            ['name' => 'Mobile', 'slug' => 'mobile'],
            ['name' => 'Computing', 'slug' => 'computing'],
        ];

        foreach ($defaultCategories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], ['name' => $cat['name']]);
        }

        // Fetch categories with active products only
        $categories = Category::with(['products' => function($q) {
            $q->where('products.is_active', true)->latest('products.created_at')->take(4);
        }])->get();

        $flashSaleProducts = Product::where('is_active', true)->latest()->take(4)->get();

        return view('landing', compact('categories', 'flashSaleProducts'));
    }
}
