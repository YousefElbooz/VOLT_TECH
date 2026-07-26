<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\AdminService;
use App\Http\Requests\Admin\UpdateStockRequest;

class StockController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function dashboard()
    {
        $products = $this->adminService->getInventoryProducts();
        $lowStockCount = Product::where('stock', '<', 10)->count();
        $outOfStockCount = Product::where('stock', 0)->count();

        return view('staff.stock.dashboard', compact('products', 'lowStockCount', 'outOfStockCount'));
    }

    public function updateStock(UpdateStockRequest $request, $id)
    {
        $product = $this->adminService->updateProductStock($id, (int) $request->stock);
        return redirect()->back()->with('success', "Stock updated for {$product->name} to {$request->stock} units.");
    }
}
