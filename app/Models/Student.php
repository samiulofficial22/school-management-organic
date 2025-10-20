<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'roll',
        'class_id',
        'section',
        'dob',
        'guardian_name',
        'guardian_phone',
        'profile_image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
    
    public function studentAttendances()
    {
        return $this->hasMany(StudentAttendance::class, 'student_id');
    }

    public function attendanceToday()
    {
        return $this->hasOne(StudentAttendance::class, 'student_id')
                    ->where('date', now()->toDateString());
    }
}

