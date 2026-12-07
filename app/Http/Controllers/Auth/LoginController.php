<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Buyer;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

   
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        
        $remember = $request->boolean('remember');

        // Attempt login untuk berbagai tipe user
        if (Auth::guard('web')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirect berdasarkan role
            return $this->authenticated($request, $user);
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }


    protected function authenticated(Request $request, $user)
    {
        // Route "dashboard" sudah yang menentukan arah sesuai role,
        // jadi cukup arahkan ke sana supaya tidak ada mapping ganda.
        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

}
