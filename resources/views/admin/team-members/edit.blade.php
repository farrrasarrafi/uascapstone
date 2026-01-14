@extends('admin.layouts.app')

@section('title', 'Edit Anggota Tim')

@section('content')
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6 max-w-3xl">
        <h1 class="text-xl font-bold text-gray-900 mb-6">Edit Anggota Tim</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc ml-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.team-members.update', $member) }}" enctype="multipart/form-data"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="font-medium text-gray-700">Nama</label>
                <input name="name" value="{{ old('name', $member->name) }}"
                    class="mt-2 w-full border border-gray-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    required>
            </div>

            <div>
                <label class="font-medium text-gray-700">Role</label>
                <input name="role" value="{{ old('role', $member->role) }}"
                    class="mt-2 w-full border border-gray-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label class="font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="mt-2 w-full border border-gray-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $member->description) }}</textarea>
            </div>

            <div>
                <label class="font-medium text-gray-700">Instagram URL</label>
                <input name="instagram_url" value="{{ old('instagram_url', $member->instagram_url) }}"
                    class="mt-2 w-full border border-gray-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="font-medium text-gray-700">Urutan (sort_order)</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}"
                        class="mt-2 w-full border border-gray-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        min="0">
                </div>

                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->is_active) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="font-medium text-gray-700">Foto</label>
                <div class="mt-2 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-lg bg-gray-100 overflow-hidden">
                        @if ($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                No Photo
                            </div>
                        @endif
                    </div>

                    <input type="file" name="photo" class="w-full text-sm">
                </div>
                <p class="text-xs text-gray-500 mt-1">Upload baru untuk mengganti foto.</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <a href="{{ route('admin.team-members.index') }}"
                    class="px-4 py-2 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                    Kembali
                </a>
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
