<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function show() {
        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp'=>'required']);

        $user = Auth::user();

        if($user->otp == $request->otp){
            $user->is_verified = true;
            $user->otp = null;
            $user->save();
            return redirect('/student/dashboard');
        }

        return back()->withErrors(['Invalid OTP']);
    }
}
