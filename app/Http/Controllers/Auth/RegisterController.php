<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function show() {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Verify reCAPTCHA with Google API directly
        $recaptchaToken = $request->input('g-recaptcha-response');
        
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET'),
            'response' => $recaptchaToken,
        ]);

        $recaptchaData = $response->json();
        $isCaptchaValid = $recaptchaData['success'] ?? false;

        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed',
            'g-recaptcha-response' => 'required',
        ],[
            'g-recaptcha-response.required' => 'Captcha is required.',
        ]);

        if (!$isCaptchaValid) {
            return back()->withErrors(['g-recaptcha-response' => 'Invalid Captcha. Please try again.']);
        }

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success','Account created! Please log in.');
    }
}
