<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(){
        return view('login');
    }

    public function loginproses(Request $request){
        if(auth::attempt($request->only('email','password'))){
            $user = auth()->user();
            if ($user->role === 'super admin') {
                return redirect('/dashboard');
            } else {
                auth()->logout();
                return redirect('/login')->withErrors(['email' => 'Unauthorized access.']);
            }
        }
        return redirect('/login')->withErrors(['email' => 'Invalid credentials.']);
    }


    public function register(){
        return view('register');
    }

    public function registeruser(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'remember_token' => Str::random(60),
        ]);

        return redirect('/login')->with('success', 'Registration successful. Please login.');
    }

    public function logout(){
        Auth::logout();
        return redirect('login');
    }

}
