<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Services\ScheduleHelper;

class CourseScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => ['required', Rule::in(ScheduleHelper::getWeekDays())],
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'instructor_id' => 'nullable|exists:users,id',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'effective_from' => 'nullable|date',
            'effective_until' => 'nullable|date|after:effective_from',
            'is_active' => 'boolean',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // 1. Unique Check (Complex logic, maybe simplified here or handled by DB unique constraint)
            // The DB unique is (course_id, day, start_time). Validation should probably check overlapping?
            // For now, let's trust DB constraint for exact duplicates.
            
            // 2. Duration Check
            $duration = ScheduleHelper::calculateDuration($this->start_time, $this->end_time);
            if ($duration < 30) {
                $validator->errors()->add('end_time', 'Ders süresi en az 30 dakika olmalıdır.');
            }
            if ($duration > 180) {
                $validator->errors()->add('end_time', 'Ders süresi en fazla 180 dakika olabilir.');
            }

            // 3. Time Range Check (08:00 - 21:00)
            if (!ScheduleHelper::isTimeInRange($this->start_time, '08:00', '21:00')) {
                $validator->errors()->add('start_time', 'Dersler 08:00 ile 21:00 arasında olmalıdır.');
            }
            if (!ScheduleHelper::isTimeInRange($this->end_time, '08:00', '21:00')) {
                 $validator->errors()->add('end_time', 'Dersler 08:00 ile 21:00 arasında olmalıdır.');
            }
        });
    }
}
