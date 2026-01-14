@extends('admin.layouts.app')
@section('title','Edit About Page')

@section('content')
<div class="bg-white rounded-xl shadow border border-gray-100 p-6 max-w-3xl">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold">Edit About Page</h1>
        <a href="{{ route('admin.about-pages.index') }}" class="px-4 py-2 rounded-lg border hover:bg-gray-50 transition">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.about-pages.update', $aboutPage) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="font-medium">Hero Title</label>
            <input name="hero_title" class="w-full border rounded-lg p-3"
                   value="{{ old('hero_title', $aboutPage->hero_title) }}" required>
        </div>

        <div>
            <label class="font-medium">Hero Subtitle</label>
            <input name="hero_subtitle" class="w-full border rounded-lg p-3"
                   value="{{ old('hero_subtitle', $aboutPage->hero_subtitle) }}">
        </div>

        {{-- Background preview + remove --}}
        <div>
            <label class="font-medium">Hero Background</label>

            @if ($aboutPage->hero_background)
                <div class="mt-2 flex items-center gap-4">
                    <div class="w-24 h-16 rounded-lg overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/' . $aboutPage->hero_background) }}"
                             class="w-full h-full object-cover" alt="Background">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="remove_hero_background" value="1">
                        <span>Hapus background</span>
                    </label>
                </div>
            @endif

            <input type="file" name="hero_background" class="w-full mt-2">
            <p class="text-xs text-gray-500 mt-1">Upload baru untuk mengganti background.</p>
        </div>

        {{-- Collage preview + remove --}}
        <div>
            <label class="font-medium">Hero Collage (multiple)</label>

            @if (is_array($aboutPage->hero_images) && count($aboutPage->hero_images))
                <div class="mt-2 grid grid-cols-3 sm:grid-cols-4 gap-2">
                    @foreach ($aboutPage->hero_images as $img)
                        <div class="w-full aspect-[4/3] rounded-lg overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover" alt="Collage">
                        </div>
                    @endforeach
                </div>

                <label class="inline-flex items-center gap-2 text-sm mt-3">
                    <input type="checkbox" name="remove_hero_images" value="1">
                    <span>Hapus semua collage</span>
                </label>
            @endif

            <input type="file" name="hero_images[]" class="w-full mt-2" multiple>
            <p class="text-xs text-gray-500 mt-1">Upload baru akan mengganti semua collage lama.</p>
        </div>

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $aboutPage->is_active) ? 'checked' : '' }}>
            <span>Aktif</span>
        </label>

        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
