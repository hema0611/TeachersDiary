<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimetableController extends Controller
{

    public function index(Request $request)
{
    // Get logged-in teacher
    $teacher = Auth::guard('teacher')->user();

    // Fetch teacher's personal memo
    $memo = \App\Models\PersonalMemo::where('teacher_id', $teacher->id)->first();

    // Query teacher's timetable
    $query = Timetable::where('teacher_id', $teacher->id);

    // Optional search
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('period_number', 'like', "%$search%")
              ->orWhere('time', 'like', "%$search%")
              ->orWhere('mon', 'like', "%$search%")
              ->orWhere('tue', 'like', "%$search%")
              ->orWhere('wed', 'like', "%$search%")
              ->orWhere('thu', 'like', "%$search%")
              ->orWhere('fri', 'like', "%$search%")
              ->orWhere('sat', 'like', "%$search%");
        });
    }

    $items = $query->orderBy('period_number')->get();

    return view('timetables.index', compact('items', 'memo', 'teacher'));
}


    public function create()
    {
        return view('timetables.create');
    }

    public function store(Request $request)
{
    $teacherId = Auth::guard('teacher')->id();

    $validated = $request->validate([
        'period_number' => 'required|integer|min:1',
        'time'          => 'required|string|max:50',
        'mon' => 'nullable|string|max:100',
        'tue' => 'nullable|string|max:100',
        'wed' => 'nullable|string|max:100',
        'thu' => 'nullable|string|max:100',
        'fri' => 'nullable|string|max:100',
        'sat' => 'nullable|string|max:100',
    ]);

    $validated['teacher_id'] = $teacherId;
$exists = Timetable::where('teacher_id', $teacherId)
    ->where('time', $validated['time'])
    ->where(function($query) use ($validated) {
        foreach (['mon','tue','wed','thu','fri','sat'] as $day) {
            if (!empty($validated[$day])) {
                // If teacher already has any subject in that day & time slot
                $query->orWhere($day, '!=', null);
            }
        }
    })
    ->exists();

if ($exists) {
    return back()->with('error', 'Teacher already has a class in this time slot on that day!');
}

    Timetable::create($validated);

    return redirect()->route('timetables.index')->with('success', 'Period added.');
}

public function update(Request $request, Timetable $timetable)
{
    $validated = $request->validate([
        'period_number' => 'required|integer|min:1',
        'time'          => 'required|string|max:50',
        'mon'           => 'nullable|string|max:100',
        'tue'           => 'nullable|string|max:100',
        'wed'           => 'nullable|string|max:100',
        'thu'           => 'nullable|string|max:100',
        'fri'           => 'nullable|string|max:100',
        'sat'           => 'nullable|string|max:100',
    ]);

    // Ensure timetable always stays linked to the logged-in teacher
    $validated['teacher_id'] = Auth::guard('teacher')->id();

    $timetable->update($validated);

    return redirect()->route('timetables.index')->with('success', 'Period updated.');
}

public function show(Timetable $timetable)
{
    return view('timetables.show', compact('timetable'));
}

public function edit(Timetable $timetable)
{
    return view('timetables.edit', compact('timetable'));
}


   public function destroy($id)
{
    $timetable = Timetable::findOrFail($id);
    $timetable->delete();

    return redirect()->route('timetables.index')->with('success', 'Period deleted successfully.');
}

public function getTodayLectures()
{
    $teacher = Auth::guard('teacher')->user();

    $dayMap = [
        'Mon' => 'mon',
        'Tue' => 'tue',
        'Wed' => 'wed',
        'Thu' => 'thu',
        'Fri' => 'fri',
        'Sat' => 'sat',
    ];

    $todayColumn = $dayMap[date('D')] ?? null;

    if (!$todayColumn) {
        return []; 
    }

    $lectures = Timetable::where('teacher_id', $teacher->id)
        ->whereNotNull($todayColumn)
        ->orderBy('period_number')
        ->get(['period_number', 'time', $todayColumn]);

    return $lectures;
}
public function adminEdit(Timetable $timetable)
{
    // No role check here if protected by 'role:admin' middleware.
    // Use a dedicated view for Admin editing (admin.timetables.edit)
    return view('admin.timetables.edit', compact('timetable')); 
}

public function adminUpdate(Request $request, Timetable $timetable)
{
    $validated = $request->validate([
        'period_number' => 'required|integer|min:1',
        'time'          => 'required|string|max:50',
        'mon'           => 'nullable|string|max:100',
        'tue'           => 'nullable|string|max:100',
        'wed'           => 'nullable|string|max:100',
        'thu'           => 'nullable|string|max:100',
        'fri'           => 'nullable|string|max:100',
        'sat'           => 'nullable|string|max:100',
    ]);
    
    // NOTE: We do NOT set teacher_id here, as we are updating an existing record
    // that already has the correct teacher_id.

    $timetable->update($validated); 

    // Redirect back to the admin dashboard for that specific teacher
    return redirect()->route('admin.dashboard', ['teacher_id' => $timetable->teacher_id])
                     ->with('success', 'Timetable updated successfully by Admin.');
}
}
