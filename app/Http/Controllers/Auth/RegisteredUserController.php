<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
   public function create()
{
    // KODE LAMA (Inertia):
    // return Inertia::render('Auth/Register');

    // KODE BARU (Blade):
    return view('auth.register');
}

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'], // Validasi tetap pakai 'name' dari form
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'no_hp' => ['required', 'numeric', 'min:10'],
    ]);

    $user = User::create([
        'name' => $request->name,  // PENTING: Kiri 'nama' (Database), Kanan 'name' (Form Input)
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'customer', // Set default jadi customer saat daftar
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}
