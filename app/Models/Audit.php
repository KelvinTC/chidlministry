<?php

namespace App\Models;

use App\Filters\core\HasModelFilter;
use App\Models\User;
use Carbon\Carbon;

/**
 * @property Carbon created_at
 */
class Audit extends \OwenIt\Auditing\Models\Audit
{
    use HasModelFilter;

    protected $appends = [
        'last_update' , 'created_at_read'
    ];

    public function getAuditableTypeAttribute($value){

        $config = [
            User::class => 'User',
        ];

        if (isset($config[$value]))
        {
            return $config[$value];
        }

        return "";


    }

    public function getEventAttribute($value)
    {

        return strtoupper($value);

    }

    /**
     * @return string
     */
    public function getLastUpdateAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * @return string
     */
    public function getCreatedAtReadAttribute()
    {
        return $this->created_at->format("Y-m-d H:i:s");
    }
}
