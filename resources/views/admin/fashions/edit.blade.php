@extends('layouts.admin')

@section('title', 'Edit Fashion')
@section('page-heading', 'Edit Fashion Item')

@section('content')

<div class="content-card">

    <h4 class="mb-4">Update Fashion Item</h4>

    <form action="{{ route('admin.fashions.update', $fashion) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

            <div class="mb-3">
                <label class="form-label">Current Image</label>
                <br>
                <img
                    src="{{ asset($fashion->gambar) }}"
                    width="150" height="170"
                    style="object-fit:cover">
            </div>
        <div class="mb-3">
            <label class="form-label">Change Image (Optional)</label>
            <input type="file" name="gambar"
                class="form-control" accept="image/*">
            @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Fashion Name</label>
            <input type="text" name="nama_item"
                class="form-control"
                value="{{ old('nama_item', $fashion->nama_item) }}"
                required>
            @error('nama_item') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Size</label>
                <select name="ukuran" class="form-select" required>
                    @foreach(['XS','S','M','L','XL','XXL','All Size'] as $size)
                        <option value="{{ $size }}"
                            @selected(old('ukuran', $fashion->ukuran) == $size)>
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
                    value="{{ old('warna', $fashion->warna) }}"
                    required>
                @error('warna') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Brand</label>
                <input type="text" name="brand"
                    class="form-control"
                    value="{{ old('brand', $fashion->brand) }}"
                    required>
                @error('brand') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <button class="btn btn-dark">Update Fashion</button>

        <a href="{{ route('admin.fashions.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection 