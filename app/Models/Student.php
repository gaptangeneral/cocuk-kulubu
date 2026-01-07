<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tc_no',
        'full_name',
        'birth_date',
        'school_name',
        'grade_level',
        'parent_name',
        'parent_phone',
        'address',
        'total_fee',
        'down_payment',
        'payment_method',
        'installment_count',
        'status',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'date',
        'total_fee' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'installment_count' => 'integer',
        'status' => 'boolean',
    ];
}
