<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Filters\core\HasModelFilter;

class Guardian extends Model
{
    use HasFactory, HasModelFilter;

    protected $fillable = [
        'first_name',
        'last_name',
        'national_id',
        'phone',
        'email',
        'address',
        'relationship'
    ];

    // Optionally define specific searchable fields
    protected $searchable = [
        'first_name',
        'last_name',
        'national_id',
        'phone',
        'email'
    ];

    // Relationship with Children (many-to-many with pivot table)
    public function children()
    {
        return $this->belongsToMany(Child::class, 'child_guardian')
            ->withPivot('relationship', 'is_authorized');
    }

    // Add any Guardian-specific methods below
}
