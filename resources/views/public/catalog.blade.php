@extends('layouts.app')

@section('title', 'Fashion Catalog | FashionVault')

@section('content')

<section class="container py-5">
    <div class="text-center mb-5">
        <p class="small text-secondary">EXPLORE OUR COLLECTION</p>
        <h1 class="brand-font display-4">Fashion Catalog</h1>
        <p>Find your favorite fashion collection.</p>
    </div>

    <form action="{{ route('catalog') }}" method="GET" class="mb-5">
        <div class="input-group mx-auto" style="max-width:600px">
            <input type="text" name="search" class="form-control"
                placeholder="Search name or brand..."
                value="{{ request('search') }}">

            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse($fashions as $fashion)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card fashion-card h-100">
                    <img
                        src="{{ asset('storage/'.$fashion->gambar) }}"
                        alt="{{ $fashion->nama_item }}">

                    <div class="card-body">
                        <p class="small text-secondary mb-1">
                            {{ $fashion->brand }}
                        </p>

                        <h6>{{ $fashion->nama_item }}</h6>

                        <p class="small">
                            {{ $fashion->ukuran }} · {{ $fashion->warna }}
                        </p>

                        <a href="{{ route('fashion.detail', $fashion) }}"
                           class="btn btn-outline-dark btn-sm w-100">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p>Data fashion belum tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $fashions->links('pagination::bootstrap-5') }}
    </div>
</section>

@endsection