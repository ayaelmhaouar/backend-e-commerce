<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // // ----------------- REGISTER -----------------
    // public function showRegisterForm()
    // {
    //     return view('register');
    // }

    // public function register(Request $request)
    // {
    //     $validatedData = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|string|min:8|confirmed',
    //         'phone' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:255',
    //     ]);

    //     // Le password sera hash automatiquement si 'password' => 'hashed' dans User.php
    //     $user = User::create($validatedData);

    //     Auth::login($user); // connexion automatique

    //     return redirect('/home');
    // }

    // // ----------------- LOGIN -----------------
    // public function showLoginForm()
    // {
    //     return view('login');
    // }

    // public function login(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required|string',
    //     ]);

    //     if (Auth::attempt($credentials)) {
    //         $request->session()->regenerate();
    //         return redirect('/home');
    //     }

    //     return back()->withErrors([
    //         'email' => 'Email ou mot de passe incorrect',
    //     ]);
    // }

    // // ----------------- LOGOUT -----------------
    // public function logout(Request $request)
    // {
    //     Auth::logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();
    //     return redirect('/login');
    // }
}
