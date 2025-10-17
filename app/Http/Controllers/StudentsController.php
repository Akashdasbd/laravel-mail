<?php

namespace App\Http\Controllers;

use App\Mail\StudentResulte;
use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('students.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Students::create([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'bangla' => $request->bangla,
            'english' => $request->english,
            'math' => $request->math,
            'science' => $request->science,
            'history' => $request->history,
        ]);

        // Send email 
        Mail::to($request->email)->send(new StudentResulte($request->name, $request->bangla, $request->english, $request->math, $request->science, $request->history,$request->email, $request->address));
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Students $students)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Students $students)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Students $students)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Students $students)
    {
        //
    }
}
