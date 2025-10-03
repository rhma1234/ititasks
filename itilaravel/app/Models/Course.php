<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Course extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = [
        'name',
        'grade',
        'description',
        'image'

    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('course_images')->singleFile();
    }

    public function tracks()
    {
        return $this->belongsToMany(Track::class, 'course_track');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student');
    }
}
