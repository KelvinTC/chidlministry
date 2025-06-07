<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'child_id',
        'date',
        'check_in',
        'check_out',
        'checked_by',
        'status',
        'notes'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime:H:i:s',
        'check_out' => 'datetime:H:i:s',
    ];

    /**
     * The possible attendance status values.
     *
     * @var array
     */
    public const STATUSES = [
        'present' => 'Present',
        'absent' => 'Absent',
        'checked_out' => 'Checked Out',
        'late' => 'Late'
    ];

    /**
     * Get the child associated with the attendance record.
     */
    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * Get the guardian who checked the child in/out.
     */
    public function guardian()
    {
        return $this->belongsTo(Guardian::class, 'checked_by', 'national_id');
    }

    /**
     * Scope a query to only include present records.
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope a query to only include absent records.
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope a query to only include late records.
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    /**
     * Scope a query to only include checked out records.
     */
    public function scopeCheckedOut($query)
    {
        return $query->where('status', 'checked_out');
    }

    /**
     * Get the duration of the attendance in minutes.
     * Returns null if either check_in or check_out is missing.
     */
    public function getDurationAttribute()
    {
        if ($this->check_in && $this->check_out) {
            return $this->check_out->diffInMinutes($this->check_in);
        }
        return null;
    }

    public function checkingGuardian()
    {
        return $this->belongsTo(Guardian::class, 'checked_by', 'national_id');
    }
}
