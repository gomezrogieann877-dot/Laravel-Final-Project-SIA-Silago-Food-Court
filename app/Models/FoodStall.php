<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodStall extends Model
{
    protected $fillable = ['name', 'owner', 'tagline', 'image_path', 'status'];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
