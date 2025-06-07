<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'subject'
    ];

    // Relationship with Classes
    public function classes()
    {
        return $this->hasMany(Classes::class);
    }

    // Relationship with Children through Classes
    public function children()
    {
        return $this->hasManyThrough(Child::class, Classes::class);
    }
}
