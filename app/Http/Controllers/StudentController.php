<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $students = Student::when($q, function ($query) use ($q) {
            $query->where('name', 'like', '%' . $q . '%')
                ->orWhere('email', 'like', '%' . $q . '%')
                ->orWhere('roll', 'like', '%' . $q . '%')
                ->orWhere('course', 'like', '%' . $q . '%');
        })->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('students.index', compact('students', 'q'));
    }

    public function create()
    {
        return view('students.create');
    }
    public function store(StudentRequest $request)
    {
        // Validate the request data
        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file(key: 'photo')->store('photos', 'public');
        }

        // Create a new student record
        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }
    public function update(StudentRequest $request, Student $student)
    {
        // Validate the request data
        $validated = $request->validated();
        if ($request->hasFile('photo')) {
            // delete old photo if exists
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // Update the student record
        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }
    public function destroy(Student $student)
    {
        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
