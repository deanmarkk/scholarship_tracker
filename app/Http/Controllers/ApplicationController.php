<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Student applies to scholarship
    public function store(Request $request, $scholarshipId)
    {
        $scholarship = Scholarship::findOrFail($scholarshipId);

        // prevent duplicate application (also enforced by unique index)
        $exists = Application::where('user_id', Auth::id())
                             ->where('scholarship_id', $scholarship->id)
                             ->exists();
        if($exists) {
            return back()->withErrors(['You already applied to this scholarship.']);
        }

        Application::create([
            'user_id'=>Auth::id(),
            'scholarship_id'=>$scholarship->id,
            'status'=>'applied'
        ]);

        return back()->with('success','Application submitted.');
    }

    // Student withdraw
    public function destroy($id)
    {
        $application = Application::findOrFail($id);

        // only owner or admin can delete
        if($application->user_id !== Auth::id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $application->delete();

        return back()->with('success','Application removed.');
    }

    // Admin updates status
    public function updateStatus(Request $request, $id)
    {
        $this->authorize('manage-applications'); // policy or gate

        $request->validate([
            'status'=>'required|in:applied,accepted,rejected'
        ]);

        $app = Application::findOrFail($id);
        $app->status = $request->status;
        $app->notes = $request->notes ?? null;
        $app->save();

        return back()->with('success','Application status updated.');
    }
}
