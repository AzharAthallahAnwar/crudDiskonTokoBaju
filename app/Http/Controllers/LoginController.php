<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin(){
        if(Auth::check()){
            return redirect('/dashboard');
        }else{
            return view('login');
        }
    }


    public function actionLogin(Request $request)
    {
        $dataCek = [
            'username' => $request->username,
            'password' => $request->password
        ];

        if(Auth::attempt($dataCek)){
            return redirect('/dashboard')->with('success', 'Login berhail');
        }else{
            return redirect('/login')->with('error', 'Login gagal');
        }
    }

    public function actionLogout(Request $request)
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Berhasil logout');
    }
}
