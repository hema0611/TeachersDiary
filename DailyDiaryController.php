<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyDiary;
use Illuminate\Support\Facades\Auth;

class DailyDiaryController extends Controller
{
    // List all diary entries for logged-in teacher
    public function index()
    {
        $teacher = Auth::guard('teacher')->user();
        $diaries = DailyDiary::where('teacher_id', $teacher->id)->latest()->get();
    // Fetch teacher's personal memo
    $memo = \App\Models\PersonalMemo::where('teacher_id', $teacher->id)->first();
        return view('daily_diaries.index', compact('diaries','memo','teacher'));
    }

    // Show create form
    public function create()
    {
        return view('daily_diaries.create');
    }

    // Store new entry
    public function store(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();

        $validated = $request->validate([
            'periodnumber' => 'required|integer',
            'time' => 'required|string|max:50',
            'class' => 'required|string|max:100',
            'topicstought' => 'required|string',
            'other_activities' => 'nullable|string',
        ]);

        $validated['teacher_id'] = $teacher->id;

        DailyDiary::create($validated);

        return redirect()->route('daily_diaries.index')
                         ->with('success', 'Daily Diary entry added successfully!');
    }

    // Show edit form
public function edit(DailyDiary $daily_diary)
{
    return view('daily_diaries.edit', [
        'diary' => $daily_diary   // pass as $diary
    ]);
}

    // Update entry
    public function update(Request $request, DailyDiary $daily_diary)
    {
        $teacher = Auth::guard('teacher')->user();

        if ($daily_diary->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'periodnumber' => 'required|integer',
            'time' => 'required|string|max:50',
            'class' => 'required|string|max:100',
            'topicstought' => 'required|string',
            'other_activities' => 'nullable|string',
        ]);

        $daily_diary->update($validated);

        return redirect()->route('daily_diaries.index')
                         ->with('success', 'Daily Diary entry updated successfully!');
    }

    // Delete entry
    public function destroy(DailyDiary $daily_diary)
    {
        $teacher = Auth::guard('teacher')->user();

        if ($daily_diary->teacher_id !== $teacher->id) {
            abort(403, 'Unauthorized action.');
        }

        $daily_diary->delete();

        return redirect()->route('daily_diaries.index')
                ->with('success', 'Daily Diary entry deleted successfully!');
    }
}
