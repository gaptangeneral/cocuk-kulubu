<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::active()->get();
        return response()->json(['success' => true, 'data' => $branches]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:branches,name',
            'code' => 'required|string|max:10|unique:branches,code|uppercase',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $branch = Branch::create($validated);

        return response()->json(['success' => true, 'message' => 'Branş başarıyla oluşturuldu.', 'data' => $branch]);
    }

    public function update(Request $request, $id)
    {
        $branch = Branch::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('branches')->ignore($branch->id)],
            'code' => ['required', 'string', 'max:10', 'uppercase', Rule::unique('branches')->ignore($branch->id)],
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $branch->update($validated);

        return response()->json(['success' => true, 'message' => 'Branş güncellendi.', 'data' => $branch]);
    }

    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);
        
        // Prevent deletion if associated with active courses (optional check)
        if ($branch->courses()->count() > 0) {
            return response()->json(['success' => false, 'message' => 'Bu branşa bağlı kurslar var, önce onları düzenleyin.'], 400);
        }

        $branch->delete();

        return response()->json(['success' => true, 'message' => 'Branş silindi.']);
    }
}
