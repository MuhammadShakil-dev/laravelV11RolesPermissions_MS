<?php

namespace App\Http\Controllers\CustomAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Hash;

class AuthController extends Controller
{
    
    public function Login()
    {
        // dd(Hash::make(123456));
        if (!empty(Auth::check())) {
         return redirect('panel/dashboard');
        }
        return view('CustomAuth.login');
    }


    public function AuthLogin(Request $request)
    {
        // dd($request->all());
       $remember = !empty($request->remember) ? true : false;
       // if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'is_admin' =>1, 'status' =>0, 'is_delete' =>0,],$remember)) {
       if (Auth::attempt(['email' => $request->email, 'password' => $request->password],$remember))
       {

        // return view('CustomAuth/dashboard');
        // return view('dashboard');
         // return redirect()->route('panel/dashboard');
         return redirect('panel/dashboard');

       }
       else
       {

        return redirect()->back()->with('error', "Please enter correct email and password");

       }
    }


    public function AuthLogout()
    {
        Auth::logout();
        return redirect(url(''));
    }
}
