<?php

namespace App\Filters;

use App\Filters\Core\ModelFilter;

class ClassesFilter extends ModelFilter
{
    protected $filters = [
        'search',
        'grade_level'
    ];

    protected $equal = [
        'id',
        'grade_level',
        'teacher_id'
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $sort = [
        'id',
        'name',
        'grade_level',
        'created_at',
        'updated_at'
    ];

    protected $search = [
        'name',
        'grade_level',
        'teacher.first_name',
        'teacher.last_name'
    ];
}
