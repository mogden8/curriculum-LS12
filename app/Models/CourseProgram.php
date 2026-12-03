<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable('course_id', 'program_id', 'course_required', 'instructor_assigned', 'map_status')]
class CourseProgram extends Model
{
    use HasFactory;

}
