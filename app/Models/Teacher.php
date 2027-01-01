<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class Teacher extends Model implements HasMedia
{
    use HasFactory, LogsActivity;
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'education',
        'path',
    ];
       public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile')
             ->singleFile();
    }
     public function subjects()
    {
        return $this->belongsToMany(
        Subject::class,
        'teacher_subject'
    );
    }
    public function subjectAllocation(){
        return $this->hasMany(TeacherSubjectAllocation::class);
    }
    public function assignments(){
        return $this->hasMany(Assignment::class);
    }
    
}
