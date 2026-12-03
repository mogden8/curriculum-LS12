<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table(key: 'a_method_id')]
#[Fillable('a_method', 'weight', 'course_id')]
class AssessmentMethod extends Model
{
    use HasFactory;

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\LearningOutcome::class)->using(\App\Models\OutcomeAssessment::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Course::class);
    }
}
