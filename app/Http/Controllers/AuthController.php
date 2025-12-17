<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserInformation;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Langsung simpan data login ke user_information table
        $user = UserInformation::create([
            'email' => $request->email,
            'password' => $request->password, // Simpan tanpa hash
            'is_logged_in' => true,
            'login_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'visited_at' => now(),
        ]);

        // Set session
        Session::put('user_id', $user->id);
        Session::put('user_email', $user->email);
        Session::put('is_logged_in', true);

        return redirect()->route('home')->with('success', 'Login berhasil!');
    }

    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        // Langsung simpan data register ke user_information table
        $user = UserInformation::create([
            'email' => $request->email,
            'password' => $request->password, // Simpan tanpa hash
            'is_logged_in' => true,
            'login_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'visited_at' => now(),
        ]);

        // Set session
        Session::put('user_id', $user->id);
        Session::put('user_email', $user->email);
        Session::put('is_logged_in', true);

        return redirect()->route('home')->with('success', 'Registrasi berhasil!');
    }

    public function logout()
    {
        $userId = Session::get('user_id');
        
        if ($userId) {
            // Update status logout
            UserInformation::where('id', $userId)->update([
                'is_logged_in' => false,
            ]);
        }

        // Clear session
        Session::flush();

        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}
