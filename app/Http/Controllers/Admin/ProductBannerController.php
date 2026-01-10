<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductBannerController extends Controller
{
    public function index()
    {
        return view('admin.product-banners.index', [
            'banners' => ProductBanner::orderBy('sort_order')->get()
        ]);
    }

    public function create()
    {
        return view('admin.product-banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'required|image|max:2048',
            'link'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable',
        ]);

        $data['is_active'] = $request->boolean('is_active');


        $data['image'] = $request->file('image')->store('products', 'public');

        ProductBanner::create($data);

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Product banner berhasil ditambahkan.');
    }

    public function edit(ProductBanner $productBanner)
    {
        return view('admin.product-banners.edit', [
            'banner' => $productBanner
        ]);
    }

    public function update(Request $request, ProductBanner $productBanner)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'image'      => 'nullable|image|max:2048',
            'link'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($productBanner->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $productBanner->update($data);

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Product banner berhasil diupdate.');
    }

    public function destroy(ProductBanner $productBanner)
    {
        Storage::disk('public')->delete($productBanner->image);
        $productBanner->delete();

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Product banner berhasil dihapus.');
    }
}
