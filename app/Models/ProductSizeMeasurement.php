<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductSizeMeasurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_size_id','measurement_type_id','value'
    ];

    /* =====================
        RELATIONS
    ===================== */

    public function measurementType()
    {
        return $this->belongsTo(SizeMeasurementType::class, 'measurement_type_id');
    }
}
