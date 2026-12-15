@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Overview Dashboard')

@section('content')

<div class="mb-4">
    <h3>Welcome Back, {{ auth()->user()->name }}!</h3>
    <p class="text-secondary">
        Manage your fashion collection from one place.
    </p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="content-card">
            <p class="text-secondary mb-2">Total Fashion Items</p>
            <h2>{{ $totalFashion }}</h2>
            <small class="text-success">Registered collection items</small>
        </div>
    </div>

    <div class="col-md-6">
        <div class="content-card">
            <p class="text-secondary mb-2">Total Brands</p>
            <h2>{{ $totalBrand }}</h2>
            <small class="text-success">Different fashion brands</small>
        </div>
    </div>

</div>

<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5>Latest Fashion Collection</h5>

        <a href="{{ route('admin.fashions.create') }}"
           class="btn btn-dark btn-sm">
            + Add Fashion
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Size</th>
                    <th>Color</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestFashions as $fashion)
                    <tr>
                        <td>
                            <img
                                src="{{ asset('storage/'.$fashion->gambar) }}"
                                width="50" height="60"
                                style="object-fit:cover">
                        </td>
                        <td>{{ $fashion->nama_item }}</td>
                        <td>{{ $fashion->brand }}</td>
                        <td>{{ $fashion->ukuran }}</td>
                        <td>{{ $fashion->warna }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No fashion data available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection