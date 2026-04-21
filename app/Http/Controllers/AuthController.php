<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('layouts.auth.login');
    }


    public function auth(Request $request) {
        $user = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($user)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('layouts.index')->with('success', 'Selamat Datang ' . Auth::user()->name . ' di Dashboard Admin!');
            } else {
                return redirect()->route('layouts.user.master')->with('success', 'Selamat Datang, ' . Auth::user()->name . ' !');
            }
        } else {
            return redirect()->back()->with('error', "Gagal login, silahkan cek dan coba lagi!");
        }
    }

    public function logout() {
        Auth::logout();
        return redirect('/')->with('success', 'Berhasil Logout. Sampai jumpa lagi!');
    }

}
