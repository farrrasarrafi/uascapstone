<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfferingController extends Controller
{
    public function index()
    {
        return view('admin.offerings.index', [
            'offerings' => Offering::orderBy('sort_order')->get()
        ]);
    }

    public function create()
    {
        return view('admin.offerings.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'required|image|max:10240', // 10 MB
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable',
        ]);

        $data['image'] = $request->file('image')->store('offerings', 'public');
        $data['is_active'] = $request->has('is_active');

        Offering::create($data);

        return redirect()
            ->route('admin.offerings.index')
            ->with('success', 'Offering berhasil ditambahkan.');
    }

    public function edit(Offering $offering)
    {
        return view('admin.offerings.edit', compact('offering'));
    }

    public function update(Request $request, Offering $offering)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:10240', // 10 MB
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($offering->image);
            $data['image'] = $request->file('image')->store('offerings', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $offering->update($data);

        return redirect()
            ->route('admin.offerings.index')
            ->with('success', 'Offering berhasil diupdate.');
    }

    public function destroy(Offering $offering)
    {
        Storage::disk('public')->delete($offering->image);
        $offering->delete();

        return redirect()
            ->route('admin.offerings.index')
            ->with('success', 'Offering berhasil dihapus.');
    }
}
