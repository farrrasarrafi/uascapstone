@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Product Banner</h3>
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

        <form method="POST" action="{{ route('admin.product-banners.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama (misal: BREAD / CAKE / MINI CAKE)</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Gambar</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Link (WA/URL) (opsional)</label>
                <input type="text" name="link" class="form-control" value="{{ old('link') }}">
                <small class="text-muted">Contoh: https://wa.me/62xxxx?text=...</small>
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
