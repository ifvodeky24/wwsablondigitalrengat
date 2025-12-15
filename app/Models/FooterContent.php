<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterContent extends Model
{
    protected $fillable = [
        'brand_name',
        'description',
        'latitude',
        'longitude',
        'hours',
        'whatsapp',
        'instagram',
    ];
}
