@extends('admin.layouts.app')
@section('title','About Pages')

@section('content')
<div class="bg-white rounded-xl shadow border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold">About Pages</h1>
            <p class="text-sm text-gray-500">Kelola hero section halaman About.</p>
        </div>
        <a href="{{ route('admin.about-pages.create') }}"
           class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
            Tambah
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="divide-y">
        @forelse($aboutPages as $item)
            <div class="py-4 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="font-semibold text-gray-900 truncate">{{ $item->hero_title }}</div>
                    <div class="text-sm text-gray-500">
                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                        • dibuat {{ $item->created_at?->format('d M Y') }}
                    </div>
                </div>

                <div class="flex gap-2 flex-shrink-0">
                    <a class="px-3 py-2 rounded-lg border hover:bg-gray-50 transition"
                       href="{{ route('admin.about-pages.edit',$item) }}">Edit</a>

                    <form method="POST" action="{{ route('admin.about-pages.destroy',$item) }}"
                          onsubmit="return confirm('Hapus data?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-10 text-center text-gray-500">
                Belum ada data About Page.
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $aboutPages->links() }}</div>
</div>
@endsection
