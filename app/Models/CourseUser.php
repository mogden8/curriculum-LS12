<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[WithoutIncrementing]
#[Guarded('permission')]
#[Fillable('user_id', 'course_id')]
class CourseUser extends Model
{
    use HasFactory;

    protected $primary = 'id';

}
