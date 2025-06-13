<?php
/** @noinspection MethodShouldBeFinalInspection */
/** @noinspection MissingParameterTypeDeclarationInspection */
namespace App\Filters;


use App\Filters\core\ModelFilter;

class SystemFilter extends ModelFilter
{
    protected  $filters = [
        'search'
    ];

    protected  $equal = [
        'id',
    ];

    protected  $dates = [
        'created_at',
        'updated_at'
    ];
    protected  $sort = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected $search = [
      'name',
      'value',
      'description',
    ];

}
