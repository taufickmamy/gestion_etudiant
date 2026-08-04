<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $graduatedStudents = Student::where('status', 'graduated')->count();
        $recentStudents = Student::latest()->limit(5)->get();

        return view('dashboard', compact('totalStudents', 'activeStudents', 'graduatedStudents', 'recentStudents'));
    }
}
