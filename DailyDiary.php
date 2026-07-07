<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyDiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'periodnumber',
        'time',
        'class',
        'topicstought',
        'other_activities',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
