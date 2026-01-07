<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MealItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'allergens',
        'is_vegetarian',
        'is_active',
        'image_url',
    ];

    protected $casts = [
        'allergens' => 'array',
        'is_vegetarian' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(MealCategory::class, 'category_id');
    }

    public function planDetails()
    {
        return $this->hasMany(MealPlanDetail::class);
    }

    public function getAllergenListAttribute()
    {
        if (empty($this->allergens)) {
            return '';
        }
        return implode(', ', $this->allergens);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeVegetarian($query)
    {
        return $query->where('is_vegetarian', true);
    }
}
