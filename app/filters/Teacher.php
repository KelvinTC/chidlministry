<?php

namespace App\Filters;

use App\Filters\Core\ModelFilter;

class TeacherFilter extends ModelFilter
{
    protected $filters = [
        'search',
        'status'
    ];

    protected $equal = [
        'id',
        'status',
        'subject'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $sort = [
        'id',
        'first_name',
        'last_name',
        'subject',
        'created_at',
        'updated_at'
    ];

    protected $search = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'subject',
        'classes.name'
    ];
}
