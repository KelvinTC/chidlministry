<?php

namespace App\Models;

use App\Core\DefaultModel;
use App\Filters\core\HasModelFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property mixed path
 */
class ReportRequest extends DefaultModel
{
    use HasModelFilter;

    /**
     * @return HasOne
     */
    public function report(): HasOne
    {
        return $this->hasOne(Report::class , 'id' , 'report_id');
    }

    /**
     * @return HasOne
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class , 'id' , 'user_id');
    }
}
