<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    protected $primaryKey = 'shoe_id';
    public $timestamps = false;

    protected $fillable = [
        'model_name','color','size','price','stock','release_date',
        'brand_id','category_id','created_at'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
