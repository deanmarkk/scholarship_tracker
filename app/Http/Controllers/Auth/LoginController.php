<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function show() {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){

            // Generate 6-digit OTP
            $otp = rand(100000,999999);

            $user = Auth::user();
            $user->otp = $otp;
            $user->save();

            // Send Email OTP (with error handling)
            try {
                Mail::raw("Your OTP code is: $otp", function($msg) use ($user) {
                    $msg->to($user->email)->subject('Your OTP Verification');
                });
            } catch (\Exception $e) {
                // Log the error but don't fail - OTP is still saved in database
                Log::error('OTP Email Failed: ' . $e->getMessage());
                // For development: show OTP in session flash for testing
                session()->flash('otp_info', "OTP: $otp (Email failed - using for testing)");
            }

            return redirect('/otp-verify');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }
}
