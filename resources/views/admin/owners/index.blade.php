@extends('admin.layouts.app')

@section('title', 'Owner')

@section('content')
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Owner</h1>
                <p class="text-sm text-gray-500">Kelola data owner untuk halaman About.</p>
            </div>
            <a href="{{ route('admin.owners.create') }}"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                + Tambah Owner
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="py-3 pr-4">Foto</th>
                        <th class="py-3 pr-4">Nama</th>
                        <th class="py-3 pr-4">Headline</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($owners as $owner)
                        <tr>
                            <td class="py-3 pr-4">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden">
                                    @if ($owner->photo)
                                        <img src="{{ asset('storage/' . $owner->photo) }}" alt="{{ $owner->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                            No Photo
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 pr-4">
                                <div class="font-semibold text-gray-900">{{ $owner->name }}</div>
                                @if ($owner->instagram_url)
                                    <a href="{{ $owner->instagram_url }}" target="_blank"
                                        class="text-xs text-blue-600 hover:text-blue-700">
                                        Instagram →
                                    </a>
                                @endif
                            </td>
                            <td class="py-3 pr-4 text-gray-700">
                                {{ $owner->headline ?? '-' }}
                            </td>
                            <td class="py-3 pr-4">
                                @if ($owner->is_active)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 pr-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.owners.edit', $owner) }}"
                                        class="px-3 py-2 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.owners.destroy', $owner) }}"
                                        onsubmit="return confirm('Hapus owner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">
                                Belum ada data owner.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $owners->links() }}
        </div>
    </div>
@endsection
