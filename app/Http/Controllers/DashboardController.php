<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard(){
        $numberOfSchools = DB::table('schools')->count();
        $numberOfSectors = DB::table('sectors')->count();
        $numberOfStudents = DB::table('students')->count();
        $recentStudents = DB::table('students')->where("created_at", ">", Carbon::now()->subdays(7))->count();

        // Bar chart: students created per day (last 15 days)
        $labels = [];
        $numberOfStudentsAsArray = [];
        for ($i = 0; $i <= 15; $i++) {
            $labels[] = '"' . Carbon::now()->subdays($i)->format("j/n") . '"';
            $numberOfStudentsAsArray[] = DB::table('students')
                ->where("created_at", "<", Carbon::now()->subdays($i)->endOfDay())
                ->where("created_at", ">=", Carbon::now()->subdays($i)->startOfDay())
                ->count();
        }

        // Donut chart: students per sector
        $sectorsData = DB::table('sectors')
            ->leftJoin('students', 'sectors.id', '=', 'students.sector_id')
            ->select('sectors.name', DB::raw('COUNT(students.id) as student_count'))
            ->groupBy('sectors.id', 'sectors.name')
            ->get();

        $sectorLabels = $sectorsData->pluck('name')->map(fn($n) => '"'.$n.'"')->toArray();
        $sectorCounts = $sectorsData->pluck('student_count')->toArray();

        return view("dashboard", [
            "numberOfSchools" => $numberOfSchools,
            "numberOfSectors" => $numberOfSectors,
            "numberOfStudents" => $numberOfStudents,
            "recentStudents" => $recentStudents,
            "labels" => $labels,
            "numberOfStudentsAsArray" => $numberOfStudentsAsArray,
            "sectorLabels" => $sectorLabels,
            "sectorCounts" => $sectorCounts,
        ]);
    }
}
