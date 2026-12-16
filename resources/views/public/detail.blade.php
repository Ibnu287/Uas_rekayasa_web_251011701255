@extends('layouts.app')

@section('title', $fashion->nama_item.' | FashionVault')

@section('content')

<section class="container py-5">
    <div class="row align-items-center g-5">

                <div class="col-md-6">
                    <img
                        src="{{ asset($fashion->gambar) }}"
                        class="img-fluid"
                        alt="{{ $fashion->nama_item }}"
                        style="width:100%;max-height:600px;object-fit:cover">
                </div>

        <div class="col-md-6">
            <p class="text-uppercase small text-secondary">
                {{ $fashion->brand }}
            </p>

            <h1 class="brand-font display-4">
                {{ $fashion->nama_item }}
            </h1>

            <hr>

            <p><strong>Brand:</strong> {{ $fashion->brand }}</p>
            <p><strong>Ukuran:</strong> {{ $fashion->ukuran }}</p>
            <p><strong>Warna:</strong> {{ $fashion->warna }}</p>

            <a href="{{ route('catalog') }}"
               class="btn btn-dark-custom mt-4">
                Back to Collection
            </a>
        </div>

    </div>
</section>

@endsection