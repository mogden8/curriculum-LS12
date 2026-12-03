<?php

namespace App\Models\syllabus;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('syllabi_resources_vancouver')]
#[WithoutTimestamps]
#[Fillable('syllabus_id', 'v_syllabus_resource_id')]
class SyllabusResourceVancouver extends Model
{
    use HasFactory;

}
