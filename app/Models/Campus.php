<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'campus_id')]
#[Fillable('campus')]
class Campus extends Model
{
    use HasFactory;

    protected $guarded = 'campus_id';

    public function faculties(): HasMany
    {
        return $this->hasMany(faculty::class, 'campus_id', 'campus_id');
    }
}
