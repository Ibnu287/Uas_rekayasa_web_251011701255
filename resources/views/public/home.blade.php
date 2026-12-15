@extends('layouts.app')

@section('title', 'FashionVault | Discover Your Style')

@section('content')

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <p class="text-uppercase small fw-bold mb-3">
                    THE FASHION COLLECTION
                </p>

                <h1>Discover Your Style, Define Your Identity.</h1>

                <p class="lead mt-4">
                    Explore a curated collection of fashion items
                    designed to express your unique personality.
                </p>

                <a href="{{ route('catalog') }}"
                   class="btn btn-dark-custom mt-3">
                    Explore Collection
                </a>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <img
                    src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=900"
                    class="img-fluid"
                    alt="Fashion collection"
                    style="height:420px;width:100%;object-fit:cover;">
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5">
        <p class="text-uppercase small text-secondary">OUR COLLECTION</p>
        <h2 class="brand-font display-5">Latest Fashion Items</h2>
        <p>Discover our latest fashion collection.</p>
    </div>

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

                        <p class="small text-secondary">
                            Size: {{ $fashion->ukuran }}
                            | {{ $fashion->warna }}
                        </p>

                        <a href="{{ route('fashion.detail', $fashion) }}"
                           class="btn btn-outline-dark btn-sm w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5>Collection Coming Soon</h5>
                <p class="text-secondary">
                    Our fashion collection will appear here.
                </p>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('catalog') }}" class="btn btn-dark-custom">
            View All Collection
        </a>
    </div>
</section>

@endsection