<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'op_subdesc')]
#[Fillable('op_subdesc')]
class OptionalPrioritiesSubdescription extends Model
{
    use HasFactory;

}
