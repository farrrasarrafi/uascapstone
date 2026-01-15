<?php

namespace App\Http\Controllers;

use App\Models\ProductBanner;

class CatalogController extends Controller
{
    public function index()
    {
        $products = ProductBanner::orderBy('sort_order')->get();

        return view('public.catalog', compact('products'));
    }
}
