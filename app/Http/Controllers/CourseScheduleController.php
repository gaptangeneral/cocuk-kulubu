<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSchedule;
use App\Http\Requests\CourseScheduleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseScheduleController extends Controller
{
    /**
     * Get weekly schedule for all active courses
     * GET /api/courses/schedule
     */
    public function index()
    {
        // 1. Get all active schedules with relations
        $schedules = CourseSchedule::active()
            ->effectiveNow()
            ->with(['course.branch', 'instructor', 'classroom'])
            ->get();

        // 2. Initialize structure
        $weekly = [
            'pazartesi' => [],
            'sali' => [],
            'carsamba' => [],
            'persembe' => [],
            'cuma' => [],
            'cumartesi' => [],
            'pazar' => [],
        ];

        // 3. Populate
        foreach ($schedules as $schedule) {
            if (isset($weekly[$schedule->day_of_week])) {
                $weekly[$schedule->day_of_week][] = $this->formatSchedule($schedule);
            }
        }

        return response()->json($weekly);
    }

    /**
     * Get schedule for a specific day
     * GET /api/courses/schedule/day/{day}
     */
    public function showDay($day)
    {
        $schedules = CourseSchedule::active()
            ->effectiveNow()
            ->byDay($day)
            ->with(['course.branch', 'instructor', 'classroom'])
            ->get()
            ->map(fn($s) => $this->formatSchedule($s));

        return response()->json($schedules);
    }

    /**
     * Get teacher's weekly schedule
     * GET /api/courses/schedule/teacher/{id}
     */
    public function getTeacherSchedule($id)
    {
        $schedules = CourseSchedule::active()
            ->effectiveNow()
            ->byInstructor($id)
            ->with(['course.branch', 'classroom'])
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return response()->json($schedules);
    }

    /**
     * Get classroom's weekly schedule
     * GET /api/courses/schedule/classroom/{id}
     */
    public function getClassroomSchedule($id)
    {
        $schedules = CourseSchedule::active()
            ->effectiveNow()
            ->byClassroom($id)
            ->with(['course.branch', 'instructor'])
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return response()->json($schedules);
    }

    /**
     * Add new schedule to a course
     * POST /api/courses/{id}/schedule
     */
    /**
     * Add new schedule to a course
     * POST /api/courses/{id}/schedule
     */
    public function updateSchedule(CourseScheduleRequest $request, $id)
    {
        // $id is course_id
        
        // Conflict Check
        $conflict = $this->checkConflict(
            $request->day_of_week, 
            $request->start_time, 
            $request->end_time, 
            $request->instructor_id, 
            $request->classroom_id
        );

        if ($conflict) {
            return response()->json(['success' => false, 'message' => $conflict], 409);
        }
        
        $schedule = CourseSchedule::create([
            'course_id' => $id,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'instructor_id' => $request->instructor_id,
            'classroom_id' => $request->classroom_id,
            'effective_from' => $request->effective_from,
            'effective_until' => $request->effective_until,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Ders programı eklendi.', 
            'schedule' => $schedule
        ]);
    }
    
    // PUT /api/schedules/{scheduleId}
    public function update(CourseScheduleRequest $request, $id) // $id is scheduleId
    {
        // Conflict Check (excluding self)
        $conflict = $this->checkConflict(
            $request->day_of_week, 
            $request->start_time, 
            $request->end_time, 
            $request->instructor_id, 
            $request->classroom_id,
            $id
        );

        if ($conflict) {
            return response()->json(['success' => false, 'message' => $conflict], 409);
        }

        $schedule = CourseSchedule::findOrFail($id);
        $schedule->update($request->validated());
        return response()->json(['success' => true, 'message' => 'Güncellendi']);
    }

    // DELETE /api/schedules/{scheduleId}
    public function destroy($id)
    {
        $schedule = CourseSchedule::findOrFail($id);
        $schedule->delete();
        return response()->json(['success' => true, 'message' => 'Silindi']);
    }

    private function checkConflict($day, $start, $end, $instructorId, $classroomId, $excludeId = null)
    {
        $query = CourseSchedule::active()
            ->where('day_of_week', $day)
            ->where(function ($q) use ($start, $end) {
                $q->where(function($sq) use ($start, $end) {
                    // Standard overlap check: (StartA < EndB) and (EndA > StartB)
                    // Here: (existing.start < new.end) and (existing.end > new.start)
                    $sq->where('start_time', '<', $end)
                       ->where('end_time', '>', $start);
                });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Check 1: Instructor Conflict
        // Clone query to avoid messing up check 2
        $teacherConflict = (clone $query)->where('instructor_id', $instructorId)->exists();
        if ($teacherConflict) {
            return 'Hata: Eğitmenin bu saat aralığında başka bir dersi var.';
        }

        // Check 2: Classroom Conflict
        $roomConflict = (clone $query)->where('classroom_id', $classroomId)->exists();
        if ($roomConflict) {
            return 'Hata: Sınıf bu saat aralığında dolu.';
        }

        return null;
    }

    private function formatSchedule($schedule)
    {
        return [
            'id' => $schedule->id,
            'course_id' => $schedule->course_id,
            'course_title' => $schedule->course->title ?? '-',
            'branch_name' => $schedule->course->branch->name ?? '-',
            'instructor_name' => $schedule->instructor->name ?? 'Atanmadı',
            'classroom_name' => $schedule->classroom->name ?? 'Belirsiz',
            'time' => $schedule->time_range,
            'start_time' => $schedule->formatted_start_time,
            'end_time' => $schedule->formatted_end_time,
            'duration_minutes' => $schedule->duration_minutes,
            'enrolled_count' => 0, // Placeholder for Module 3
            'max_capacity' => $schedule->course->capacity ?? 0,
            'status' => 'Planlandı', // Or derived from effective date
            // Fields for edit
            'day_of_week' => $schedule->day_of_week,
            'instructor_id' => $schedule->instructor_id,
            'classroom_id' => $schedule->classroom_id,
        ];
    }
}
