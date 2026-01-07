<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MealPlanService;
use App\Models\WeeklyMealPlan;
use App\Models\MealPlanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlanController extends Controller
{
    protected $mealService;

    public function __construct(MealPlanService $mealService)
    {
        $this->mealService = $mealService;
    }

    // GET /api/meal-plans
    public function index(Request $request)
    {
        $query = WeeklyMealPlan::query()->orderBy('week_start_date', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->boolean('upcoming')) {
            $query->upcoming();
        }

        return response()->json($query->get());
    }

    // GET /api/meal-plans/current
    public function current()
    {
        $plan = $this->mealService->getCurrentWeekPlan();
        
        if (!$plan) {
            return response()->json(['message' => 'Bu hafta için yayınlanmış plan bulunamadı.'], 404);
        }

        return response()->json($this->mealService->getFormattedWeeklyMenu($plan->id));
    }

    // GET /api/meal-plans/{id}
    public function show($id)
    {
        return response()->json($this->mealService->getFormattedWeeklyMenu($id));
    }

    // POST /api/meal-plans
    public function store(Request $request)
    {
        $request->validate([
            'week_start_date' => 'required|date',
        ]);

        try {
            $plan = $this->mealService->createWeeklyPlan(
                $request->week_start_date,
                $request->title,
                Auth::id()
            );

            return response()->json(['success' => true, 'plan' => $plan, 'message' => 'Plan oluşturuldu.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    // PUT /api/meal-plans/{id}
    public function update(Request $request, $id)
    {
        $plan = WeeklyMealPlan::findOrFail($id);
        $plan->update($request->only(['title', 'notes']));
        return response()->json(['success' => true, 'message' => 'Plan güncellendi.']);
    }

    // POST /api/meal-plans/{id}/publish
    public function publish($id)
    {
        $this->mealService->publishPlan($id);
        return response()->json(['success' => true, 'message' => 'Plan yayınlandı.']);
    }

    // POST /api/meal-plans/{id}/archive
    public function archive($id)
    {
        $plan = WeeklyMealPlan::findOrFail($id);
        $plan->archive();
        $plan->save();
        return response()->json(['success' => true, 'message' => 'Plan arşivlendi.']);
    }
    
    // DELETE /api/meal-plans/{id}
    public function destroy($id)
    {
        $plan = WeeklyMealPlan::withTrashed()->findOrFail($id);
        // Force delete to remove from DB permanently as requested
        // This should also trigger cascade delete for details if DB is configured, 
        // OR we should manually delete details if not. 
        // Assuming DB cascade or manual cleanup needed.
        // Let's manually delete details to be safe since we are force deleting.
        $plan->details()->forceDelete(); 
        $plan->forceDelete();
        
        return response()->json(['success' => true, 'message' => 'Plan ve yemekleri kalıcı olarak silindi.']);
    }

    // POST /api/meal-plans/{id}/meals
    // Adding a specific meal entry
    public function storeMeal(Request $request, $id)
    {
        $request->validate([
            'day_of_week' => 'required|in:pazartesi,sali,carsamba,persembe,cuma,cumartesi,pazar',
            'meal_time' => 'required|in:kahvalti,ogle,ikindi,aksam',
            'meal_item_id' => 'required|exists:meal_items,id',
        ]);

        $detail = $this->mealService->addMealToPlan(
            $id,
            $request->day_of_week,
            $request->meal_time,
            $request->meal_item_id,
            $request->portion_note,
            $request->integer('display_order', 0)
        );

        return response()->json(['success' => true, 'detail' => $detail]);
    }

    // DELETE /api/meal-plans/{planId}/meals/{detailId}
    public function destroyMeal($planId, $detailId)
    {
        $detail = MealPlanDetail::where('meal_plan_id', $planId)->findOrFail($detailId);
        $detail->delete();
        return response()->json(['success' => true, 'message' => 'Öğün plandan kaldırıldı.']);
    }
}
