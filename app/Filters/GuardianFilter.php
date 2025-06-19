<?php

namespace App\Filters;

use App\Filters\Core\ModelFilter;

class GuardianFilter extends ModelFilter
{
    protected $filters = [
        'search',
        'status'
    ];

    protected $equal = [
        'id',
//        'status',
        'national_id',
        'first_name',
        'last_name',
        'phone',
         'email',
        'address'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $sort = [
        'id',
        'first_name',
        'last_name',
        'national_id',
        'created_at',
        'updated_at'
    ];

    protected $search = [
        'first_name',
        'last_name',
        'national_id',
        'phone',
        'email',
        'children.first_name',
        'children.last_name'
    ];
}
