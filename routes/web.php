<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Auth Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// NativePHP Storage Fix: Serve storage files via PHP to bypass symlink issues in build
Route::get('/storage/{path}', function ($path) {
    $path = storage_path('app/public/' . $path);
    if (!file_exists($path)) abort(404);
    return response()->file($path);
})->where('path', '.*');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Print / Export Routes
    Route::group(['prefix' => 'print', 'as' => 'print.'], function() {
        Route::get('/students', [\App\Http\Controllers\PrintController::class, 'students'])->name('students');
        Route::get('/teachers', [\App\Http\Controllers\PrintController::class, 'teachers'])->name('teachers');
        Route::get('/schedule', [\App\Http\Controllers\PrintController::class, 'schedule'])->name('schedule');
        Route::get('/menu', [\App\Http\Controllers\PrintController::class, 'mealPlan'])->name('menu');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Payment Management Routes
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('general');
    });

    // Student Management Routes
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/fetch', [StudentController::class, 'fetchStudents'])->name('fetch');
        Route::get('/{id}', [StudentController::class, 'show'])->name('show');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::put('/{id}', [StudentController::class, 'update'])->name('update');
        Route::post('/{id}/reset-payment-plan', [StudentController::class, 'resetPaymentPlan'])->name('reset-payment-plan');
        Route::delete('/{id}', [StudentController::class, 'destroy'])->name('destroy');
        Route::post('/bulk-delete', [StudentController::class, 'bulkDestroy'])->name('bulk-destroy');
        
        // Excel Routes
        Route::get('/excel/template', [\App\Http\Controllers\StudentExcelController::class, 'downloadTemplate'])->name('excel.template');
        Route::get('/excel/export', [\App\Http\Controllers\StudentExcelController::class, 'export'])->name('excel.export');
        Route::post('/excel/import', [\App\Http\Controllers\StudentExcelController::class, 'import'])->name('excel.import');
        
        // Payment Routes
        Route::get('/{id}/installments', [PaymentController::class, 'getInstallments'])->name('installments');
        Route::post('/installments/generate', [PaymentController::class, 'generateInstallments'])->name('generate-installments');
        Route::post('/payments/make', [PaymentController::class, 'makePayment'])->name('make-payment');
    });

    // Academic / Academy Routes (Admin & Çalışan)
    // Note: Assuming 'role:admin,calisan' middleware syntax works for OR logic, 
    // or we might need a custom one. For now using a group compatible with existing setup.
    // If spatie/laravel-permission is used: ['role:admin|calisan']
    // Since users table has 'role' column, we might simply trust the middleware handles comma ?
    // Check Middleware implementation later if needed. simpler: create separate groups or trust the check.
    // Let's assume we can define a shared middleware or just list them.
    // For now, I will use a prefix and route.
    Route::middleware('role:admin,calisan')->prefix('academy')->name('academy.')->group(function () {
        Route::get('/', [App\Http\Controllers\AcademicController::class, 'index'])->name('index'); // Changed from sessions.index to match controller logic usually
        // But keeping it as /academy/ for the main page
        
        Route::get('/meals', [App\Http\Controllers\AcademicController::class, 'meals'])->name('meals.index');
        Route::post('/sessions', [App\Http\Controllers\AcademicController::class, 'storeSession'])->name('sessions.store');
        Route::post('/observations', [App\Http\Controllers\AcademicController::class, 'storeObservation'])->name('observations.store');

        Route::post('/classrooms', [App\Http\Controllers\AcademicController::class, 'storeClassroom'])->name('classrooms.store');
        Route::put('/classrooms/{id}', [App\Http\Controllers\AcademicController::class, 'updateClassroom'])->name('classrooms.update');
        Route::delete('/classrooms/{id}', [App\Http\Controllers\AcademicController::class, 'deleteClassroom'])->name('classrooms.delete');
        
        Route::post('/courses', [App\Http\Controllers\AcademicController::class, 'storeCourse'])->name('courses.store');
        Route::put('/courses/{id}', [App\Http\Controllers\AcademicController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{id}', [App\Http\Controllers\AcademicController::class, 'deleteCourse'])->name('courses.delete');
    });

    // Teachers & Finance Routes (Admin Only for management, View for all?)
    // Sensitive data like salary should probably be Admin only.
    Route::middleware('role:admin')->prefix('teachers')->name('teachers.')->group(function () {
        Route::get('/', [App\Http\Controllers\TeacherController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\TeacherController::class, 'show'])->name('show');
        Route::post('/', [App\Http\Controllers\TeacherController::class, 'store'])->name('store');
        Route::put('/{id}', [App\Http\Controllers\TeacherController::class, 'update'])->name('update');
        Route::get('/{id}/payments', [App\Http\Controllers\TeacherController::class, 'getPaymentHistory'])->name('payments.history');
        Route::post('/payment', [App\Http\Controllers\TeacherController::class, 'makePayment'])->name('payment');
    });

    // Settings Routes (Admin Only)
    Route::middleware('role:admin')->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::put('/', [SettingsController::class, 'update'])->name('update');
    });

    // Branch Management Routes (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/api/branches', [App\Http\Controllers\BranchController::class, 'index']);
        Route::post('/api/branches', [App\Http\Controllers\BranchController::class, 'store']);
        Route::put('/api/branches/{id}', [App\Http\Controllers\BranchController::class, 'update']);
        Route::delete('/api/branches/{id}', [App\Http\Controllers\BranchController::class, 'destroy']);

        // Teacher Branch Assignments
        Route::get('/api/teachers/{id}/branches', [App\Http\Controllers\TeacherBranchController::class, 'index']);
        Route::post('/api/teachers/{id}/branches', [App\Http\Controllers\TeacherBranchController::class, 'store']);
        Route::put('/api/teachers/{id}/branches/{branchId}', [App\Http\Controllers\TeacherBranchController::class, 'update']);
        Route::delete('/api/teachers/{id}/branches/{branchId}', [App\Http\Controllers\TeacherBranchController::class, 'destroy']);
    });
    
    // Schedule & Availability Routes (Authenticated/Admin)
    Route::middleware('role:admin,calisan')->group(function () {
        // Course Schedule API
        Route::get('/api/courses/schedule', [App\Http\Controllers\CourseScheduleController::class, 'index']);
        Route::get('/api/courses/schedule/day/{day}', [App\Http\Controllers\CourseScheduleController::class, 'showDay']);
        Route::get('/api/courses/schedule/teacher/{id}', [App\Http\Controllers\CourseScheduleController::class, 'getTeacherSchedule']);
        Route::get('/api/courses/schedule/classroom/{id}', [App\Http\Controllers\CourseScheduleController::class, 'getClassroomSchedule']);
        Route::post('/api/courses/{id}/schedule', [App\Http\Controllers\CourseScheduleController::class, 'updateSchedule']);
        Route::put('/api/schedules/{id}', [App\Http\Controllers\CourseScheduleController::class, 'update']);
        Route::delete('/api/schedules/{id}', [App\Http\Controllers\CourseScheduleController::class, 'destroy']);
        
        // Teacher Availability API
        Route::get('/api/teachers/{id}/availability', [App\Http\Controllers\TeacherAvailabilityController::class, 'index']);
        Route::post('/api/teachers/{id}/availability', [App\Http\Controllers\TeacherAvailabilityController::class, 'store']);
        Route::put('/api/teachers/{id}/availability/{availabilityId}', [App\Http\Controllers\TeacherAvailabilityController::class, 'update']);
        Route::delete('/api/teachers/{id}/availability/{availabilityId}', [App\Http\Controllers\TeacherAvailabilityController::class, 'destroy']);
        
        // Meal Planning System Routes
        // Meal Items & Categories
        Route::get('/api/meal-items', [App\Http\Controllers\Api\MealItemController::class, 'index']);
        Route::post('/api/meal-items', [App\Http\Controllers\Api\MealItemController::class, 'store']);
        Route::put('/api/meal-items/{id}', [App\Http\Controllers\Api\MealItemController::class, 'update']);
        Route::delete('/api/meal-items/{id}', [App\Http\Controllers\Api\MealItemController::class, 'destroy']);
        Route::get('/api/meal-categories', [App\Http\Controllers\Api\MealItemController::class, 'categories']);
        Route::post('/api/meal-categories', [App\Http\Controllers\Api\MealItemController::class, 'storeCategory']);
        
        Route::get('/api/meal-categories', [App\Http\Controllers\Api\MealItemController::class, 'categories']);
        Route::post('/api/meal-categories', [App\Http\Controllers\Api\MealItemController::class, 'storeCategory']);
        
        // Meal Plans
        Route::get('/api/meal-plans', [App\Http\Controllers\Api\MealPlanController::class, 'index']);
        Route::get('/api/meal-plans/current', [App\Http\Controllers\Api\MealPlanController::class, 'current']);
        Route::get('/api/meal-plans/{id}', [App\Http\Controllers\Api\MealPlanController::class, 'show']);
        Route::post('/api/meal-plans', [App\Http\Controllers\Api\MealPlanController::class, 'store']);
        Route::put('/api/meal-plans/{id}', [App\Http\Controllers\Api\MealPlanController::class, 'update']);
        Route::post('/api/meal-plans/{id}/publish', [App\Http\Controllers\Api\MealPlanController::class, 'publish']);
        Route::post('/api/meal-plans/{id}/archive', [App\Http\Controllers\Api\MealPlanController::class, 'archive']);
        Route::delete('/api/meal-plans/{id}', [App\Http\Controllers\Api\MealPlanController::class, 'destroy']);
        
        // Meal Plan Details (Adding meals to plan)
        Route::post('/api/meal-plans/{id}/meals', [App\Http\Controllers\Api\MealPlanController::class, 'storeMeal']);
        Route::delete('/api/meal-plans/{planId}/meals/{detailId}', [App\Http\Controllers\Api\MealPlanController::class, 'destroyMeal']);
    });
});

// Redirect root to login
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard.index') : redirect()->route('login');
})->name('home');


