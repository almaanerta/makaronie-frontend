<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    private function backend(Request $request)
    {
        $token = $request->session()->get('makaronie_api_token');

        if (! $token) {
            return null;
        }

        return Http::withToken($token)
            ->acceptJson()
            ->timeout(15);
    }

    public function shippingOptions(Request $request)
    {
        $api = $this->backend($request);

        if (! $api) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $response = $api->get(
            config('services.makaronie_api.url') . '/shipping/options'
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    public function store(Request $request)
    {
        $api = $this->backend($request);

        if (! $api) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $response = $api->post(
            config('services.makaronie_api.url') . '/checkout',
            $request->only([
                'recipient_name',
                'phone',
                'address',
                'city',
                'province',
                'postal_code',
                'courier_id',
            ])
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
    
    public function pay(Request $request, $order)
{
    $api = $this->backend($request);

    if (! $api) {
        return response()->json([
            'message' => 'Silakan login terlebih dahulu.',
        ], 401);
    }

    $response = $api->post(
        config('services.makaronie_api.url') . '/orders/' . $order . '/pay'
    );

    return response()->json(
        $response->json(),
        $response->status()
    );
}

// TAMBAHKAN FUNGSI SYNC DI SINI
public function sync(Request $request, $order)
{
    $api = $this->backend($request);

    if (! $api) {
        return response()->json([
            'message' => 'Silakan login terlebih dahulu.',
        ], 401);
    }

    $response = $api->post(
        config('services.makaronie_api.url') . '/orders/' . $order . '/sync'
    );

    return response()->json(
        $response->json(),
        $response->status()
    );
}

public function provinces()
{
    $response = Http::timeout(15)->get(
        'https://wilayah.id/api/provinces.json'
    );

    return response()->json(
        $response->json(),
        $response->status()
    );
}

public function regencies($code)
{
    $response = Http::timeout(15)->get(
        'https://wilayah.id/api/regencies/' . $code . '.json'
    );

    return response()->json(
        $response->json(),
        $response->status()
    );
}
}
