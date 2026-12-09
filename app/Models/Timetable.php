<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TeacherSubjectAllocation;
class Timetable extends Model
{
    protected $fillable = [
        'allocation_id',
        'day',
        'start_time',
        'end_time',
        'room',

    ];
    public function allocation(){
        return $this->belongsTo(TeacherSubjectAllocation::class,'allocation_id');
    }
    public function teacher()
{
    return $this->belongsTo(Teacher::class);
}

public function subject()
{
    return $this->belongsTo(Subject::class);
}

public function semester()
{
    return $this->belongsTo(Semester::class);
}
}
