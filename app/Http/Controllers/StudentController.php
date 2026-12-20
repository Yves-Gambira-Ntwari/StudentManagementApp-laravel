<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display student registration form
    public function create()
    {
        return view('create');
    }

    // Save student information
    public function store(Request $request)
    {
        // Validate submitted information
        $validated = $request->validate([
            'student_name' => 'required|string|max:100',
            'registration_number' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'gender' => 'required|string|max:10',
        ]);

        // Save student using Eloquent ORM
        Student::create($validated);

        return redirect('/students/create')
            ->with('success', 'Student registered successfully!');
    }

    // Retrieve all registered students
    public function index()
    {
        $students = Student::all();

        return view('students', compact('students'));
    }

    // Display the student editing form
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('edit', compact('student'));
    }

    // Update student information
    public function update(Request $request, $id)
    {
        // Validate the information
        $validated = $request->validate([
            'student_name' => 'required|string|max:100',
            'registration_number' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'gender' => 'required|in:Male,Female',
        ]);

        // Find the student
        $student = Student::findOrFail($id);

        // Update student information
        $student->update($validated);

        return redirect('/students')
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy($id)
    {
        // Find student by ID
        $student = Student::findOrFail($id);

        // Delete student from database
        $student->delete();

        // Redirect to students table
        return redirect('/students')
            ->with('success', 'Student deleted successfully!');
    }
}
