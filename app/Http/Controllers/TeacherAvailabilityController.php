<?php

namespace App\Http\Controllers;

use App\Models\TeacherAvailability;
use App\Http\Requests\TeacherAvailabilityRequest;
use Illuminate\Http\Request;

class TeacherAvailabilityController extends Controller
{
    /**
     * Get availability for a teacher
     */
    public function index($teacherId)
    {
        $availabilities = TeacherAvailability::where('teacher_id', $teacherId)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
            
        return response()->json($availabilities);
    }

    /**
     * Add availability
     */
    public function store(TeacherAvailabilityRequest $request, $teacherId)
    {
        // Enforce teacher_id from route to match request if needed, or just use route param.
        // Assuming user is admin or the teacher themselves.
        
        $availability = TeacherAvailability::create([
            'teacher_id' => $teacherId,
            'day_of_week' => $request->day_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => $request->is_available ?? true,
            'note' => $request->note
        ]);

        return response()->json(['success' => true, 'data' => $availability]);
    }

    /**
     * Update availability
     */
    public function update(TeacherAvailabilityRequest $request, $teacherId, $availabilityId)
    {
        $availability = TeacherAvailability::where('teacher_id', $teacherId)
            ->where('id', $availabilityId)
            ->firstOrFail();

        $availability->update($request->validated());

        return response()->json(['success' => true, 'message' => 'Güncellendi']);
    }

    /**
     * Delete availability
     */
    public function destroy($teacherId, $availabilityId)
    {
         $availability = TeacherAvailability::where('teacher_id', $teacherId)
            ->where('id', $availabilityId)
            ->firstOrFail();
            
         $availability->delete();
         
         return response()->json(['success' => true, 'message' => 'Silindi']);
    }
}
