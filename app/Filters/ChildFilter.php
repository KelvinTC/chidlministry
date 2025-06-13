<?php

namespace App\Filters;

use App\Filters\Core\ModelFilter;

class ChildFilter extends ModelFilter
{
    protected $filters = [
        'search',
        'status',
        'class'
    ];

    protected $equal = [
        'id',
        'status',
        'class_id'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'date_of_birth'
    ];

    protected $range = [
        'date_of_birth'
    ];

    protected $sort = [
        'id',
        'first_name',
        'last_name',
        'date_of_birth',
        'created_at',
        'updated_at'
    ];

    protected $search = [
        'first_name',
        'last_name',
        'guardians.first_name',
        'guardians.last_name',
        'guardians.national_id',
        'class.name'
    ];

    public function class($value)
    {
        return $this->builder->whereHas('class', function($query) use ($value) {
            $query->where('name', 'like', "%{$value}%");
        });
    }
}
