<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['pageTitle' => 'Masuk ke SuroFood']);
    }

    public function authenticate(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar.',
        ];

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], $messages);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'mitra' => redirect()->route('mitra.foods.index'),
                'komunitas' => redirect()->route('komunitas.index'),
                default => redirect()->route('umum.index'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register', ['pageTitle' => 'Buat Akun SuroFood']);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:mitra,umum,komunitas',
            'name' => 'required|string|max:255',
            'district' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'whatsapp' => 'required|string|max:20',
            'address' => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            ...$data,
            'password' => bcrypt($data['password']),
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
