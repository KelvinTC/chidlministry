<?php
/** @noinspection MethodShouldBeFinalInspection */
/** @noinspection MissingParameterTypeDeclarationInspection */
namespace App\Filters;


use App\Filters\core\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class ImageFilter extends BaseFilter
{
    protected $search = [
      'name',
    ];

    protected $equal = [
        'image_type' , 'image_id'
    ];

    protected $filters  = [
        'confirmed' , 'search'
    ];

    public function confirmed(Builder $builder, $value)
    {
        if ($value === "confirmed")
        {
            $builder = $builder->whereNotNull('confirmed');
        }

        if ($value === "null")
        {
            $builder = $builder->whereNull('confirmed');
        }

        return $builder;
    }

}
