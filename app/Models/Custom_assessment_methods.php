<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'custom_method_id')]
#[Fillable('custom_methods')]
class Custom_assessment_methods extends Model
{
    use HasFactory;

}
