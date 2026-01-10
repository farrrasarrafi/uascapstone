@extends('admin.layouts.app')

@section('title', 'Kelola Sumber Testimoni')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Kelola Testimoni</h1>
                <p class="text-gray-600 mt-1">Atur sumber dan item testimoni pelanggan</p>
            </div>
            <a href="{{ route('admin.testimonial-sources.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 gradient-accent text-white font-semibold rounded-lg hover:shadow-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Sumber</span>
            </a>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <!-- Table for Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Sumber</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Urutan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($sources as $source)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-purple-100 rounded-lg">
                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-gray-800">{{ $source->name }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ $source->sort_order }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($source->is_active)
                                        <span
                                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-sm font-medium">
                                            <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.testimonial-sources.items.index', $source) }}"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition"
                                            title="Kelola item">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.testimonial-sources.edit', $source) }}"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.testimonial-sources.destroy', $source) }}"
                                            method="POST" class="inline"
                                            onsubmit="return confirm('Hapus sumber ini? Semua item akan ikut terhapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <p class="text-gray-500 font-medium">Belum ada sumber testimoni</p>
                                    <a href="{{ route('admin.testimonial-sources.create') }}"
                                        class="text-blue-600 hover:text-blue-800 font-semibold mt-2 inline-block">Buat
                                        sumber pertama →</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Cards for Mobile -->
            <div class="md:hidden p-4 space-y-4">
                @forelse($sources as $source)
                    <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $source->name }}</p>
                                <p class="text-xs text-gray-500">Urutan: {{ $source->sort_order }}</p>
                            </div>
                        </div>

                        <div>
                            @if ($source->is_active)
                                <span class="inline-flex items-center gap-1 text-green-600 text-sm font-medium">
                                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-gray-600 text-sm font-medium">
                                    <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <div class="flex gap-2 pt-2 border-t">
                            <a href="{{ route('admin.testimonial-sources.items.index', $source) }}"
                                class="flex-1 py-2 bg-green-50 text-green-600 font-semibold rounded-lg text-center hover:bg-green-100 transition text-sm">Items</a>
                            <a href="{{ route('admin.testimonial-sources.edit', $source) }}"
                                class="flex-1 py-2 bg-blue-50 text-blue-600 font-semibold rounded-lg text-center hover:bg-blue-100 transition text-sm">Edit</a>
                            <form action="{{ route('admin.testimonial-sources.destroy', $source) }}" method="POST"
                                class="flex-1" onsubmit="return confirm('Yakin?')">
                                @csrf @method('DELETE')
                                <button
                                    class="w-full py-2 bg-red-50 text-red-600 font-semibold rounded-lg hover:bg-red-100 transition text-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <p class="text-gray-500 font-medium">Belum ada sumber testimoni</p>
                        <a href="{{ route('admin.testimonial-sources.create') }}"
                            class="text-blue-600 font-semibold mt-2 inline-block">Buat sumber pertama →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
