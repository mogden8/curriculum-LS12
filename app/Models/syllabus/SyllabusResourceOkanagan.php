<?php

namespace App\Models\syllabus;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('syllabi_resources_okanagan')]
#[WithoutTimestamps]
#[Fillable('syllabus_id', 'o_syllabus_resource_id')]
class SyllabusResourceOkanagan extends Model
{
    use HasFactory;

}
