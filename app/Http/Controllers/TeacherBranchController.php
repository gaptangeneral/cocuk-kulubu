<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherBranchController extends Controller
{
    public function index($teacherId)
    {
        $teacher = User::findOrFail($teacherId);
        $branches = $teacher->branches;
        return response()->json(['success' => true, 'data' => $branches]);
    }

    public function store(Request $request, $teacherId)
    {
        $teacher = User::findOrFail($teacherId);

        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'is_primary' => 'boolean',
        ]);

        // Check if already exists
        if ($teacher->branches()->where('branch_id', $validated['branch_id'])->exists()) {
             return response()->json(['success' => false, 'message' => 'Bu branş zaten ekli.'], 400);
        }

        // If primary, unset other primaries
        if ($request->boolean('is_primary')) {
             $teacher->branches()->updateExistingPivot($teacher->branches->pluck('id'), ['is_primary' => false]);
        }

        $teacher->branches()->attach($validated['branch_id'], [
            'proficiency_level' => $validated['proficiency_level'],
            'is_primary' => $request->boolean('is_primary', false)
        ]);

        return response()->json(['success' => true, 'message' => 'Branş eklendi.']);
    }

    public function update(Request $request, $teacherId, $branchId)
    {
        $teacher = User::findOrFail($teacherId);
        
        $validated = $request->validate([
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'is_primary' => 'boolean',
        ]);

        if ($request->boolean('is_primary')) {
             $teacher->branches()->newPivotStatement()->where('teacher_id', $teacher->id)->update(['is_primary' => false]);
        }

        $teacher->branches()->updateExistingPivot($branchId, [
            'proficiency_level' => $validated['proficiency_level'],
            'is_primary' => $request->boolean('is_primary', false)
        ]);

        return response()->json(['success' => true, 'message' => 'Branş bilgisi güncellendi.']);
    }

    public function destroy($teacherId, $branchId)
    {
        $teacher = User::findOrFail($teacherId);
        $teacher->branches()->detach($branchId);
        return response()->json(['success' => true, 'message' => 'Branş ilişkisi silindi.']);
    }
}
