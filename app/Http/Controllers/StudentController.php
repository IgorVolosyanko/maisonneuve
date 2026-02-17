<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\City;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $students = Student::select()->get();
        $students = Student::with('city')->get();
        return view('students.index', ['students'=>$students]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::all();
        return view('students.create', ['cities'=>$cities]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:45|min:2',
            'address' => 'required|string|min:2',
            'phone' => 'required|string|min:10',
            'email' => 'required|email',
            'birthday' => 'required|date',
            'city_id' => 'required|int'
        ]);
        $student  = Student::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'birthday' => $request->birthday,
            'city_id' => $request->city_id
        ]);
        return redirect()->route('students.show', $student->id)->with('success', 'Étudiant était ajouté avec le success !');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', ['student'=>$student]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $cities = City::all();
        return view('students.edit', ['student' => $student, 'cities' => $cities]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:45|min:2',
            'address' => 'required|string|min:2',
            'phone' => 'required|string|min:10',
            'email' => 'required|email',
            'birthday' => 'required|date',
            'city_id' => 'required|int'
        ]);
        $student->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'birthday' => $request->birthday,
            'city_id' => $request->city_id
        ]);
        return redirect()->route('students.show', $student->id)->with('success', 'Étudiant était modifié avec le success!');
        // return $request;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Étudiant était supprimé avec le success!');
    }
}
