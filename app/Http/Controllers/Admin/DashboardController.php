<?php

namespace App\Http\Controllers\Admin;

use App\Models\Promo;
use App\Models\ProductBanner;
use App\Models\TestimonialSource;
use App\Models\TestimonialItem;

class DashboardController
{
    public function index()
    {
        $promoCount = Promo::where('is_active', true)->count();
        $productCount = ProductBanner::where('is_active', true)->count();
        $testimonialCount = TestimonialSource::where('is_active', true)->count();

        // Get recent items for display
        $recentPromos = Promo::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentProducts = ProductBanner::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentTestimonials = TestimonialSource::where('is_active', true)
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'promoCount' => $promoCount,
            'productCount' => $productCount,
            'testimonialCount' => $testimonialCount,
            'recentPromos' => $recentPromos,
            'recentProducts' => $recentProducts,
            'recentTestimonials' => $recentTestimonials,
        ]);
    }
}
