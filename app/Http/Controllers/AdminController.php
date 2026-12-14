<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    /**
     * Memastikan hanya admin yang bisa mengakses halaman.
     */
    private function checkAdmin()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    /**
     * Menghubungkan frontend dengan API backend.
     */
    private function api(Request $request)
    {
        $token = $request->session()->get('makaronie_api_token');

        if (!$token) {
            return null;
        }

        return Http::withToken($token)
            ->acceptJson()
            ->timeout(15);
    }

    /**
     * URL dasar API backend.
     */
    private function apiUrl($endpoint)
    {
        return rtrim(config('services.makaronie_api.url'), '/') . $endpoint;
    }

    /**
     * Dashboard admin.
     */
    
public function index(Request $request)
{
    $this->checkAdmin();

    $api = $this->api($request);

    if (!$api) {
        return redirect('/')
            ->with('error', 'Token login tidak ditemukan. Silakan login kembali.');
    }

    $productsResponse = $api->get(
        $this->apiUrl('/admin/products')
    );

    $productData = $productsResponse->successful()
        ? $productsResponse->json('data', $productsResponse->json() ?? [])
        : [];

    $products = collect($productData);

    $ordersResponse = $api->get(
        $this->apiUrl('/admin/orders')
    );

    $orderData = $ordersResponse->successful()
        ? $ordersResponse->json('data', $ordersResponse->json() ?? [])
        : [];

    $orders = collect($orderData);

    return view('admin.dashboard', compact('products', 'orders'));
}


    /**
     * Halaman produk.
     */
    public function products(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/products'), [
            'search' => $request->query('search'),
            'category_id' => $request->query('category_id'),
            'page' => $request->query('page', 1),
        ]);

        $products = $response->successful()
            ? $response->json()
            : ['data' => []];

        return view('admin.products', compact('products'));
    }

    /**
     * Halaman kategori.
     */
    public function categories(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/categories'));

        $categories = $response->successful()
            ? $response->json()
            : [];

       return view('admin.categories', compact('categories'));
    }

    /**
     * Halaman harga dan stok.
     */
    public function stock(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/products'), [
            'page' => $request->query('page', 1),
        ]);

        $products = $response->successful()
            ? $response->json()
            : ['data' => []];

        return view('admin.stock', compact('products'));
    }

    /**
     * Halaman daftar pesanan.
     */
    public function orders(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/orders'), [
            'search' => $request->query('search'),
            'status' => $request->query('status'),
            'shipping_status' => $request->query('shipping_status'),
            'page' => $request->query('page', 1),
        ]);

        $orders = $response->successful()
            ? $response->json()
            : ['data' => []];

        return view('admin.orders', compact('orders'));
    }

    /**
     * Detail pesanan.
     */
    public function showOrder(Request $request, $order)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get(
            $this->apiUrl('/admin/orders/' . $order)
        );

        if (!$response->successful()) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'Detail pesanan tidak dapat ditemukan.');
        }

        $order = $response->json();

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Mengubah status pengiriman pesanan.
     */
    public function updateShipping(Request $request, $order)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'shipping_status' => 'required|in:not_shipped,packed,shipped,delivered',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $api = $this->api($request);

        if (!$api) {
            return back()->with('error', 'Silakan login kembali.');
        }

        $response = $api->put(
            $this->apiUrl('/admin/orders/' . $order . '/shipping'),
            $validated
        );

        if (!$response->successful()) {
            return back()->with(
                'error',
                $response->json('message') ?? 'Status pengiriman gagal diperbarui.'
            );
        }

        return back()->with(
            'success',
            'Status pengiriman berhasil diperbarui!'
        );
    }

    /**
     * Halaman pembayaran.
     */
    public function payments(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/payments'), [
            'transaction_status' => $request->query('transaction_status'),
            'page' => $request->query('page', 1),
        ]);

        $payments = $response->successful()
            ? $response->json()
            : ['data' => []];

        return view('admin.payments', compact('payments'));
    }

    /**
     * Halaman kurir.
     */
    public function couriers(Request $request)
    {
        $this->checkAdmin();

        $api = $this->api($request);

        if (!$api) {
            return redirect('/')->with('error', 'Silakan login kembali.');
        }

        $response = $api->get($this->apiUrl('/admin/couriers'));

        $couriers = $response->successful()
            ? $response->json()
            : [];

        return view('admin.couriers.index', compact('couriers'));
    }
}
