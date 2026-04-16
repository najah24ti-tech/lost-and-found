<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\AdminNotification;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // === Tambahkan Notifikasi Admin Login ===
            if ($user->role === 'admin') {
                AdminNotification::create([
                    'title'   => 'Login Admin',
                    'message' => 'Admin ' . $user->name . ' melakukan login pada ' . now()->format('d M Y H:i'),
                ]);
            }

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/user/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // =====================================================
    //               🔵 GOOGLE LOGIN (SOCIALITE)
    // =====================================================

    public function redirectToGoogle() {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])       // ⚠ WAJIB untuk bisa pilih akun kembali!
            ->stateless()
            ->redirectUrl(config('services.google.redirect'))
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')
            ->stateless()
            ->setHttpClient(new \GuzzleHttp\Client([
                'verify' => false,
            ]))
            ->user();

        $user = User::where('email', $googleUser->email)->first();

        if (!$user) {
            $user = User::create([
                'name'      => $googleUser->name,
                'email'     => $googleUser->email,
                'password'  => bcrypt('google-login-' . uniqid()),
                'role'      => 'user',
            ]);
        }

        Auth::login($user);

        // === Tambahkan Notifikasi Admin Login Google ===
        if ($user->role === 'admin') {
            AdminNotification::create([
                'title'   => 'Login Admin (Google)',
                'message' => 'Admin ' . $user->name . ' login via Google pada ' . now()->format('d M Y H:i'),
            ]);
        }

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/user/dashboard');
        }
    }
}
