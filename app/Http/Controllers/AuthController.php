<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }

    public function login (LoginRequest $request)
    {
        $credentials = $request->getCredentials();

        if (!Auth::validate($credentials)):
            return redirect()->to('login')->with('error', 'Username atau Password Salah!');
        endif;

        $user = Auth::getProvider()->retrieveByCredentials($credentials);

        if (!$user->is_active) {
            return redirect()->to('login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
        }

        Auth::login($user);

        return $this->authenticated($request, $user);
    }

    public function authenticated(Request $request, $user)
    {
        if ($user->is_admin == 1) {
            return redirect()->intended();
        }
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
