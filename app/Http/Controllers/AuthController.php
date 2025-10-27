<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function login()
    {
        return view("auth.login");
    }
    function loginPost(Request $request)
    {
         $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
        $credentials=$request->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect(route('welcome'));
        }
        return redirect('login')->with('failed',"Login failed");
    }
    function register()
    {
        return view("auth.register");
    }
    function registerPost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:6|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);
        $user= new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=Hash::make($request->password);
        if ($user->save()){
            return redirect(route("login"))->with("success","User registration successfull");
        }
        return redirect(route("register"))->with("failed","User registration failed");
    }
    function logout(){
        Auth::logout();
        return redirect(route('login'));
    }
}
