<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalMemo extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'profile_picture',
        'qualification',
        'designation',
        'department',
        'mobile',
        'aadhar',
        'blood_group',
        'dob',
        'date_of_appointment',
        'approval_number',
        'pay_scale',
        'grade_pay',
        'address',
    ];

public function teacher()
{
    return $this->belongsTo(Teacher::class, 'teacher_id');
}


}
