<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        return view('admin.promos.index', [
            'promos' => Promo::orderBy('sort_order')->get()
        ]);
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'nullable|string|max:255',
            'image'      => 'required|image|max:10240',
            'link'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable',
        ]);

        // Pastikan file benar-benar ada
        if (!$request->hasFile('image')) {
            return back()->withErrors(['image' => 'File gambar tidak terbaca.'])->withInput();
        }

        $data['image'] = $request->file('image')->store('promos', 'public');

        // Checkbox: lebih aman pakai has()
        $data['is_active'] = $request->has('is_active');

        Promo::create($data);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }


    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $data = $request->validate([
            'title'      => 'nullable|string|max:255',
            'image'      => 'nullable|image|max:10240',
            'link'       => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable', // ✅ FIX
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($promo->image);
            $data['image'] = $request->file('image')->store('promos', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $promo->update($data);

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil diupdate.');
    }

    public function destroy(Promo $promo)
    {
        Storage::disk('public')->delete($promo->image);
        $promo->delete();

        return redirect()
            ->route('admin.promos.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}
