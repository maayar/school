<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index()
    {
        return view('schools.index', ['schools' => School::all()]);
    }

    public function create()
    {
        return view('schools.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'max'  => 'required|integer|min:1',
        ]);

        School::create($validated);

        return redirect('/schools');
    }

    public function edit(School $school)
    {
        return view('schools.edit', ['school' => $school]);
    }

    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'max'  => 'required|integer|min:1',
        ]);

        $school->update($validated);

        return redirect('/schools');
    }

    public function destroy(School $school)
    {
        $school->delete();

        return redirect('/schools');
    }
}