<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyllabusCompletion extends Model
{
    use HasFactory;

    protected $table = 'syllabus_completions'; // ✅ add this
    protected $fillable = [
        'teacher_id',
        'class',
        'lectures_allocated',
        'lectures_taken',
        'percentage',
        'reason',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
