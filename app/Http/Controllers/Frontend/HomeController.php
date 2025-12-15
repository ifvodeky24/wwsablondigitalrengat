<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\FooterContent;
use App\Models\PricingSetting;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // SETTINGS
        $settings = DB::table('settings')
            ->pluck('value', 'key')
            ->toArray();

        // STATIC CONTENT
        $features     = DB::table('features')->orderBy('id')->get();
        $gallery      = DB::table('gallery')->orderBy('id')->get();
        $testimonials = DB::table('testimonials')->orderBy('id')->get();

        // PRICING
        $prices = DB::table('prices')
            ->orderBy('price', 'asc')
            ->get();

        // BROSUR HARGA (SATU SAJA)
        $pricingSetting = PricingSetting::first();

        // PRODUCTS
        $products = Product::with([
            'colors.images',
            'colors.sizes.measurements.measurementType'
        ])->get();

        // FOOTER
        $footer = FooterContent::first();

        $whatsappNumber = $settings['whatsapp'] ?? null;

        return view('frontend.home', compact(
            'settings',
            'features',
            'gallery',
            'products',
            'prices',
            'pricingSetting',
            'testimonials',
            'footer',
            'whatsappNumber'
        ));
    }
}
