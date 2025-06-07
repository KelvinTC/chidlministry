<?php

namespace App\Filters;

use App\Filters\Core\ModelFilter;

class AttendanceFilter extends ModelFilter
{
    protected $filters = [
        'search',
        'status',
        'date_range'
    ];

    protected $equal = [
        'id',
        'status',
        'child_id'
    ];

    protected $dates = [
        'date',
        'check_in',
        'check_out',
        'created_at',
        'updated_at'
    ];

    protected $range = [
        'date',
        'check_in',
        'check_out'
    ];

    protected $sort = [
        'id',
        'date',
        'check_in',
        'check_out',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $search = [
        'child.first_name',
        'child.last_name',
        'guardian.first_name',
        'guardian.last_name',
        'guardian.national_id',
        'status'
    ];

//    public function date_range($value)
//    {
//        return $this->range($this->builder, "date,{$value}");
//    }
}
