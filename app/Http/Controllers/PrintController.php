<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Assuming Students/Teachers are Users or specific models
use App\Models\CourseSchedule;
use App\Models\WeeklyMealPlan;
use App\Services\MealPlanService;
use App\Models\Student; // Verify model name
use App\Models\Teacher; // Verify if separate model exists

use App\Models\Setting;
use Illuminate\Support\Facades\View;

class PrintController extends Controller
{
    public function __construct()
    {
        // Share settings with all views in this controller
        $institution_name = Setting::get('institution_name', config('app.name'));
        $logo_path = Setting::get('logo_path');
        
        View::share('institution_name', $institution_name);
        View::share('logo_path', $logo_path);
    }
    public function students()
    {
        $students = \App\Models\Student::all();
        return view('exports.print.students', compact('students'));
    }

    public function teachers()
    {
        // Assuming 'calisan' or 'teacher' is the role. Based on previous usage in academy/index.blade.php it was 'calisan'.
        // Also checking if there is a 'teachers' scope or relationship.
        // The user logs/files show 'User::where("role", "calisan")' usage.
        $teachers = \App\Models\User::where('role', 'calisan')->with(['teacherProfile', 'teacherPayments', 'branches'])->get();
        return view('exports.print.teachers', compact('teachers'));
    }

    public function schedule()
    {
        // Re-using logic from CourseScheduleController
        $schedules = CourseSchedule::active()
            ->effectiveNow()
            ->with(['course.branch', 'instructor', 'classroom'])
            ->get();
            
        // Grouping logic needs to be in view or service
        $weekly = [
            'pazartesi' => [], 'sali' => [], 'carsamba' => [], 
            'persembe' => [], 'cuma' => [], 'cumartesi' => [], 'pazar' => []
        ];

        foreach ($schedules as $schedule) {
            if (isset($weekly[$schedule->day_of_week])) {
                $weekly[$schedule->day_of_week][] = $schedule;
            }
        }

        return view('exports.print.schedule', compact('weekly'));
    }

    public function mealPlan(MealPlanService $service)
    {
        $plan = $service->getCurrentWeekPlan();
        if (!$plan) {
            return abort(404, 'Aktif plan bulunamadı.');
        }
        $data = $service->getFormattedWeeklyMenu($plan->id);
        
        return view('exports.print.menu', compact('data'));
    }
}
