<?php
namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class ClerkController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $teachersCount = Teacher::where('role', 'teacher')->count();
        return view('clerk.dash.dashboard', compact('teachersCount'));
    }

    // List all teachers
    public function teachersIndex()
    {
        $teachers = Teacher::with('personalmemo')
            ->where('role', 'teacher')
            ->orderBy('id', 'asc')
            ->get();

        return view('clerk.index', compact('teachers'));
    }

    // Show a single teacher profile
    public function teachersShow($id)
    {
        $teacher = Teacher::with('personalmemo')
            ->where('role', 'teacher')
            ->findOrFail($id);

        return view('clerk.show', compact('teacher'));
    }
}
