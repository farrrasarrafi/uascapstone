<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\ProductBanner;
use App\Models\TestimonialSource;
use App\Models\Offering;


class HomeController extends Controller
{
    public function index()
    {
        $promos = Promo::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $productBanners = ProductBanner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(2)
            ->get();

        $testimonialSources = TestimonialSource::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['items' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();
        $offerings = Offering::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(2)
            ->get();


        return view('public.home', compact('promos', 'productBanners', 'testimonialSources', 'offerings'));
    }
}
