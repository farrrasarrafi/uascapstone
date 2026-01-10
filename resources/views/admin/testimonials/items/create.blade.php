@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Item: {{ $source->name }}</h3>
        <a href="{{ route('admin.testimonial-sources.items.index', $source) }}" class="btn btn-secondary float-right">Kembali</a>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.testimonial-sources.items.store', $source) }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}">
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_active" class="form-check-input" checked>
                <label class="form-check-label">Aktif</label>
            </div>

            <button class="btn btn-primary mt-3">
                <i class="fas fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection
