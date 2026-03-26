<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Berhasil: Kirim URL redirect dalam JSON
            if (Auth::user()->is_admin) {
                $redirectUrl = route('dashboard'); // Admin ke Dashboard
            } else {
                $redirectUrl = route('home');      // User biasa ke Home
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil!',
                'redirect' => $redirectUrl
            ]);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Periksa kembali data anda',
            ]);
        }

        // Gagal: Kembalikan error 422 (Unprocessable Entity)
        return response()->json([
            'status' => 'error',
            'errors' => [
                'email' => ['Email atau password salah.']
            ]
        ], 422);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // 2. Invalidasi session PHP (menghapus semua data session)
        $request->session()->invalidate();

        // 3. Regenerate CSRF token (keamanan untuk session berikutnya)
        $request->session()->regenerateToken();

        // 4. Redirect user kembali ke halaman login atau home
        return redirect('/');
    }
}
