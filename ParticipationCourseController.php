<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\ParticipationCourse;
use Illuminate\Support\Facades\Auth;

class ParticipationCourseController extends Controller
{
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();

        // Fetch teacher's personal memo
        $memo = \App\Models\PersonalMemo::where('teacher_id', $teacher->id)->first();
        $courses = ParticipationCourse::with('teacher')->orderBy('date', 'desc')->get();
        return view('participation_courses.index', compact('courses','teacher','memo'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        return view('participation_courses.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'date' => 'required|date',
            'duration' => 'required|string|max:50',
            'place' => 'required|string|max:255',
        ]);

        ParticipationCourse::create($request->all());

        return redirect()->route('participation_courses.index')
                         ->with('success', 'Course participation added successfully.');
    }

    public function edit($id)
    {
        $course = ParticipationCourse::findOrFail($id);
        $teachers = Teacher::all();
        return view('participation_courses.edit', compact('course', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'course_name' => 'required|string|max:255',
            'date' => 'required|date',
            'duration' => 'required|string|max:50',
            'place' => 'required|string|max:255',
        ]);

        $course = ParticipationCourse::findOrFail($id);
        $course->update($request->all());

        return redirect()->route('participation_courses.index')
                         ->with('success', 'Course participation updated successfully!');
    }

    public function destroy($id)
    {
        $course = ParticipationCourse::findOrFail($id);
        $course->delete();

        return redirect()->route('participation_courses.index')
                         ->with('success', 'Course participation deleted successfully!');
    }
}
