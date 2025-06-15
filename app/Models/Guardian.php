<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'national_id',
        'phone',
//        'email',
        'address'
    ];

    // Relationship with Children (many-to-many without pivot table)
    public function children()
    {
        return $this->belongsToMany(Child::class, 'child_guardian')
            ->withPivot('relationship', 'is_authorized');
    }
}
