<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);

        if ($request->ajax()) {
            return response()->json([
                'status'   => 'success',
                'message'  => 'Registrasi berhasil! Mengarahkan ke dashboard...',
                'redirect' => route('home')
            ]);
        }

        // OPSI B: Jika Form Submit Biasa (bukan AJAX)
        return redirect()->route('home')->with('success', 'Registrasi Berhasil');
    }
}
