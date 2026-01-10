@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Product Banner</h3>
        <a href="{{ route('admin.product-banners.index') }}" class="btn btn-secondary float-right">Kembali</a>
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

        <form method="POST" action="{{ route('admin.product-banners.update', $banner) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Gambar Saat Ini</label><br>
                <img src="{{ asset('storage/'.$banner->image) }}" class="img-thumbnail mb-2" style="max-height: 200px;">
            </div>

            <div class="form-group">
                <label>Ganti Gambar (opsional)</label>
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $banner->name) }}" required>
            </div>

            <div class="form-group">
                <label>Link (WA/URL) (opsional)</label>
                <input type="text" name="link" class="form-control" value="{{ old('link', $banner->link) }}">
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}">
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_active" class="form-check-input" {{ $banner->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Aktif</label>
            </div>

            <button class="btn btn-primary mt-3">
                <i class="fas fa-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
