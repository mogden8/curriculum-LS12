<?php

namespace App\Models\syllabus;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('syllabi_users')]
#[WithoutIncrementing]
#[Guarded('permission')]
#[Fillable('syllabus_id', 'user_id')]
class SyllabusUser extends Model
{
    use HasFactory;

    protected $primary = 'id';

}
