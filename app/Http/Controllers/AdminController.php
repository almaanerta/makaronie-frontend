<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $orders = Order::latest()->get();

        $products = Product::orderBy('category')
            ->orderBy('variant')
            ->get();

        return view('admin.dashboard', compact('orders', 'products'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function updateStock(Request $request, Product $product)
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update([
            'stock' => $validated['stock'],
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Stok produk berhasil diperbarui!');
    }
}