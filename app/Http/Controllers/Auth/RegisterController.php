<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'login' => 'required|string|max:255|alpha_dash|unique:users,login',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['role'] = 'student';
        $user = User::create($data);
        auth()->login($user);

        return redirect()->route('dashboard');
    }
}
