<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'subcat_id')]
#[Fillable('subcat_id', 'subcat_name', 'subcat_desc', 'cat_id', 'subcat_postamble')]
class OptionalPrioritySubcategories extends Model
{
    use \Backpack\CRUD\app\Models\Traits\CrudTrait;
    use \Backpack\CRUD\app\Models\Traits\HasIdentifiableAttribute;
    use HasFactory;

    public function optionalPriorities(): HasMany
    {
        return $this->hasMany(OptionalPriorities::class, 'subcat_id', 'subcat_id');
    }

    public function optionalPriorityCategory(): BelongsTo
    {
        return $this->belongsTo(OptionalPriorityCategories::class, 'cat_id', 'cat_id');
    }
}
