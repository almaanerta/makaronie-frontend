<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $response = Http::timeout(15)->post(
            config('services.makaronie_api.url') . '/login',
            [
                'email' => $request->email,
                'password' => $request->password,
            ]
        );

        if (! $response->successful()) {
            RateLimiter::hit($request->throttleKey());

            throw ValidationException::withMessages([
                'email' => $response->json('message')
                    ?? 'Email atau password salah.',
            ]);
        }

        $data = $response->json();
        $apiUser = $data['user'];

        $user = User::firstOrNew([
            'email' => $apiUser['email'],
        ]);

        $user->name = $apiUser['name'];
        $user->phone = $apiUser['phone'] ?? null;
        $user->role = $apiUser['role'] ?? 'customer';
        $user->password = Hash::make($request->password);
        $user->save();

        $request->session()->put(
            'makaronie_api_token',
            $data['token']
        );

        RateLimiter::clear($request->throttleKey());

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $token = $request->session()->get('makaronie_api_token');

        if ($token) {
            try {
                Http::withToken($token)
                    ->timeout(10)
                    ->post(config('services.makaronie_api.url') . '/logout');
            } catch (\Throwable $e) {
                // Tetap lanjutkan logout Frontend.
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}