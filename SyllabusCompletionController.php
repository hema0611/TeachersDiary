<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\PersonalMemo;
use Illuminate\Http\Request;
use App\Models\SyllabusCompletion;
use Illuminate\Support\Facades\Auth;

class SyllabusCompletionController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();

    // Fetch teacher's personal memo
    $memo = PersonalMemo::where('teacher_id', $teacher->id)->first();
        $syllabus = SyllabusCompletion::with('teacher')->get();
        return view('syllabus.index', compact('syllabus','teacher','memo'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('syllabus.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'class' => 'required|string',
            'lectures_allocated' => 'required|integer|min:0',
            'lectures_taken' => 'required|integer|min:0',
            'reason' => 'nullable|string',
        ]);

        $validated['percentage'] = $validated['lectures_allocated'] > 0
            ? ($validated['lectures_taken'] / $validated['lectures_allocated']) * 100
            : 0;

        SyllabusCompletion::create($validated);

        return redirect()->route('syllabus.index')->with('success', 'Record added successfully.');
    }

    public function edit($id)
    {
        $syllabusCompletion = SyllabusCompletion::findOrFail($id);
        $teachers = Teacher::all();

        return view('syllabus.edit', compact('syllabusCompletion', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $syllabusCompletion = SyllabusCompletion::findOrFail($id);

        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'class' => 'required|string',
            'lectures_allocated' => 'required|integer|min:0',
            'lectures_taken' => 'required|integer|min:0',
            'reason' => 'nullable|string',
        ]);

        $validated['percentage'] = $validated['lectures_allocated'] > 0
            ? ($validated['lectures_taken'] / $validated['lectures_allocated']) * 100
            : 0;

        $syllabusCompletion->update($validated);

        return redirect()->route('syllabus.index')->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        $syllabusCompletion = SyllabusCompletion::findOrFail($id);
        $syllabusCompletion->delete();

        return redirect()->route('syllabus.index')->with('success', 'Record deleted successfully.');
    }
}
