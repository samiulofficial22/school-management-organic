<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'class_id',
        'date',
        'status',
        'type',
        'taken_by',
        'remarks',
        'check_in_time',
        'check_out_time',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function takenBy()
    {
        return $this->belongsTo(User::class, 'taken_by');
    }

    public function classRoom()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
