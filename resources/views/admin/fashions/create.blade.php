@extends('layouts.admin')

@section('title', 'Tambah Fashion')
@section('page-heading', 'Add New Fashion')

@section('content')

<div class="content-card">

    <h4 class="mb-4">Add Fashion Item</h4>

    <form action="{{ route('admin.fashions.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Fashion Image</label>
            <input type="file" name="gambar"
                class="form-control" accept="image/*" required>
            <small class="text-secondary">JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.</small>
            @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Fashion Name</label>
            <input type="text" name="nama_item"
                class="form-control"
                value="{{ old('nama_item') }}"
                placeholder="Contoh: Classic Oversized Shirt" required>
            @error('nama_item') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Size</label>
                <select name="ukuran" class="form-select" required>
                    <option value="">Choose Size</option>
                    @foreach(['XS','S','M','L','XL','XXL','All Size'] as $size)
                        <option value="{{ $size }}" @selected(old('ukuran') == $size)>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
                @error('ukuran') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Color</label>
                <input type="text" name="warna"
                    class="form-control"
                    value="{{ old('warna') }}"
                    placeholder="Contoh: Black" required>
                @error('warna') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Brand</label>
                <input type="text" name="brand"
                    class="form-control"
                    value="{{ old('brand') }}"
                    placeholder="Contoh: Uniqlo" required>
                @error('brand') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <hr>

        <button class="btn btn-dark">Save Fashion</button>

        <a href="{{ route('admin.fashions.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection