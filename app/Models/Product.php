<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    //protection des colonnes
    protected $fillable = [
        'name',
        'description',
        'photo',
        'miniature',
        'price',
        'discount',
        'stock_quantity',
        'category_id'      
    ];

     public function categories():BelongsTo{
        return $this->belongsTo(Category::class);
    } 
}