<?php

namespace App\Models;

use App\Core\DefaultModel;
use App\Filters\core\HasModelFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;


/**
 * @property mixed id
 * @property mixed name
 * @property mixed description
 * @property mixed class
 * @property mixed component
 */

class Report extends DefaultModel
{
    use HasFactory, HasModelFilter;
}
