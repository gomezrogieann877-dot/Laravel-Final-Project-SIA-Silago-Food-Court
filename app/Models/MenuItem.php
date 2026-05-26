<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'food_stall_id',
        'category_id',
        'name',
        'description',
        'price',
        'image_path',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function stall()
    {
        return $this->belongsTo(FoodStall::class, 'food_stall_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
