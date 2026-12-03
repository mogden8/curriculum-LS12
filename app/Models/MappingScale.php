<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(key: 'map_scale_id')]
#[Fillable('map_scale_id', 'title', 'abbreviation', 'description', 'colour', 'mapping_scale_categories_id')]
class MappingScale extends Model
{
    use \Backpack\CRUD\app\Models\Traits\CrudTrait;
    use \Backpack\CRUD\app\Models\Traits\HasIdentifiableAttribute;
    use HasFactory;

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'mapping_scale_programs', 'map_scale_id', 'program_id')->withTimestamps();
    }

    /*public function newPivot(Model $parent, array $attributes, $table, $exists, $using=NULL) {
        if ($parent instanceof MappingScale) {
            return new MappingScaleProgram($parent, $attributes, $table, $exists, $using=NULL);
        }
        return parent::newPivot($parent, $attributes, $table, $exists, $using=NULL);
    }*/
    public function mappingScalePrograms(): HasMany
    {
        return $this->hasMany(MappingScaleProgram::class);
    }
}
