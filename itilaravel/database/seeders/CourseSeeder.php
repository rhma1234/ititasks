<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Track;
use App\Models\Student;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::factory(10)->create();


        $tracks = Track::all();
        foreach ($courses as $course) {
            $course->tracks()->attach(
                $tracks->random(rand(1,3))->pluck('id')->toArray()
            );
        }

    
        $students = Student::all();
        foreach ($courses as $course) {
            $course->students()->attach(
                $students->random(rand(2,5))->pluck('id')->toArray()
            );
        }
    }
}
