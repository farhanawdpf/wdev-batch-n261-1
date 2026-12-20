<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index(){ 
        $stds = Student::all();

        return view('index', compact('stds'));
    }


      // CREATE FORM
    public function create()
    {
        return view('create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'details' => 'nullable',
        ]);

        Student::create($request->all());

        return redirect('/students')
            ->with('success', 'Student Added Successfully');
    }


      // EDIT FORM
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('edit', compact('student'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'details' => 'nullable'
        ]);

        $student = Student::findOrFail($id);

        $student->update($request->all());

        return redirect('/students')
            ->with('success', 'Student Updated Successfully');
    }

    // DELETE
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect('/students')
            ->with('success', 'Student Deleted Successfully');
    }
}
 