<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\ProductBanner;
use App\Models\TestimonialSource;
use App\Models\Offering;

class DashboardController extends Controller
{
    public function index()
    {
        $promoCount = Promo::where('is_active', true)->count();
        $productCount = ProductBanner::where('is_active', true)->count();
        $testimonialCount = TestimonialSource::where('is_active', true)->count();
        $offeringCount = Offering::where('is_active', true)->count();

        // Recent items
        $recentPromos = Promo::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        $recentProducts = ProductBanner::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        $recentTestimonials = TestimonialSource::where('is_active', true)
            ->withCount(['items' => fn ($q) => $q->where('is_active', true)])
            ->latest()
            ->take(5)
            ->get();

        $recentOfferings = Offering::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'promoCount',
            'productCount',
            'testimonialCount',
            'offeringCount',
            'recentPromos',
            'recentProducts',
            'recentTestimonials',
            'recentOfferings'
        ));
    }
}
