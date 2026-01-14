<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutPageController extends Controller
{
    public function index()
    {
        $aboutPages = AboutPage::query()->latest()->paginate(10);
        return view('admin.about-pages.index', compact('aboutPages'));
    }

    public function create()
    {
        // Singleton-friendly: kalau sudah ada, langsung edit yang pertama
        $aboutPage = AboutPage::query()->first();
        if ($aboutPage) {
            return redirect()->route('admin.about-pages.edit', $aboutPage);
        }

        return view('admin.about-pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],

            'hero_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'hero_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $data['is_active'] = (bool) $request->boolean('is_active');

        if ($request->hasFile('hero_background')) {
            $data['hero_background'] = $request->file('hero_background')->store('about/hero', 'public');
        }

        if ($request->hasFile('hero_images')) {
            $paths = [];
            foreach ($request->file('hero_images') as $file) {
                if ($file) $paths[] = $file->store('about/collage', 'public');
            }
            $data['hero_images'] = $paths;
        }

        AboutPage::create($data);

        return redirect()
            ->route('admin.about-pages.index')
            ->with('success', 'About Page berhasil dibuat.');
    }

    public function edit(AboutPage $aboutPage)
    {
        return view('admin.about-pages.edit', compact('aboutPage'));
    }

    public function update(Request $request, AboutPage $aboutPage)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],

            'hero_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'hero_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],

            // opsional: tombol untuk hapus file lama tanpa upload baru
            'remove_hero_background' => ['nullable', 'boolean'],
            'remove_hero_images' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = (bool) $request->boolean('is_active');

        // Hapus background bila dicentang
        if ($request->boolean('remove_hero_background')) {
            if ($aboutPage->hero_background) {
                Storage::disk('public')->delete($aboutPage->hero_background);
            }
            $data['hero_background'] = null;
        }

        // Replace background jika upload baru
        if ($request->hasFile('hero_background')) {
            if ($aboutPage->hero_background) {
                Storage::disk('public')->delete($aboutPage->hero_background);
            }
            $data['hero_background'] = $request->file('hero_background')->store('about/hero', 'public');
        }

        // Hapus collage bila dicentang
        if ($request->boolean('remove_hero_images')) {
            if (is_array($aboutPage->hero_images)) {
                foreach ($aboutPage->hero_images as $old) {
                    Storage::disk('public')->delete($old);
                }
            }
            $data['hero_images'] = null;
        }

        // Replace collage jika upload baru
        if ($request->hasFile('hero_images')) {
            if (is_array($aboutPage->hero_images)) {
                foreach ($aboutPage->hero_images as $old) {
                    Storage::disk('public')->delete($old);
                }
            }

            $paths = [];
            foreach ($request->file('hero_images') as $file) {
                if ($file) $paths[] = $file->store('about/collage', 'public');
            }
            $data['hero_images'] = $paths;
        }

        $aboutPage->update($data);

        return redirect()
            ->route('admin.about-pages.edit', $aboutPage)
            ->with('success', 'About Page berhasil diperbarui.');
    }

    public function destroy(AboutPage $aboutPage)
    {
        if ($aboutPage->hero_background) {
            Storage::disk('public')->delete($aboutPage->hero_background);
        }

        if (is_array($aboutPage->hero_images)) {
            foreach ($aboutPage->hero_images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $aboutPage->delete();

        return redirect()
            ->route('admin.about-pages.index')
            ->with('success', 'About Page berhasil dihapus.');
    }
}
