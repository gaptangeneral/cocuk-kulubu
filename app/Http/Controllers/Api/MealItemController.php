<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MealItem;
use App\Models\MealCategory;
use Illuminate\Http\Request;

class MealItemController extends Controller
{
    // GET /api/meal-items
    public function index(Request $request)
    {
        $query = MealItem::with('category')->orderBy('name');

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->boolean('vegetarian')) {
            $query->vegetarian();
        }
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->get());
    }

    // POST /api/meal-items
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|exists:meal_categories,id',
        ]);

        $item = MealItem::create($request->all());

        return response()->json(['success' => true, 'item' => $item]);
    }

    // PUT /api/meal-items/{id}
    public function update(Request $request, $id)
    {
        $item = MealItem::findOrFail($id);
        $item->update($request->all());
        return response()->json(['success' => true, 'item' => $item]);
    }

    // DELETE /api/meal-items/{id}
    public function destroy($id)
    {
        MealItem::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Yemek silindi.']);
    }

    // GET /api/meal-categories
    public function categories()
    {
        return response()->json(MealCategory::ordered()->active()->get());
    }

    // POST /api/meal-categories
    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $order = (int) MealCategory::max('order') + 1;
        $category = MealCategory::create([
            'name' => $request->name,
            'is_active' => true,
            'order' => $order
        ]);

        return response()->json(['success' => true, 'category' => $category]);
    }
}
