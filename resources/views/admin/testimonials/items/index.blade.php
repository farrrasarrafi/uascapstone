@extends('admin.layouts.app')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Items: {{ $source->name }}</h3>

        <a href="{{ route('admin.testimonial-sources.index') }}" class="btn btn-secondary mr-2 float-right">
            Kembali ke Sources
        </a>

        <a href="{{ route('admin.testimonial-sources.items.create', $source) }}" class="btn btn-primary float-right mr-2">
            <i class="fas fa-plus"></i> Tambah Item
        </a>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="140">Gambar</th>
                    <th width="90">Order</th>
                    <th width="90">Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/'.$item->image) }}" class="img-thumbnail" style="max-height: 90px;">
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            @if($item->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.testimonial-sources.items.edit', [$source, $item]) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="{{ route('admin.testimonial-sources.items.destroy', [$source, $item]) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada item.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
