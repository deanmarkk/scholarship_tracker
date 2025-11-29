<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    // public listing for users
    public function index()
    {
        $scholarships = Scholarship::where('is_active', true)
                                   ->orderBy('deadline','asc')
                                   ->paginate(12);

        return view('scholarships.index', compact('scholarships'));
    }

    public function create()
    {
        return view('scholarships.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'deadline'=>'nullable|date',
            'requirements'=>'nullable|array',
            'requirements.*'=>'string|max:255',
            'is_active'=>'sometimes|boolean'
        ]);

        // store requirements as JSON
        if(isset($data['requirements'])) {
            $data['requirements'] = array_values($data['requirements']);
        }

        Scholarship::create($data);

        return redirect()->route('scholarships.index')->with('success','Scholarship created.');
    }

    public function show(Scholarship $scholarship)
    {
        return view('scholarships.show', compact('scholarship'));
    }

    public function edit(Scholarship $scholarship)
    {
        return view('scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, Scholarship $scholarship)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'deadline'=>'nullable|date',
            'requirements'=>'nullable|array',
            'requirements.*'=>'string|max:255',
            'is_active'=>'sometimes|boolean'
        ]);

        if(isset($data['requirements'])) {
            $data['requirements'] = array_values($data['requirements']);
        }

        $scholarship->update($data);

        return redirect()->route('scholarships.index')->with('success','Scholarship updated.');
    }

    public function destroy(Scholarship $scholarship)
    {
        $scholarship->delete();
        return back()->with('success','Scholarship deleted.');
    }
}
        