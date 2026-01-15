<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //login_user
    public function login_user(Request $request){
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            toastr()->success('Login success!');
            // return view('admin.dashboard.index');
            return redirect()->route('admin');
        }else{
            toastr()->error('Credentials not match!');
            return redirect()->route('login');
        }
    }
}
