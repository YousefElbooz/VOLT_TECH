<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AdminService;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Http\Requests\Admin\UpdateStockRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\ReplaceAssetRequest;

class AdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function dashboard()
    {
        $data = $this->adminService->getDashboardData();
        return view('admin.dashboard', $data);
    }

    public function inventory()
    {
        $products = $this->adminService->getInventoryProducts();
        return view('admin.inventory', compact('products'));
    }

    public function updateStock(UpdateStockRequest $request, $id)
    {
        $product = $this->adminService->updateProductStock($id, (int) $request->stock);
        return redirect()->back()->with('success', "Stock updated for {$product->name} to {$request->stock} units.");
    }

    public function orders()
    {
        $orders = $this->adminService->getPaginatedOrders(15);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(UpdateOrderStatusRequest $request, $id)
    {
        $refundedAmount = $request->filled('refunded_amount') ? (float) $request->refunded_amount : null;
        $order = $this->adminService->updateOrderStatus($id, $request->status, $refundedAmount);

        return redirect()->back()->with('success', "Order #{$order->tracking_reference} status updated to {$request->status}. Refunded Amount: \${$order->refunded_amount}");
    }

    public function customers()
    {
        $customers = $this->adminService->getCustomers();
        return view('admin.customers', compact('customers'));
    }

    public function vault(Request $request)
    {
        $products = $this->adminService->getVaultProducts($request->input('search'));
        return view('admin.vault', compact('products'));
    }

    public function replaceAsset(ReplaceAssetRequest $request, $id)
    {
        $result = $this->adminService->replaceAsset($id, $request->validated(), $request->file('image_file'));

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->withErrors(['image_file' => $result['message']]);
    }

    public function productsIndex(Request $request)
    {
        $editId = $request->filled('edit') ? (int) $request->edit : null;
        $data = $this->adminService->getProductsIndexData($editId);
        return view('admin.products', $data);
    }

    public function storeProduct(StoreProductRequest $request)
    {
        $product = $this->adminService->storeProduct($request->validated(), $request->file('image_file'));
        return redirect()->back()->with('success', "PRODUCT '{$product->name}' CREATED SUCCESSFULLY!");
    }

    public function updateProduct(UpdateProductRequest $request, $id)
    {
        $product = $this->adminService->updateProduct($id, $request->validated(), $request->file('image_file'));
        return redirect()->route('admin.products.index')->with('success', "PRODUCT '{$product->name}' UPDATED SUCCESSFULLY!");
    }

    public function deleteProduct($id)
    {
        $deletedName = $this->adminService->deleteProduct($id);
        return redirect()->back()->with('success', "PRODUCT '{$deletedName}' DELETED SUCCESSFULLY!");
    }

    public function activityLog(Request $request)
    {
        $data = $this->adminService->getActivityLogData($request->all());
        return view('admin.activity', $data);
    }

    public function exportActivityCsv()
    {
        return $this->adminService->exportActivityCsv();
    }

    public function toggleProductStatus($id)
    {
        $product = $this->adminService->toggleProductVisibility((int) $id);
        $statusLabel = $product->is_active ? 'ACTIVATED (VISIBLE)' : 'HIDDEN (DEACTIVATED)';
        return redirect()->back()->with('success', "PRODUCT '{$product->name}' STATUS UPDATED TO {$statusLabel}!");
    }

    public function reviewsIndex()
    {
        $data = $this->adminService->getReviewsIndexData(15);
        return view('admin.reviews', $data);
    }
}
