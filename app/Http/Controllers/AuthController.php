<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
        return view('admin.pages.auth.index');
    }

    public function authenticate(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email', 'min:3', 'max:255'],
            'password' => ['required', 'min:5', 'max:255']
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            if (!Auth::user()->is_active) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();
        
                session()->flash('error', 'Gagal Login, Coba Beberapa Saat Lagi.');
                return back();
            }

            $request->session()->regenerate();
            return redirect()->intended('/');
        } else {
            session()->flash('error', 'Gagal Login, Coba Beberapa Saat Lagi.');
            return back();
        }
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
