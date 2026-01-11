@extends('admin.layouts.app')

@section('title', 'Kelola Offering')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Kelola Offering</h1>
                <p class="text-gray-600 mt-1">Atur offering yang ditampilkan di homepage</p>
            </div>
            <a href="{{ route('admin.offerings.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 gradient-accent text-white font-semibold rounded-lg hover:shadow-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Offering</span>
            </a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Content -->
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <!-- Table for Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Gambar</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Judul</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Urutan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($offerings as $offering)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100">
                                        <img src="{{ asset('storage/' . $offering->image) }}"
                                            class="w-full h-full object-cover" alt="Offering">
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-gray-900">{{ $offering->title }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600 line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit($offering->description, 60) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ $offering->sort_order }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($offering->is_active)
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
                                        <a href="{{ route('admin.offerings.edit', $offering) }}"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.offerings.destroy', $offering) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Yakin hapus offering ini?')">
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
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-gray-500 font-medium">Belum ada offering</p>
                                    <a href="{{ route('admin.offerings.create') }}"
                                        class="text-blue-600 hover:text-blue-800 font-semibold mt-2 inline-block">Buat
                                        offering pertama →</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Cards for Mobile -->
            <div class="md:hidden p-4 space-y-4">
                @forelse ($offerings as $offering)
                    <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                        <img src="{{ asset('storage/' . $offering->image) }}" class="w-full h-40 rounded-lg object-cover">

                        <div class="space-y-2">
                            <p class="text-xs text-gray-500 font-semibold">JUDUL</p>
                            <h3 class="font-semibold text-gray-900">{{ $offering->title }}</h3>
                        </div>

                        <div class="space-y-2">
                            <p class="text-xs text-gray-500 font-semibold">DESKRIPSI</p>
                            <p class="text-sm text-gray-600">
                                {{ \Illuminate\Support\Str::limit($offering->description, 60) }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 font-semibold mb-1">URUTAN</p>
                                <span
                                    class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ $offering->sort_order }}</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-semibold mb-1">STATUS</p>
                                @if ($offering->is_active)
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-medium">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-sm font-medium">
                                        <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex gap-2 pt-4 border-t">
                            <a href="{{ route('admin.offerings.edit', $offering) }}"
                                class="flex-1 px-3 py-2 bg-blue-50 text-blue-600 font-semibold rounded-lg hover:bg-blue-100 transition text-center flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.offerings.destroy', $offering) }}" method="POST"
                                class="flex-1" onsubmit="return confirm('Yakin hapus offering ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-full px-3 py-2 bg-red-50 text-red-600 font-semibold rounded-lg hover:bg-red-100 transition flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="text-gray-500 font-medium">Belum ada offering</p>
                        <a href="{{ route('admin.offerings.create') }}"
                            class="text-blue-600 hover:text-blue-800 font-semibold mt-2 inline-block">Buat offering pertama
                            →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
