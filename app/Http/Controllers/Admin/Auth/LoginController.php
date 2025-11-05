<?php
namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:5',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt(array_merge($credentials, ['rosyid' => 1]))) {
            $request->session()->regenerate();
            return redirect()->route('beranda')->with('success', 'Login admin berhasil!'); // Redirect ke beranda
        }

        return back()->withErrors([
            'email' => 'Email/password salah atau bukan admin.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda')->with('success', 'Logout berhasil!'); // Redirect ke beranda setelah logout
    }
}