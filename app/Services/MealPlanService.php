<?php

namespace App\Services;

use App\Models\WeeklyMealPlan;
use App\Models\MealPlanDetail;
use Carbon\Carbon;

class MealPlanService
{
    /**
     * Yeni haftalık plan oluştur
     */
    public function createWeeklyPlan(string $weekStartDate, ?string $title = null, ?int $createdBy = null): WeeklyMealPlan {
        // 1. Tarih validasyonu (Pazartesi mi?)
        $startDate = Carbon::parse($weekStartDate);
        
        if (!$startDate->isMonday()) {
            throw new \Exception('Başlangıç tarihi Pazartesi olmalı!');
        }
        
        // 2. Bu haftaya plan var mı?
        $existing = WeeklyMealPlan::whereDate('week_start_date', $startDate)->first();
        if ($existing) {
            throw new \Exception('Bu hafta için zaten plan var!');
        }
        
        // 3. Plan oluştur
        $endDate = $startDate->copy()->endOfWeek(); // Pazar
        
        return WeeklyMealPlan::create([
            'week_start_date' => $startDate,
            'week_end_date' => $endDate,
            'title' => $title ?? $startDate->isoFormat('D MMM') . ' - ' . $endDate->isoFormat('D MMM Y'),
            'status' => 'draft',
            'created_by' => $createdBy,
        ]);
    }
    
    /**
     * Plana öğün ekle
     */
    public function addMealToPlan(
        int $planId,
        string $day,
        string $mealTime,
        int $mealItemId,
        ?string $portionNote = null,
        int $displayOrder = 0
    ): MealPlanDetail {
        return MealPlanDetail::create([
            'meal_plan_id' => $planId,
            'day_of_week' => $day,
            'meal_time' => $mealTime,
            'meal_item_id' => $mealItemId,
            'portion_note' => $portionNote,
            'display_order' => $displayOrder,
        ]);
    }
    
    /**
     * Planı yayınla
     */
    public function publishPlan(int $planId): WeeklyMealPlan
    {
        $plan = WeeklyMealPlan::findOrFail($planId);
        $plan->publish(); // Model method handles status and published_at
        $plan->save();
        
        return $plan;
    }
    
    /**
     * Aktif haftanın planını getir (Taslak veya Yayınlanmış)
     */
    public function getCurrentWeekPlan(): ?WeeklyMealPlan
    {
        // 1. Try to find published plan for *exactly* this week
        $published = WeeklyMealPlan::currentWeek()->published()->first();
        if ($published) return $published;

        // 2. Fallback: Find the *latest* published plan (future or past, but preferably upcoming/recent)
        // This ensures if a user creates a plan for "Next Week" and hits print, they get that plan.
        $latestPublished = WeeklyMealPlan::published()
            ->orderBy('week_start_date', 'desc')
            ->first();
            
        if ($latestPublished) return $latestPublished;

        // 3. Fallback to draft for current week (original logic)
        return WeeklyMealPlan::currentWeek()->first();
    }
    
    /**
     * Haftalık menüyü formatla (Frontend için)
     */
    public function getFormattedWeeklyMenu(int $planId): array
    {
        $plan = WeeklyMealPlan::with(['details.mealItem.category'])
            ->findOrFail($planId);
        
        $days = ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar'];
        $mealTimes = ['kahvalti', 'ogle', 'ikindi', 'aksam'];
        
        $menu = [];
        
        foreach ($days as $day) {
            $menu[$day] = [];
            
            foreach ($mealTimes as $time) {
                $meals = $plan->details
                    ->where('day_of_week', $day)
                    ->where('meal_time', $time)
                    ->sortBy('display_order'); // Collection sorting since loaded
                
                // If using query scope scopeOrdered inside relation load:
                // But here we are filtering a loaded collection.
                
                $menu[$day][$time] = $meals->map(function ($detail) {
                    return [
                        'id' => $detail->id, // Plan Detail ID
                        'meal_item_id' => $detail->meal_item_id,
                        'name' => $detail->mealItem->name ?? 'Silinmiş Yemek',
                        'category' => $detail->mealItem?->category?->name ?? '',
                        'description' => $detail->mealItem?->description,
                        'allergens' => $detail->mealItem?->allergen_list ?? '',
                        'is_vegetarian' => $detail->mealItem?->is_vegetarian ?? false,
                        'portion_note' => $detail->portion_note,
                        'display_order' => $detail->display_order,
                    ];
                })->values()->toArray();
            }
        }
        
        return [
            'plan' => [
                'id' => $plan->id,
                'title' => $plan->title,
                'week_range' => $plan->week_range,
                'status' => $plan->status,
                'notes' => $plan->notes,
                'is_published' => $plan->is_published,
                'is_draft' => $plan->is_draft,
            ],
            'menu' => $menu,
        ];
    }
}
