<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Veli Logic
        if (auth()->user()->role === 'veli') {
            $student = auth()->user()->students->first();
            
            // Fetch Current Week Plan
            // 1. Prioritize Current Week (Published)
            $weeklyPlan = \App\Models\WeeklyMealPlan::currentWeek()->where('status', 'published')->first();
            
            // 2. If no current, try upcoming (Published)
            if (!$weeklyPlan) {
                $weeklyPlan = \App\Models\WeeklyMealPlan::upcoming()->where('status', 'published')->orderBy('week_start_date', 'asc')->first();
            }

            // 3. Fallback to latest available (Draft or Published)
            if (!$weeklyPlan) {
                 $weeklyPlan = \App\Models\WeeklyMealPlan::orderBy('week_start_date', 'desc')->first();
            }

            $formattedMenu = [];
            if ($weeklyPlan) {
                try {
                    $service = app(\App\Services\MealPlanService::class);
                    $result = $service->getFormattedWeeklyMenu($weeklyPlan->id);
                    $formattedMenu = $result['menu'];
                } catch (\Exception $e) {
                    // Log error or just ignore to avoid blank screen
                    $formattedMenu = [];
                }
            }

            return view('dashboard.veli', compact('student', 'weeklyPlan', 'formattedMenu'));
        }

        // Calisan (Teacher) Logic
        if (auth()->user()->role === 'calisan') {
             return view('dashboard.teacher');
        }

        // Admin/Calisan Logic
        $totalStudents = Student::count();
        
        // Total revenue: sum of all paid amounts from installments
        $totalRevenue = Installment::where('status', 'odendi')->sum('paid_amount');
        
        // Remaining debt: sum of all unpaid amounts
        $remainingDebt = Installment::where('status', 'odenmedi')->sum('amount') - 
                          Installment::where('status', 'odenmedi')->sum('paid_amount');
        
        // Overdue payments: unpaid installments where term_date is in the past
        $overduePayments = Installment::where('status', 'odenmedi')
            ->where('term_date', '<', now())
            ->count();
        
        // Recent transactions: last 5 paid installments
        $recentTransactions = Installment::where('status', 'odendi')
            ->with('student')
            ->orderBy('paid_date', 'desc')
            ->limit(5)
            ->get();
        
        // Get institution settings
        $institution_name = Setting::where('key', 'institution_name')->value('value') ?? 'Çocuk Kulübü';
        $institution_phone = Setting::where('key', 'institution_phone')->value('value');
        $institution_address = Setting::where('key', 'institution_address')->value('value');
        
        // Calculate monthly revenue and expenses for chart (last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth();
            $monthEnd = now()->subMonths($i)->endOfMonth();
            
            $monthlyStats[] = [
                'month' => now()->subMonths($i)->locale('tr')->isoFormat('MMM'), // Turkish Short Month
                'revenue' => Installment::where('status', 'odendi')
                    ->whereBetween('paid_date', [$monthStart, $monthEnd])
                    ->sum('paid_amount'),
                'expenses' => \App\Models\TeacherPayment::whereBetween('payment_date', [$monthStart, $monthEnd])
                    ->sum('amount')
            ];
        }

        // Student Demographics (By Grade)
        $studentGrades = Student::select('grade_level', \DB::raw('count(*) as total'))
            ->groupBy('grade_level')
            ->pluck('total', 'grade_level')
            ->all();
            
        // Payment Status Distribution
        $paymentStats = [
            'paid' => Installment::where('status', 'odendi')->count(),
            'partial' => Installment::where('status', 'kismen_odendi')->count(),
            'pending' => Installment::where('status', 'odenmedi')->where('term_date', '>=', now())->count(),
            'overdue' => Installment::where('status', 'odenmedi')->where('term_date', '<', now())->count(),
        ];

        return view('dashboard.index', compact(
            'institution_name',
            'institution_phone',
            'institution_address',
            'totalStudents',
            'totalRevenue',
            'remainingDebt',
            'overduePayments',
            'recentTransactions',
            'recentTransactions',
            'monthlyStats',
            'studentGrades',
            'paymentStats'
        ));
    }
}
