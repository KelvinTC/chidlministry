<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'class_id',
//        'status'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function teachers()
    {
        return $this->hasManyThrough(Teacher::class, Classes::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function guardians()
    {
        return $this->belongsToMany(Guardian::class, 'child_guardian', 'child_id', 'guardian_id')
            ->withPivot('relationship', 'is_authorized');
    }

    public function currentAttendance()
    {
        return $this->hasOne(Attendance::class)
            ->whereDate('date', today())
            ->latest();
    }
}
