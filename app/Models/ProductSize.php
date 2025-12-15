<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_color_id','size','stock','price'
    ];

    /* =====================
        RELATIONS
    ===================== */

    public function color()
    {
        return $this->belongsTo(ProductColor::class, 'product_color_id');
    }

    public function measurements()
    {
        return $this->hasMany(ProductSizeMeasurement::class);
    }
}
