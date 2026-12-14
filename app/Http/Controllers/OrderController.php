<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'items' => $validated['items'],
            'total_price' => $validated['total_price'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil disimpan!',
            'order_id' => $order->id,
        ], 201);
    }

   public function index(Request $request)
{
    $token = session('makaronie_api_token');

    $response = Http::withToken($token)
        ->get(config('services.makaronie_api.url') . '/orders');

    if (! $response->successful()) {
        return back()->with('error', 'Gagal mengambil riwayat pesanan.');
    }

    $orders = $response->json('data') ?? [];

    return view('orders.index', compact('orders'));
}
}