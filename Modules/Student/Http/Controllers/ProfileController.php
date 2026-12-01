<?php

namespace Modules\Student\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controller;

class ProfileController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();

        return view('student::profile.index', compact('student'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:11',
            'parent_phone' => 'required|numeric|digits:11',
        ]);

        $student = Auth::guard('student')->user();

        $student->update([
            'phone' => $request->phone,
            'parent_phone' => $request->parent_phone,
        ]);

        return back()->with('success', 'تم تحديث بيانات التواصل بنجاح');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $student = Auth::guard('student')->user();

        if (!Hash::check($request->current_password, $student->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'كلمة المرور الحالية غير صحيحة'
                ]);
        }

        $student->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
