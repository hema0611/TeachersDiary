<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\PersonalMemo;
use Illuminate\Http\Request;
use App\Models\AcademicCommittee;
use Illuminate\Support\Facades\Auth;

class AcademicCommitteeController extends Controller
{
    /**
     * Display a listing of the committees.
     */
    public function index()
    {
            $teacher = Auth::guard('teacher')->user();

            $memo = PersonalMemo::where('teacher_id', $teacher->id)->first();

        $committees = AcademicCommittee::with('teacher')->orderBy('series_number', 'asc')->get();
        return view('academic_committees.index', compact('committees','memo','teacher'));
    }

    /**
     * Show the form for creating a new committee.
     */
public function create()
{
    $teachers = Teacher::all();
    return view('academic_committees.create', compact('teachers'));
}


    /**
     * Store a newly created committee.
     */
   public function store(Request $request)
{
    $request->validate([
        'teacher_id' => 'required|exists:teachers,id',
        'series_number' => 'nullable|integer',
        'committee_name' => 'required|string|max:255',
        'designation' => 'required|string|max:255',
    ]);

    AcademicCommittee::create([
        'teacher_id' => $request->teacher_id,
        'series_number' => $request->series_number,
        'committee_name' => $request->committee_name,
        'designation' => $request->designation,
    ]);

    return redirect()->route('academic_committees.index')
                     ->with('success', 'Committee added successfully.');
}

    /**
     * Show the form for editing the specified committee.
     */
    public function edit($id)
    {
        $academicCommittee = AcademicCommittee::findOrFail($id);
        $teachers = Teacher::all();
        return view('academic_committees.edit', compact('academicCommittee', 'teachers'));
    }

    /**
     * Update the specified committee.
     */
    public function update(Request $request, $id)
    {
       $request->validate([
    'series_number' => 'required|integer',
    'committee_name' => 'required|string|max:255',
    'designation' => 'required|string|max:255',
    'teacher_id' => 'required|exists:teachers,id',
]);


        $committee = AcademicCommittee::findOrFail($id);
        $committee->update($request->all());

        return redirect()->route('academic_committees.index')
                         ->with('success', 'Committee updated successfully!');
    }

    /**
     * Remove the specified committee.
     */
    public function destroy($id)
    {
        $committee = AcademicCommittee::findOrFail($id);
        $committee->delete();

        return redirect()->route('academic_committees.index')
                         ->with('success', 'Committee deleted successfully!');
    }
}
