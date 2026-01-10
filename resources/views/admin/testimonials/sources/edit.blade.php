@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Source</h3>
        <a href="{{ route('admin.testimonial-sources.index') }}" class="btn btn-secondary float-right">Kembali</a>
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

        <form method="POST" action="{{ route('admin.testimonial-sources.update', $source) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $source->name) }}" required>
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $source->sort_order) }}">
            </div>

            <div class="form-check">
                <input type="checkbox" name="is_active" class="form-check-input" {{ $source->is_active ? 'checked' : '' }}>
                <label class="form-check-label">Aktif</label>
            </div>

            <button class="btn btn-primary mt-3">
                <i class="fas fa-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
