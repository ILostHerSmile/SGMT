<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required|in:ADMIN,CAJERO',
            'password' => 'required',
        ]);

        //Buscar usuario por rol
        $user = User::where('role', $request->role)->first();

        //Si no existe o contraseña incorrecta
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Contraseña incorrecta',
            ]);
        }

        //Autenticación manual
        Auth::login($user);
        $request->session()->regenerate();

        //Redirección por rol
        if ($user->role === 'ADMIN') {
            return redirect('/dashboard');
        }

        if ($user->role === 'CAJERO') {
            return redirect('/pagos');
        }

        return redirect('/login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
