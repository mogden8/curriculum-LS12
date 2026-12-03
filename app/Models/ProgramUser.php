<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[WithoutIncrementing]
#[Guarded('permission')]
#[Fillable('user_id', 'program_id')]
class ProgramUser extends Model
{
    use HasFactory;

    protected $primary = 'id';

}
