<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if ($user && Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            if ((int) $user->role === 0) {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/');
        }

        $organizer = Organizer::where('email', $credentials['email'])->first();
        if ($organizer && Auth::guard('organizer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashorg');
        }

        return back()->withErrors(['loginError' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('organizer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
