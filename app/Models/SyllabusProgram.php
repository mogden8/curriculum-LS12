<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('syllabi_programs', 'id')]
#[Fillable('syllabus_id', 'program_id')]
class SyllabusProgram extends Model
{
    use HasFactory;

    protected $guarded = 'id';

}
