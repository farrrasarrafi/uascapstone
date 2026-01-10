<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestimonialItem;
use App\Models\TestimonialSource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialItemController extends Controller
{
    // list items milik satu source
    public function index(TestimonialSource $testimonialSource)
    {
        return view('admin.testimonials.items.index', [
            'source' => $testimonialSource,
            'items'  => $testimonialSource->items()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(TestimonialSource $testimonialSource)
    {
        return view('admin.testimonials.items.create', [
            'source' => $testimonialSource,
        ]);
    }

    public function store(Request $request, TestimonialSource $testimonialSource)
    {
        $data = $request->validate([
            'image'      => 'required|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        $data['testimonial_source_id'] = $testimonialSource->id;
        $data['image'] = $request->file('image')->store('testimonials', 'public');
        $data['is_active'] = $request->boolean('is_active');

        TestimonialItem::create($data);

        return redirect()
            ->route('admin.testimonial-sources.items.index', $testimonialSource)
            ->with('success', 'Item testimonial berhasil ditambahkan.');
    }

    public function edit(TestimonialSource $testimonialSource, TestimonialItem $testimonialItem)
    {
        // safety: pastikan item milik source ini
        abort_if($testimonialItem->testimonial_source_id !== $testimonialSource->id, 404);

        return view('admin.testimonials.items.edit', [
            'source' => $testimonialSource,
            'item'   => $testimonialItem,
        ]);
    }

    public function update(Request $request, TestimonialSource $testimonialSource, TestimonialItem $testimonialItem)
    {
        abort_if($testimonialItem->testimonial_source_id !== $testimonialSource->id, 404);

        $data = $request->validate([
            'image'      => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($testimonialItem->image);
            $data['image'] = $request->file('image')->store('testimonials', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $testimonialItem->update($data);

        return redirect()
            ->route('admin.testimonial-sources.items.index', $testimonialSource)
            ->with('success', 'Item testimonial berhasil diupdate.');
    }

    public function destroy(TestimonialSource $testimonialSource, TestimonialItem $testimonialItem)
    {
        abort_if($testimonialItem->testimonial_source_id !== $testimonialSource->id, 404);

        Storage::disk('public')->delete($testimonialItem->image);
        $testimonialItem->delete();

        return redirect()
            ->route('admin.testimonial-sources.items.index', $testimonialSource)
            ->with('success', 'Item testimonial berhasil dihapus.');
    }
}
