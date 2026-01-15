<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::paginate(10);
        return view('admin.owners.index', compact('owners'));
    }

    public function create()
    {
        // For singleton, redirect to edit if exists
        $owner = Owner::query()->first();
        if ($owner) {
            return redirect()->route('admin.owners.edit', $owner);
        }
        return view('admin.owners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['is_active'] = (bool) ($request->input('is_active', false));

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('about/owner', 'public');
        }

        Owner::create($data);

        return redirect()
            ->route('admin.owners.index')
            ->with('success', 'Owner berhasil dibuat.');
    }

    public function edit($id)
    {
        $owner = Owner::findOrFail($id);
        return view('admin.owners.edit', compact('owner'));
    }

    public function update(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['is_active'] = (bool) ($request->input('is_active', false));

        if ($request->hasFile('photo')) {
            if ($owner->photo) {
                Storage::disk('public')->delete($owner->photo);
            }
            $data['photo'] = $request->file('photo')->store('about/owner', 'public');
        }

        $owner->update($data);

        return redirect()
            ->route('admin.owners.edit', $owner)
            ->with('success', 'Owner berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $owner = Owner::findOrFail($id);

        if ($owner->photo) {
            Storage::disk('public')->delete($owner->photo);
        }

        $owner->delete();

        return redirect()
            ->route('admin.owners.index')
            ->with('success', 'Owner berhasil dihapus.');
    }
}
