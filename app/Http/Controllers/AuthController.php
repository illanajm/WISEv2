<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showRegisterForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed',
            'role' => 'required|in:student,instructor'
        ]);

        $response = Http::post('http://localhost:5000/api/register', [
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ]);

        if ($response->failed()) {
            return back()->withErrors(['email' => 'Registration failed: ' . $response->json('message')]);
        }

        return redirect('/login')->with('success', 'Registered! Please login.');
    }

    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $response = Http::post('http://localhost:5000/api/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        $userData = $response->json()['user'];

        $user = User::updateOrCreate(
            ['email' => $userData['email']],
            [
                'name' => $userData['email'], // or pull from Flask if you return `name`
                'role' => $userData['role'],
            ]
        );

        Auth::login($user);


        if ($response->failed()) {
            return back()->withErrors(['email' => 'Login failed: ' . $response->json('message')]);
        }

        session(['user' => $response->json()['user']]);
        return redirect('/admin/home');
    }

    public function dashboard() {
        return view('dashboard', ['user' => session('user')]);
    }

    public function studentDashboard() {
        return view('/student-dashboard', ['user' => session('user')]);
    }

    public function logout(Request $request) {
        $request->session()->flush();
        return redirect('/login');
    }
}


