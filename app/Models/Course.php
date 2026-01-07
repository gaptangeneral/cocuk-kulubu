<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    // Relationships
    public function sessions()
    {
        return $this->hasMany(Session::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Accessors
    
    public function schedules()
    {
        return $this->hasMany(CourseSchedule::class);
    }

    public function activeSchedules()
    {
        return $this->hasMany(CourseSchedule::class)->active()->effectiveNow();
    }

    public function getScheduleDaysAttribute()
    {
        return $this->activeSchedules
                    ->pluck('day_name_turkish')
                    ->unique()
                    ->values()
                    ->toArray();
    }

    public function getTotalWeeklyHoursAttribute()
    {
        $minutes = $this->activeSchedules->sum(function($schedule) {
            return $schedule->duration_minutes;
        });
        
        return round($minutes / 60, 1);
    }
    public function getDurationAttribute()
    {
        if ($this->start_time && $this->end_time) {
            return $this->start_time->diffInMinutes($this->end_time);
        }
        return 0;
    }

    public function getIsActiveAttribute()
    {
        $now = now();
        return $this->status === 'published' &&
               $this->start_date <= $now &&
               ($this->end_date === null || $this->end_date >= $now);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'published')
                     ->whereDate('start_date', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('end_date')
                           ->orWhereDate('end_date', '>=', now());
                     });
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByInstructor($query, $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }
}
