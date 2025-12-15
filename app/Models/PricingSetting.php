<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingSetting extends Model
{
    protected $table = 'pricing_settings';

    protected $fillable = [
        'brochure_image',
    ];
}
