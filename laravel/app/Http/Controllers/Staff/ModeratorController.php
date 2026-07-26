<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Requests\Admin\ReplaceAssetRequest;
use App\Services\AdminService;

class ModeratorController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function dashboard()
    {
        $recentReviews = Review::with(['user', 'product'])->latest()->take(10)->get();
        $badReviewsCount = Review::where('rating', '<=', 3)->count();
        $totalProducts = Product::count();
        $hiddenProducts = Product::where('is_active', false)->count();

        return view('staff.moderator.dashboard', compact('recentReviews', 'badReviewsCount', 'totalProducts', 'hiddenProducts'));
    }

    public function products(Request $request)
    {
        $editId = $request->filled('edit') ? (int) $request->edit : null;
        $data = $this->adminService->getProductsIndexData($editId);
        return view('staff.moderator.products', $data);
    }

    public function storeProduct(StoreProductRequest $request)
    {
        $product = $this->adminService->storeProduct($request->validated(), $request->file('image_file'));
        return redirect()->back()->with('success', "PRODUCT '{$product->name}' CREATED SUCCESSFULLY!");
    }

    public function updateProduct(UpdateProductRequest $request, $id)
    {
        $product = $this->adminService->updateProduct($request->validated(), $request->file('image_file'), $id);
        return redirect()->route('staff.moderator.products')->with('success', "PRODUCT '{$product->name}' UPDATED SUCCESSFULLY!");
    }

    public function deleteProduct($id)
    {
        $deletedName = $this->adminService->deleteProduct($id);
        return redirect()->back()->with('success', "PRODUCT '{$deletedName}' DELETED SUCCESSFULLY!");
    }

    public function toggleProductStatus($id)
    {
        $product = $this->adminService->toggleProductVisibility((int) $id);
        $statusLabel = $product->is_active ? 'ACTIVATED (VISIBLE)' : 'HIDDEN (DEACTIVATED)';
        return redirect()->back()->with('success', "PRODUCT '{$product->name}' STATUS: {$statusLabel}!");
    }

    public function reviews()
    {
        $data = $this->adminService->getReviewsIndexData(15);
        return view('staff.moderator.reviews', $data);
    }

    public function vault(Request $request)
    {
        $products = $this->adminService->getVaultProducts($request->input('search'));
        return view('staff.moderator.vault', compact('products'));
    }

    public function replaceAsset(ReplaceAssetRequest $request, $id)
    {
        $result = $this->adminService->replaceAsset($id, $request->validated(), $request->file('image_file'));

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->withErrors(['image_file' => $result['message']]);
    }
}
