<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class WeeklyMealPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'week_start_date',
        'week_end_date',
        'title',
        'status',
        'notes',
        'created_by',
        'published_at',
    ];

    protected $casts = [
        'week_start_date' => 'date',
        'week_end_date' => 'date',
        'published_at' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(MealPlanDetail::class, 'meal_plan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getWeekRangeAttribute()
    {
        // "6 Ocak - 12 Ocak 2026" (Localed date dependent on Carbon setup)
        return $this->week_start_date->isoFormat('D MMMM') . ' - ' . $this->week_end_date->isoFormat('D MMMM Y');
    }

    public function getIsPublishedAttribute()
    {
        return $this->status === 'published';
    }

    public function getIsDraftAttribute()
    {
        return $this->status === 'draft';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeCurrentWeek($query)
    {
        $today = Carbon::today();
        return $query->whereDate('week_start_date', '<=', $today)
                     ->whereDate('week_end_date', '>=', $today);
    }

    public function scopeUpcoming($query)
    {
        $today = Carbon::today();
        return $query->whereDate('week_start_date', '>', $today);
    }

    public function publish()
    {
        $this->status = 'published';
        $this->published_at = now();
    }

    public function archive()
    {
        $this->status = 'archived';
    }
}
