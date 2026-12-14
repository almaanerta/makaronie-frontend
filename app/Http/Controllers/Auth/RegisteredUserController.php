<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $response = Http::timeout(15)->post(
            config('services.makaronie_api.url') . '/register',
            [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
            ]
        );

        if (! $response->successful()) {
            $message = $response->json('message')
                ?? 'Registrasi gagal. Silakan coba lagi.';

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        $data = $response->json();

       $user = User::firstOrCreate(
    ['email' => $request->email],
    [
        'name' => $request->name,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => 'customer',
    ]
);

if ($user->wasRecentlyCreated) {
    event(new Registered($user));
}

        $request->session()->put('makaronie_api_token', $data['token']);

        event(new Registered($user));

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/');
    }
}
