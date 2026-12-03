<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table(key: 'l_activity_id')]
#[Fillable('l_activity', 'course_id', 'percentage')]
class LearningActivity extends Model
{
    use HasFactory;

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\LearningOutcome::class)->using(\App\Models\OutcomeActivity::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Course::class);
    }
}
