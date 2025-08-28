<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function read() {
        $item = Students::all();

        return $item;
    }

    public function index(Request $request) {
        $students = Students::when($request->search, function ($query) use ($request) {
        return $query->whereAny([
            'name',
            'age',
            'email',
            'gender'
        ], 'like', '%' . $request->search . '%');
    })->paginate(10);

        return view('index',compact('students'));
    }





    public function add() {
        return view('add');
    }

    public function create(Request $request) {
        $student = new Students();

        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'age' => 'required|integer|min:1',
        'gender' => 'required|in:m,f',
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->gender = $request->gender;

        $student->save();

        return redirect('students');
    }



     public function edit($id) {
        $student = Students::findOrFail($id);

        return view('edit',compact('student'));
    }

    public function update($id, Request $request) {
        $student = Students::findOrFail($id);

        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'age' => 'required|integer|min:1',
        'gender' => 'required|in:m,f',
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->age = $request->age;
        $student->gender = $request->gender;

        $student->save();

        return redirect('students');
    }




    public function delete($id) {
        $student = Students::findOrFail($id)->delete();

        return redirect('students');
    }
}
