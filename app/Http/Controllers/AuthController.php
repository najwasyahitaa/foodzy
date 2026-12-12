<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mengambil alamat halaman tujuan yang aman
    private function getRedirect(Request $request)
    {
        $redirect = $request->input('redirect')
            ?? $request->query('redirect');

        if (
            is_string($redirect) &&
            str_starts_with($redirect, '/') &&
            !str_starts_with($redirect, '//')
        ) {
            return $redirect;
        }

        return null;
    }

    // Menampilkan halaman registrasi
    public function register(Request $request)
    {
        return view('landing.auth.register', [
            'redirect' => $this->getRedirect($request),
        ]);
    }

    // Menyimpan akun pelanggan
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $this->getRedirect($request);

        if ($redirect) {
            return redirect()->to($redirect)
                ->with('success', 'Registrasi berhasil. Selamat datang!');
        }

        return redirect()->route('home')
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    // Menampilkan halaman login
    public function login(Request $request)
    {
        if ($request->filled('menu_id')) {
            $request->validate([
                'menu_id' => 'required|integer|exists:menu,id',
                'quantity' => 'required|integer|min:1|max:99',
            ]);

            session()->put('pending_cart', [
                'menu_id' => $request->menu_id,
                'quantity' => $request->quantity,
            ]);
        }

        return view('landing.auth.login');
    }

    // Memproses login
    public function loginStore(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if ($request->session()->has('pending_cart') && Auth::user()->role === 'pelanggan') {
                return redirect()->route('cart.complete');
            }

            $destination = match (Auth::user()->role) {
                'admin' => route('admin.dashboard'),
                'kurir' => route('courier.pesanan.index'),
                default => route('home'),
            };

            return redirect()->to($destination)->with('success', 'Berhasil login.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    // Logout pelanggan
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Berhasil logout.');
    }
}
