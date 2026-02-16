<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //

    public function registration(RegistrationRequest $request){

        User::create([
            'name' => $request->name,
            'email' =>$request->email,
            'password' =>Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success', "Inscription réussie");

            
            
    }

   public function login(LoginRequest $request)
{
    if (Auth::attempt($request->only('email', 'password'))) {
        return redirect()->route('profil')->with('success', "Connexion réussie");
    } else {
        return redirect()->route('home')->with('error', "Connexion échouée")->withInput();
    }
}

public function logout(){
    Auth::logout();
    return redirect()->route('home');
}

    public function profil(){
        return view('auth.profil');
    }
}
