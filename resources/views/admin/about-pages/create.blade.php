@extends('admin.layouts.app')
@section('title','Tambah About Page')

@section('content')
<div class="bg-white rounded-xl shadow border border-gray-100 p-6 max-w-3xl">
    <h1 class="text-xl font-bold mb-4">Tambah About Page</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc ml-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.about-pages.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="font-medium">Hero Title</label>
            <input name="hero_title" class="w-full border rounded-lg p-3"
                   value="{{ old('hero_title') }}" required>
        </div>

        <div>
            <label class="font-medium">Hero Subtitle</label>
            <input name="hero_subtitle" class="w-full border rounded-lg p-3"
                   value="{{ old('hero_subtitle') }}">
        </div>

        <div>
            <label class="font-medium">Hero Background</label>
            <input type="file" name="hero_background" class="w-full">
            <p class="text-xs text-gray-500 mt-1">jpg/jpeg/png/webp, max 2MB</p>
        </div>

        <div>
            <label class="font-medium">Hero Collage (multiple)</label>
            <input type="file" name="hero_images[]" class="w-full" multiple>
            <p class="text-xs text-gray-500 mt-1">Boleh pilih beberapa foto sekaligus.</p>
        </div>

        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
            <span>Aktif</span>
        </label>

        <div class="flex gap-2">
            <a href="{{ route('admin.about-pages.index') }}" class="px-4 py-2 rounded-lg border">Batal</a>
            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Simpan</button>
        </div>
    </form>
</div>
@endsection
