<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Workload Model
 * Represents the workloads table and its relationship with the Teacher model.
 */
class Workload extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id', 'class', 'semester', 'subject_title', 'num_periods',
    ];
public function teacher()
{
    return $this->belongsTo(Teacher::class, 'teacher_id');
}



}