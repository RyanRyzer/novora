<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerProcess(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'address' => 'required',
            'gender' => 'required',
            'password' => 'required|min:6|confirmed',
            'profile_photo' => 'nullable|image'
        ]);

        $photoName = null;

        if ($request->hasFile('profile_photo')) {
            $photoName = time() . '.' . $request->profile_photo->extension();
            $request->profile_photo->move(public_path('profile'), $photoName);
        }

        $user = User::create([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender,
            'password' => Hash::make($request->password),
            'profile_photo' => $photoName,
            'role' => 'customer',
            'status' => 'active'
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function loginProcess(Request $request)
{
    $request->validate([
        'login' => 'required',
        'password' => 'required'
    ]);

    $login = $request->login;

    $user = User::where('email', $login)
        ->orWhere('username', $login)
        ->first();

    if (!$user) {
        return back()->with('error', 'User tidak ditemukan!');
    }

    if (!password_verify($request->password, $user->password)) {
        return back()->with('error', 'Password salah!');
    }

    if ($user->status !== 'active') {
        return back()->with('error', 'Akun tidak aktif!');
    }

    Auth::login($user);

    $request->session()->regenerate();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/dashboard');
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}