<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt(['email'=>$request->email,'password'=>$request->password,'is_admin'=>true])){
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['Invalid credentials or not admin.']);
    }

    public function dashboard()
    {
        // analytics counts
        $totalUsers = User::count();
        $totalApplicants = \App\Models\Application::count();
        $totalScholarships = \App\Models\Scholarship::count();

        return view('admin.dashboard', compact('totalUsers','totalApplicants','totalScholarships'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/admin/login');
    }
}
