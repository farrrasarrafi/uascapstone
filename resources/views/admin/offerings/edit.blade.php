@extends('admin.layouts.app')

@section('title', 'Edit Offering')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Offering</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi offering</p>
            </div>
            <a href="{{ route('admin.offerings.index') }}"
                class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                ← Kembali
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow border border-gray-100 p-6 sm:p-8">
            {{-- Error Display --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
                    <h3 class="font-semibold text-red-800 mb-2">Terjadi kesalahan:</h3>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $err)
                            <li class="text-red-700 text-sm flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>{{ $err }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.offerings.update', $offering) }}" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Gambar Saat Ini -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Gambar Saat Ini</label>
                    <img src="{{ asset('storage/' . $offering->image) }}"
                        class="h-40 rounded-lg border border-gray-300 object-cover">
                </div>

                <!-- Upload Gambar Baru -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Gambar <span
                            class="text-gray-400">(Opsional)</span></label>
                    <div class="relative">
                        <input type="file" name="image" accept="image/*" class="hidden" id="editImageInput">
                        <label for="editImageInput"
                            class="block p-6 border-2 border-dashed border-gray-300 rounded-lg text-center cursor-pointer hover:border-red-400 hover:bg-red-50 transition">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-600 font-medium">Klik atau drag gambar baru ke sini</p>
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti</p>
                        </label>
                    </div>
                    <div id="editImagePreview"></div>
                </div>

                <!-- Judul -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="title" placeholder="Contoh: Kue Ulang Tahun Custom"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none transition"
                        value="{{ old('title', $offering->title) }}" required>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi <span
                            class="text-red-500">*</span></label>
                    <textarea name="description" rows="5" placeholder="Jelaskan offering ini..."
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none transition resize-none"
                        required>{{ old('description', $offering->description) }}</textarea>
                </div>

                <!-- Sort Order -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampilan</label>
                    <input type="number" name="sort_order"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none transition"
                        value="{{ old('sort_order', $offering->sort_order) }}">
                    <p class="text-xs text-gray-500 mt-1">Semakin kecil, semakin atas posisinya</p>
                </div>

                <!-- Status -->
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <input type="checkbox" name="is_active" id="editIsActive" class="w-4 h-4 rounded text-red-400"
                        {{ $offering->is_active ? 'checked' : '' }}>
                    <label for="editIsActive" class="font-medium text-gray-700">Aktifkan offering ini</label>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 pt-4 border-t">
                    <button type="submit"
                        class="flex-1 px-6 py-3 gradient-accent text-white font-semibold rounded-lg hover:shadow-lg transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update Offering
                    </button>
                    <a href="{{ route('admin.offerings.index') }}"
                        class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition text-center flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Image preview for edit
        document.getElementById('editImageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('editImagePreview');
                    preview.innerHTML = `
                    <div class="mt-4 relative">
                        <img src="${event.target.result}" class="w-full h-48 object-cover rounded-lg border border-gray-300">
                        <p class="text-sm text-gray-600 mt-2">✓ Gambar siap diunggah</p>
                    </div>
                `;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
