<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Table(key: 'mapping_scale_categories_id')]
#[Fillable('title', 'description', 'msc_title', 'Mappingtable')]
class MappingScaleCategory extends Model
{
    use \Backpack\CRUD\app\Models\Traits\CrudTrait;
    use HasFactory;

    public function mappingScales(): HasMany
    {
        return $this->hasMany(MappingScale::class, 'mapping_scale_categories_id', 'mapping_scale_categories_id');
    }

    public function getMappingtableAttribute()
    {
        $catID = request()->route()->parameter('id');
        $test = DB::table('mapping_scales')->where('mapping_scale_categories_id', $catID)->get();

        return json_encode($test);
    }

    public function setMappingtableAttribute($value)
    {
        $catID = request()->route()->parameter('id');
        $jdata = json_decode($value);
        if (! is_array($jdata)) {
            $jdata = [];
        }
        $existingScales = MappingScale::where('mapping_scale_categories_id', $catID)->get();
        $setScales = [];
        foreach ($existingScales as $sc) {
            array_push($setScales, $sc->map_scale_id);
        }
        $nSc = [];
        foreach ($jdata as $row) {
            if (property_exists($row, 'map_scale_id')) {
                array_push($nSc, $row->map_scale_id);
            }
        }

        $setDel = array_filter($setScales, function ($element) use ($nSc) {
            return ! (in_array($element, $nSc));
        });
        foreach ($jdata as $row) {
            $id = -1;
            if (property_exists($row, 'map_scale_id') && $row->map_scale_id != '') {
                $id = $row->map_scale_id;
            }
            if (in_array($id, $setScales)) {
                MappingScale::where('map_scale_id', $id)->update(['title' => $row->title, 'abbreviation' => $row->abbreviation, 'description' => $row->description, 'colour' => $row->colour]);
            } else {
                MappingScale::create(['mapping_scale_categories_id' => $catID, 'title' => $row->title, 'abbreviation' => $row->abbreviation, 'description' => $row->description, 'colour' => $row->colour]);
            }
        }

        MappingScale::whereIn('map_scale_id', $setDel)->delete();
    }
}
