<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            } else {
                return redirect()->intended('/guru/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function adminDashboard()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $stats = [
            'total_users' => User::count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function guruDashboard()
    {
        if (!Auth::user()->hasRole('guru')) {
            abort(403, 'Unauthorized access.');
        }

        $user = Auth::user();
        $stats = [
            'total_materials' => $user->materials()->count(),
            'total_questions' => $user->questions()->count(),
            'total_games' => $user->games()->count(),
        ];

        return view('guru.dashboard', compact('stats'));
    }
}
