<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email','role','password'];
    protected $hidden = ['password', 'remember_token'];
    
    public function personalmemo()
    {
        return $this->hasOne(\App\Models\PersonalMemo::class, 'teacher_id');
    }

    public function workload()
    {
        return $this->hasMany(\App\Models\Workload::class, 'teacher_id');
    }
}