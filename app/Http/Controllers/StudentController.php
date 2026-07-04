<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //
    public function index()
    {
        $students = Student::all();
  
         return view("students.index", compact("students"));
    }
    public function create()
    {
        return view("students.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'email' => 'required|email|unique:students,email',
        ]);
    
        Student::create($request->all());
    
        return redirect()->route('students.index')
                         ->with('success', 'Student created successfully.');
    }
    // End of Store Method

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }
  // End of Show Method

    public function edit(Student $student)
  {
      return view('students.edit', compact('student'));
  }
   // End of Show Method

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);
    
        $student->update($request->all());
    
        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }
     // End of update Method
    
     public function destroy(Student $student)
{
    $student->delete();

    return redirect()->route('students.index');
}
     // End of delete Method
}
