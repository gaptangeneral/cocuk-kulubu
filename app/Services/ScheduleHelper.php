<?php

namespace App\Services;

use Carbon\Carbon;

class ScheduleHelper
{
    /**
     * Get Turkish names of days of the week.
     */
    public static function getWeekDays(): array
    {
        return ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar'];
    }
    
    /**
     * Convert time string (H:i) to minutes from midnight.
     * e.g. '09:30' -> 570
     */
    public static function timeToMinutes(string $time): int
    {
        $parts = explode(':', $time);
        return ((int)$parts[0] * 60) + (int)$parts[1];
    }
    
    /**
     * Convert minutes from midnight to time string (H:i).
     * e.g. 570 -> '09:30'
     */
    public static function minutesToTime(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%02d:%02d', $hours, $mins);
    }
    
    /**
     * Calculate duration in minutes between two time strings.
     */
    public static function calculateDuration(string $startTime, string $endTime): int
    {
        $start = self::timeToMinutes($startTime);
        $end = self::timeToMinutes($endTime);
        return $end - $start;
    }
    
    /**
     * Check if a time is between a range.
     */
    public static function isTimeInRange(string $time, string $rangeStart, string $rangeEnd): bool
    {
        $t = self::timeToMinutes($time);
        $start = self::timeToMinutes($rangeStart);
        $end = self::timeToMinutes($rangeEnd);
        
        return $t >= $start && $t <= $end;
    }
    
    /**
     * Generate time slots for dropdowns.
     */
    public static function getTimeSlots(int $intervalMinutes = 30): array
    {
        $slots = [];
        $current = 8 * 60; // Start at 08:00
        $end = 21 * 60;    // End at 21:00
        
        while ($current <= $end) {
            $slots[] = self::minutesToTime($current);
            $current += $intervalMinutes;
        }
        
        return $slots;
    }
}
