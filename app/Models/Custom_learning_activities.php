<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'custom_activity_id')]
#[Fillable('custom_activities')]
class Custom_learning_activities extends Model
{
    use HasFactory;

}
