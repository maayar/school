<h2>Students Statistics</h2>
@foreach($students as $student)
    <p>
        {{ $student->firstName }} {{ $student->lastName }} — 
        Modules: {{ $student->nombre_modules }} — 
        Average: {{ $student->moyenne }}
    </p>
@endforeach

@if($module)
<h3>Students in {{ $module->title }}</h3>
@foreach($module->students as $student)
    <p>
        {{ $student->firstName }} {{ $student->lastName }} : 
        {{ $student->pivot->note ?? 'No grade' }}
    </p>
@endforeach
@endif