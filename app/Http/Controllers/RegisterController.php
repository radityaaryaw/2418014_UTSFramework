<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // public function pages(){
    //     return view('index');
    // }
    public function index()
    {
        return view('layouts.auth.register');
    }
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required',
            'email'=> 'required|unique:users',
            'password' => 'required',
        ]);

        $validateData['password'] = bcrypt($validateData['password']);

             User::create([
                'name' => $request->name,
                'email'=> $request->email,
                'role' => 'user',
                'password' =>  Hash::make($request->password)
             ]);


             return redirect()->route('layouts.user.master')->with('success', 'Registrasi berhasil!, silahkan lakukan login!');

    }
}
