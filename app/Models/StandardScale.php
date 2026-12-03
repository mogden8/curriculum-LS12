<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Table(key: 'standard_scale_id')]
#[Fillable('standard_scale_id', 'scale_category_id', 'title', 'abbreviation', 'description', 'colour')]
class StandardScale extends Model
{
    use HasFactory;

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(LearningOutcome::class)->using(StandardsOutcomeMap::class);
    }

    public function standardsScaleCategory(): BelongsTo
    {
        return $this->belongsTo(StandardsScaleCategory::class, 'scale_category_id', 'scale_category_id');
    }
}
