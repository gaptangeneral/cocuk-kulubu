<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class CourseSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'course_schedules';
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_until' => 'date',
        // We cast these to string to avoid full date issues, but accessing them as Carbon might be useful.
        // For H:i format, usually accessors or string works best if not using date logic.
        // Let's keep them as string (time) or use custom cast if needed. 
        // Laravel's 'datetime' cast expects a full date. For 'time' column, string is safer default.
        // But end user wants H:i.
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    public function getDurationMinutesAttribute()
    {
        if (!$this->start_time || !$this->end_time) return 0;
        
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);
        
        return $end->diffInMinutes($start);
    }

    public function getDayNameTurkishAttribute()
    {
        $days = [
            'pazartesi' => 'Pazartesi',
            'sali' => 'Salı',
            'carsamba' => 'Çarşamba',
            'persembe' => 'Perşembe',
            'cuma' => 'Cuma',
            'cumartesi' => 'Cumartesi',
            'pazar' => 'Pazar',
        ];

        return $days[$this->day_of_week] ?? ucfirst($this->day_of_week);
    }

    public function getTimeRangeAttribute()
    {
        $start = Carbon::parse($this->start_time)->format('H:i');
        $end = Carbon::parse($this->end_time)->format('H:i');
        return "{$start} - {$end}";
    }
    
    // Explicit formatters for JSON API
    public function getFormattedStartTimeAttribute()
    {
        return Carbon::parse($this->start_time)->format('H:i');
    }

    public function getFormattedEndTimeAttribute()
    {
        return Carbon::parse($this->end_time)->format('H:i');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    public function scopeByInstructor($query, $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }

    public function scopeByClassroom($query, $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    public function scopeEffectiveNow($query)
    {
        $now = now()->toDateString();
        return $query->where(function($q) use ($now) {
            $q->whereNull('effective_from')->orWhere('effective_from', '<=', $now);
        })->where(function($q) use ($now) {
            $q->whereNull('effective_until')->orWhere('effective_until', '>=', $now);
        });
    }
}
