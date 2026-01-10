<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestimonialSource;
use Illuminate\Http\Request;

class TestimonialSourceController extends Controller
{
    public function index()
    {
        return view('admin.testimonials.sources.index', [
            'sources' => TestimonialSource::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.testimonials.sources.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        TestimonialSource::create($data);

        return redirect()
            ->route('admin.testimonial-sources.index')
            ->with('success', 'Source testimonial berhasil ditambahkan.');
    }

    public function edit(TestimonialSource $testimonialSource)
    {
        return view('admin.testimonials.sources.edit', [
            'source' => $testimonialSource
        ]);
    }

    public function update(Request $request, TestimonialSource $testimonialSource)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $testimonialSource->update($data);

        return redirect()
            ->route('admin.testimonial-sources.index')
            ->with('success', 'Source testimonial berhasil diupdate.');
    }

    public function destroy(TestimonialSource $testimonialSource)
    {
        // items akan ikut terhapus karena migration sudah cascadeOnDelete()
        $testimonialSource->delete();

        return redirect()
            ->route('admin.testimonial-sources.index')
            ->with('success', 'Source testimonial berhasil dihapus.');
    }
}
