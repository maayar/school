<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Student;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    // Lister les cours d'un étudiant
    public function index(Student $student)
    {
        $modules = $student->modules()->withPivot('note', 'date_inscription')->get();
        $tousModules = Module::all();
        return view('inscriptions.index', compact('student', 'modules', 'tousModules'));
    }

    // Inscrire un étudiant à un cours

public function store(Request $request, Student $student)
{
    $request->validate([
        'module_ids'   => 'required|array',
        'module_ids.*' => 'exists:modules,id'
    ]);

    $syncData = [];
    foreach ($request->module_ids as $moduleId) {
        $syncData[$moduleId] = ['date_inscription' => now()];
    }

    $student->modules()->sync($syncData);

    return back()->with('success', 'Enrollments updated!');
}

    // Désinscrire un étudiant d'un module
    public function destroy(Student $student, Module $module)
    {
        $student->modules()->detach($module->id);
        return back()->with('success', 'Désinscription effectuée.');
    }

    // Mettre à jour la note
    public function updateNote(Request $request, Student $student, Module $module)
    {
        $request->validate(['note' => 'required|numeric|min:0|max:20']);
        $student->modules()->updateExistingPivot($module->id, [
            'note' => $request->note
        ]);
        return back()->with('success', 'Note mise à jour.');
    }
}
