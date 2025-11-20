<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller; // Pastikan ini ada jika menggunakan Laravel terbaru

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Login (GET /login)
    public function showLogin()
    {
        // View yang dicari: resources/views/auth/login.blade.php
        return view('auth.login');
    }

    // 2. Menampilkan Halaman Register (GET /register)
    public function showRegister()
    {
        // View yang dicari: resources/views/auth/register.blade.php
        return view('auth.register');
    }

    // 3. Proses Pendaftaran Akun (POST /register)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Otomatis login setelah register
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    // 4. Proses Login (POST /login)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Kredensial tidak cocok.'])->onlyInput('email');
    }

    // 5. Proses Logout (POST /logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}