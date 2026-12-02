<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password'   => ['required', 'string'],
        ]);
        $id = trim($data['identifier']);
        $field = 'login';
        if (filter_var($id, FILTER_VALIDATE_EMAIL)) $field = 'email';
        elseif (preg_match('/^[\+\d\s\-\(\)]{7,20}$/', $id)) $field = 'phone';

        if (Auth::attempt([$field => $id, 'password' => $data['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        return back()->withErrors(['identifier' => 'Неверные учётные данные'])->withInput();
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}