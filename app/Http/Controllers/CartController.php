<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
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

    public function index(Request $request)
    {
        $api = $this->backend($request);

        if (! $api) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $response = $api->get(
            config('services.makaronie_api.url') . '/cart'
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
            config('services.makaronie_api.url') . '/cart',
            $request->only([
                'variant_id',
                'quantity',
                'daun_jeruk',
            ])
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    public function update(Request $request, int $item)
    {
        $api = $this->backend($request);

        if (! $api) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $response = $api->put(
            config('services.makaronie_api.url') . '/cart/' . $item,
            $request->only(['quantity'])
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    public function destroy(Request $request, int $item)
    {
        $api = $this->backend($request);

        if (! $api) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $response = $api->delete(
            config('services.makaronie_api.url') . '/cart/' . $item
        );

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
}
