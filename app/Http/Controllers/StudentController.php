<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        // $students = Student::all();     // Get all students

        // order by name
        // $students = Student::orderBy('last_name', 'asc')->get();

        // WHERE clause
        // $students = Student::where('status', true)
        //            ->where('course', 'BSIT')       // ->where('age', '>', 10)
        //            ->whereBetween('id', [10, 20])
        //            ->orderBy('last_name', 'desc')
        //            ->get();

        // LIKE
        // $students = Student::where('last_name', 'like', '%a%')
        //            ->orderBy('last_name', 'asc')
        //            ->get();

        // Pagination
        $students = Student::orderBy('last_name', 'asc')->paginate(10);

        return view('admin.students', compact('students'));
    }

    public function create()
    {
        return view('admin.students.form');
    }

    public function store(StudentRequest $request)
    {
        try {
            Student::create($request->validated());

            return redirect()->route('admin.students')->with('success', 'Student created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to create student. Please try again.');
        }
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('admin.students.form', compact('student'));
    }

    public function update(StudentRequest $request, $id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->update($request->validated());

            return redirect()->route('admin.students')->with('success', 'Student updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update student. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->delete();

            return redirect()->route('admin.students')->with('success', 'Student deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.students')->with('error', 'Failed to delete student. Please try again.');
        }
    }
}
