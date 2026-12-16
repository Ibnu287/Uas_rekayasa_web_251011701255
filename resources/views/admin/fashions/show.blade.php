@extends('layouts.admin')

@section('title', 'Detail Fashion')
@section('page-heading', 'Fashion Details')

@section('content')

<div class="content-card">

    <div class="row g-4">

            <div class="col-md-4">
                <img
                    src="{{ asset($fashion->gambar) }}"
                    class="img-fluid"
                    style="width:100%;max-height:400px;object-fit:cover">
            </div>

        <div class="col-md-8">
            <h3>{{ $fashion->nama_item }}</h3>

            <hr>

            <p><strong>ID Fashion:</strong> {{ $fashion->id }}</p>
            <p><strong>Nama Item:</strong> {{ $fashion->nama_item }}</p>
            <p><strong>Ukuran:</strong> {{ $fashion->ukuran }}</p>
            <p><strong>Warna:</strong> {{ $fashion->warna }}</p>
            <p><strong>Brand:</strong> {{ $fashion->brand }}</p>

            <a href="{{ route('admin.fashions.edit', $fashion) }}"
               class="btn btn-warning">
                Edit Data
            </a>

            <a href="{{ route('admin.fashions.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>

</div>

@endsection