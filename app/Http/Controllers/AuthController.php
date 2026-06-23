<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'user_id' => $user->id,
                'role' => $user->role,
                'nama' => $user->name
            ]);

            return redirect('/dashboard');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
{
    session()->flush();

    return redirect('/login');
}
}