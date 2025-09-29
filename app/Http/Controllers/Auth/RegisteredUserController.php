<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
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
        'nim' => ['required', 'string', 'max:20', 'unique:users'],
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // ✅ cek apakah nim ada di tabel mahasiswa
    $mhs = \App\Models\Mahasiswa::where('nim', $request->nim)->first();
    if (!$mhs) {
        return back()->withErrors(['nim' => 'NIM tidak terdaftar di database mahasiswa.'])->withInput();
    }

    $user = User::create([
        'nim' => $request->nim,
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user', // default role mahasiswa
    ]);

    event(new Registered($user));

    return redirect()->route('login')->with('success', 'Account created. Please login.');
}
}