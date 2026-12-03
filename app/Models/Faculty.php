<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'faculty_id')]
#[Fillable('faculty', 'campus_id')]
class Faculty extends Model
{
    use HasFactory;

    protected $guarded = 'faculty_id';

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id', 'campus_id');
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'department_id', 'department_id');
    }
}
