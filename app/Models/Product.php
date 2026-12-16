<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'gender',
        'name',
        'price',
        'stock',
        'size_stocks',
        'image',
        'images',
        'description',
    ];

    protected $casts = [
        'size_stocks' => 'array',
        'images'      => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}