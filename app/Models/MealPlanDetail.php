<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MealPlanDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'meal_plan_id',
        'day_of_week',
        'meal_time',
        'meal_item_id',
        'portion_note',
        'display_order',
    ];

    protected $casts = [
        'display_order' => 'integer',
    ];

    public function mealPlan()
    {
        return $this->belongsTo(WeeklyMealPlan::class, 'meal_plan_id');
    }

    public function mealItem()
    {
        return $this->belongsTo(MealItem::class, 'meal_item_id');
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    public function scopeByMealTime($query, $time)
    {
        return $query->where('meal_time', $time);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }
}
