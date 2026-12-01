<?php

namespace App\Http\Controllers\Auth\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.student.login') ;
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $field = filter_var($request->username, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'national_id';

        $credentials = [
            $field => $request->username,
            'password' => $request->password,
            'is_approved' => 1
        ];


        if (Auth::guard('student')->attempt($credentials)) {

            $request->session()->regenerate();


            return redirect()->intended(
                route('student.dashboard')
            );
        }

        return back()
            ->withErrors([
                'username' => 'بيانات الدخول غير صحيحة',
            ])
            ->withInput($request->only('username'));
    }
    
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }
}
