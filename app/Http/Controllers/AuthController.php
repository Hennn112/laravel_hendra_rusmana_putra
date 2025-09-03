<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authProcess(Request $request)
    {
        $credentials = $request->validate(
            [
                'name' => 'required',
                'password' => 'required',
            ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('patient.index');
        }

        return redirect()->back()->with('error', 'email or password is incorrect');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
