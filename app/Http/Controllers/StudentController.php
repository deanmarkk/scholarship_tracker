<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $available = \App\Models\Scholarship::where('is_active',true)
                                            ->whereDate('deadline','>=',now())
                                            ->orderBy('deadline')
                                            ->get();

        $applied = $user->applications()->with('scholarship')->get();

        $current = $user->scholarships()->wherePivot('status','accepted')->first();

        return view('student.dashboard', compact('user','available','applied','current'));
    }
}
