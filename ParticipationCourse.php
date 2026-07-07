<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;

class ParticipationCourse extends Model
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel convention
    protected $table = 'participation_orientation_refresher_courses';

    protected $fillable = [
        'teacher_id',
        'course_name',
        'date',
        'duration',
        'place',
    ];

    // Link back to teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
