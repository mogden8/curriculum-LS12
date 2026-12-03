<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OptionalPriorityCategories extends Model
{
    use \Backpack\CRUD\app\Models\Traits\CrudTrait;
    use \Backpack\CRUD\app\Models\Traits\HasIdentifiableAttribute;
    use HasFactory;

    protected $primaryKey = 'cat_id';

    protected $fillable = [
        'cat_id',
        'cat_name',
    ];

    public function optionalPrioritySubcategories(): HasMany
    {
        return $this->hasMany(OptionalPrioritySubcategories::class, 'cat_id', 'cat_id');
    }
}
