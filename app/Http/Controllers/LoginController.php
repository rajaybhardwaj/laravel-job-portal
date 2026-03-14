<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LoginController extends Controller
{
    //@desc show login form
    //@route GET /login
    public function login(): View {
        return view('auth.login');
    }

    //@desc Authenticate user
    //@route POST /login
    public function authenticate(Request $request): RedirectResponse {
        $credentials = $request->validate([
            'email'     =>  'required|string|email|max:100',
            'password'  =>  'required|string|min:8'
        ]);

        //Attemptto authenticate user
        if(Auth::attempt($credentials)){
            //Regenerate the session to prevent fixation attacks
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'you  are now logged in!');
        }
        
        // If auth fails, redirect back with error 
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
