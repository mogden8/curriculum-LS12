<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'cat_id')]
#[Fillable('cat_id', 'cat_name')]
class OptionalPriorityCategories extends Model
{
    use \Backpack\CRUD\app\Models\Traits\CrudTrait;
    use \Backpack\CRUD\app\Models\Traits\HasIdentifiableAttribute;
    use HasFactory;

    public function optionalPrioritySubcategories(): HasMany
    {
        return $this->hasMany(OptionalPrioritySubcategories::class, 'cat_id', 'cat_id');
    }
}
