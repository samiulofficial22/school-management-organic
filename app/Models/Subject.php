<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Section;
use App\Models\Mark;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class_id',
        'section_id',
        'teacher_id',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

      public function section()
    {
        return $this->belongsTo(Section::class);
    }
    
    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
