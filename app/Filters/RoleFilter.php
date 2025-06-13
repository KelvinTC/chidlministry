<?php
/** @noinspection MethodShouldBeFinalInspection */
/** @noinspection MissingParameterTypeDeclarationInspection */
namespace App\Filters;


use App\Filters\core\ModelFilter;

class RoleFilter extends BaseFilter
{
    protected $search = [
      'name',
    ];

}
