<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\School;
use App\Models\Sector;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index', ['students' => Student::with(['school', 'sector'])->paginate(10)]);
    }

    public function create()
    {
        return view('students.create', [
            'schools' => School::all(),
            'sectors' => Sector::all(),
        ]);
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'img_field'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'firstName'  => 'required|string|max:255',
        'lastName'   => 'required|string|max:255',
        'age'        => 'required|integer|min:18|max:40',
        'email'      => 'required|email|unique:students',   
        'numero_student'      => 'required|string|unique:students,numero_student',   
        'school_id'  => 'required|exists:schools,id',
        'sector_id'  => 'required|exists:sectors,id',
        'module_ids'    => 'nullable|array',
        'module_ids.*'  => 'exists:modules,id',
    ]);
    if($request->hasFile('img_field')){
        $path =$request->file('img_field')->store('students', 'public');
        $validated['img_field']=$path;
    }

    $student = Student::create($validated);

    if (!empty($validated['module_ids'])) {
        $syncData = [];
        foreach ($validated['module_ids'] as $moduleId) {
            $syncData[$moduleId] = ['date_inscription' => now()];
        }
        $student->modules()->sync($syncData);
    }

    return redirect('/students')->with('success', 'Student created');
}
    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
            'schools' => School::all(),
            'sectors' => Sector::all(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'age'       => 'required|integer|min:18|max:40',
            'school_id' => 'required|exists:schools,id',
            'sector_id' => 'required|exists:sectors,id',
        ]);

        $student->update($validated);

        return redirect('/students');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/students');
    }

    public function stats()
{
    // Number of modules + average grades per student
    $students = Student::with(['modules' => function($query) {
        $query->withPivot('note', 'date_inscription');
    }])->get();

    foreach ($students as $student) {
        $notes = $student->modules
                    ->pluck('pivot.note')
                    ->filter()        // removes nulls
                    ->values();

        $student->nombre_modules = $student->modules->count();
        $student->moyenne = $notes->isNotEmpty() 
                                ? round($notes->avg(), 2) 
                                : 'No grade yet';
    }

    // Students enrolled in a specific module with their grades
    $moduleId = 1; // change this dynamically if needed
    $module = Module::with(['students' => function($query) {
        $query->withPivot('note', 'date_inscription');
    }])->find($moduleId);

    return view('students.stats', compact('students', 'module'));
}
}