@extends('admin.layouts.app')

@section('title', 'Kelola Promo')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Kelola Promo</h1>
                <p class="text-gray-600 mt-1">Atur promo yang ditampilkan di homepage</p>
            </div>
            <a href="{{ route('admin.promos.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 gradient-accent text-white font-semibold rounded-lg hover:shadow-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Promo</span>
            </a>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
            <!-- Table for Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Gambar</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Link</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Urutan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($promos as $promo)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100">
                                        <img src="{{ asset('storage/' . $promo->image) }}"
                                            class="w-full h-full object-cover" alt="Promo">
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ $promo->link }}" target="_blank"
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium truncate max-w-xs">
                                        {{ $promo->link ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ $promo->sort_order }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($promo->is_active)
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
                                        <a href="{{ route('admin.promos.edit', $promo) }}"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Yakin hapus promo ini?')">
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
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-gray-500 font-medium">Belum ada promo</p>
                                    <a href="{{ route('admin.promos.create') }}"
                                        class="text-blue-600 hover:text-blue-800 font-semibold mt-2 inline-block">Buat promo
                                        pertama →</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Cards for Mobile -->
            <div class="md:hidden p-4 space-y-4">
                @forelse ($promos as $promo)
                    <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                        <img src="{{ asset('storage/' . $promo->image) }}" class="w-full h-40 rounded-lg object-cover">

                        <div class="space-y-2">
                            <p class="text-xs text-gray-500 font-semibold">LINK</p>
                            <a href="{{ $promo->link }}" target="_blank"
                                class="text-blue-600 text-sm font-medium truncate">{{ $promo->link ?? '-' }}</a>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500 font-semibold">STATUS</p>
                                @if ($promo->is_active)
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
                            <div>
                                <p class="text-xs text-gray-500 font-semibold">URUTAN</p>
                                <p class="text-sm font-bold text-gray-800">{{ $promo->sort_order }}</p>
                            </div>
                        </div>

                        <div class="flex gap-2 pt-2 border-t">
                            <a href="{{ route('admin.promos.edit', $promo) }}"
                                class="flex-1 py-2 bg-blue-50 text-blue-600 font-semibold rounded-lg text-center hover:bg-blue-100 transition">Edit</a>
                            <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" class="flex-1"
                                onsubmit="return confirm('Yakin?')">
                                @csrf @method('DELETE')
                                <button
                                    class="w-full py-2 bg-red-50 text-red-600 font-semibold rounded-lg hover:bg-red-100 transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <p class="text-gray-500 font-medium">Belum ada promo</p>
                        <a href="{{ route('admin.promos.create') }}"
                            class="text-blue-600 font-semibold mt-2 inline-block">Buat promo pertama →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
