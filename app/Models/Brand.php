<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $primaryKey = 'brand_id';
    public $timestamps = false;

    protected $fillable = ['brand_name', 'country'];

    public function shoes()
    {
        return $this->hasMany(Shoe::class, 'brand_id', 'brand_id');
    }
}
