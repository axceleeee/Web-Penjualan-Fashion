<?php

namespace App\Models;

use App\Models\CustomerReview;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    // use HasFactory;

    use SoftDeletes, HasUuids;

    protected $fillable = [
        'name', 
        'categories_id', 
        'slug', 
        'photos',
        'quantity', 
        // 'quality',
        'thumb_description', 
        'short_description', 
        'long_description', 
        'price' , 
        'weight',
        // 'check',
        // 'country_of_origin'
    ];

    protected $hidden = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id', 'id');
    }
    // App\Models\Product.php
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'products_id');
    }

    public function getSoldCountAttribute()
    {
        return \App\Models\TransactionDetail::where('products_id', $this->id)
            ->whereHas('transaction', function($query) {
                $query->where('transaction_status', 'COMPLETED');
            })
            ->sum('qty');
    }

    // app/Models/Product.php

    public function getStockAttribute()
    {
        return $this->quantity - $this->sold_count;
    }


    // app/Models/Product.php


    public function reviews()
    {
        return $this->hasMany(CustomerReview::class, 'products_id');
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }



    
}
