@extends('admin.layouts.app')

@section('title', 'Our Team')

@section('content')
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Our Team</h1>
                <p class="text-sm text-gray-500">Kelola anggota tim untuk halaman About.</p>
            </div>
            <a href="{{ route('admin.team-members.create') }}"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                + Tambah Anggota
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
                        <th class="py-3 pr-4">Role</th>
                        <th class="py-3 pr-4">Urutan</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 pr-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($members as $member)
                        <tr>
                            <td class="py-3 pr-4">
                                <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden">
                                    @if ($member->photo)
                                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                            No Photo
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <td class="py-3 pr-4">
                                <div class="font-semibold text-gray-900">{{ $member->name }}</div>
                                @if ($member->instagram_url)
                                    <a href="{{ $member->instagram_url }}" target="_blank"
                                        class="text-xs text-blue-600 hover:text-blue-700">
                                        Instagram →
                                    </a>
                                @endif
                            </td>

                            <td class="py-3 pr-4 text-gray-700">
                                {{ $member->role ?? '-' }}
                            </td>

                            <td class="py-3 pr-4 text-gray-700">
                                {{ $member->sort_order ?? 0 }}
                            </td>

                            <td class="py-3 pr-4">
                                @if ($member->is_active)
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
                                    <a href="{{ route('admin.team-members.edit', $member) }}"
                                        class="px-3 py-2 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.team-members.destroy', $member) }}"
                                        onsubmit="return confirm('Hapus anggota tim ini?')">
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
                            <td colspan="6" class="py-8 text-center text-gray-500">
                                Belum ada anggota tim.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $members->links() }}
        </div>
    </div>
@endsection
