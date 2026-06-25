<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Todo;

class Dashboard extends Controller
{
    public function index() {
        $totals = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 1)->count(),
            'total_tasks' => Todo::where('status', 'completed')->count(),
            'total_pending_tasks' => Todo::where('status', 'pending')->count(),
        ];

        $recentStudents = Student::orderBy('created_at', 'desc')->take(10)->get();

        return view('admin.index', compact('totals', 'recentStudents'));
    }
}
