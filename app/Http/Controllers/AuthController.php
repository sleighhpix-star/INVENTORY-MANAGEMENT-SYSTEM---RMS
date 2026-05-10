<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'admin' && $password === 'rmsoffice') {
            Session::put('authenticated', true);
            Session::put('username', $username);

            return redirect()->route('dashboard'); // palitan ng tamang route name mo
        }

        return back()->withErrors([
            'credentials' => 'Username and Password don\'t match.',
        ])->withInput(['username' => $username]);
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}