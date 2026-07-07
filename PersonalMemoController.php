<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PersonalMemo;
use Illuminate\Support\Facades\Auth;

class PersonalMemoController extends Controller
{
    // Show profile
    public function show()
    {
        $teacher = Auth::guard('teacher')->user(); // full Teacher model
        $memo = PersonalMemo::where('teacher_id', $teacher->id)->first();

        return view('personalmemos.profile', compact('teacher', 'memo'));
    }

    // Edit form
    public function edit()
    {
        $teacher = Auth::guard('teacher')->user(); 
        $memo = $teacher->personalMemo ?? new PersonalMemo();

        return view('personalmemos.edit', compact('teacher', 'memo'));
    }

    // Save or update
public function update(Request $request)
{
    $teacher = Auth::guard('teacher')->user();

    $validated = $request->validate([
        'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:50000',
        'qualification' => 'nullable|string|max:255',
        'designation' => 'nullable|string|max:255',
        'department' => 'nullable|string|max:255',
        'mobile' => 'nullable|string|max:20',
        'aadhar' => 'nullable|string|max:20',
        'blood_group' => 'nullable|string|max:10',
        'dob' => 'nullable|date',
        'date_of_appointment' => 'nullable|date',
        'approval_number' => 'nullable|string|max:50',
        'pay_scale' => 'nullable|string|max:50',
        'grade_pay' => 'nullable|string|max:50',
        'address' => 'nullable|string',
    ]);

    if ($request->hasFile('profile_picture')) {
        $filename = time() . '.' . $request->profile_picture->extension();
        $request->profile_picture->move(public_path('uploads/profile_pictures'), $filename);
        $validated['profile_picture'] = 'uploads/profile_pictures/' . $filename;
    }

    PersonalMemo::updateOrCreate(
        ['teacher_id' => $teacher->id],
        $validated + ['teacher_id' => $teacher->id]
    );

    return redirect()->route('personalmemos.profile')->with('success', 'Profile updated successfully!');
}

}
