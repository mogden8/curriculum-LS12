<?php

namespace App\Models\syllabus;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Guarded('id', 'course_id')]
class Syllabus extends Model
{
    use HasFactory;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\User::class, 'syllabi_users', 'syllabus_id', 'user_id')->withPivot('permission');
    }
}
