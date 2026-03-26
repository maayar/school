<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index()
    {
        return view('sectors.index', ['sectors' => Sector::all()]);
    }

    public function create()
    {
        return view('sectors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Sector::create($validated);

        return redirect('/sectors');
    }

    public function edit(Sector $sector)
    {
        return view('sectors.edit', ['sector' => $sector]);
    }

    public function update(Request $request, Sector $sector)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $sector->update($validated);

        return redirect('/sectors');
    }

    public function destroy(Sector $sector)
    {
        $sector->delete();

        return redirect('/sectors');
    }
}