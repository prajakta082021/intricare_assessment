<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{ 
    public function userlogin(Request $request)
    {
        // 1. Basic input validation (e.g., fields are required and email format is valid)
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt to log the user in using the provided credentials
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            // Regeneration of the session ID is good practice to prevent session fixation attacks
            $request->session()->regenerate();
            
            // Redirect to intended page or home
            return redirect()->intended('/contacts'); 
        }

        // 3. If the login attempt fails, throw a validation exception
        // This will redirect the user back to the login page with an error message
        throw ValidationException::withMessages([
            'email' => ['These credentials do not match our records.'],
        ]);
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }


}
