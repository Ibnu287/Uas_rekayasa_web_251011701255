@extends('layouts.admin')

@section('title', 'Laporan Fashion')
@section('page-heading', 'Fashion Reports')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4>Fashion Collection Report</h4>
            <p class="text-secondary mb-0">
                Total {{ $fashions->count() }} fashion items registered.
            </p>
        </div>

        <a href="{{ route('admin.reports.pdf') }}"
           class="btn btn-danger">
            Download PDF
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fashion Name</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Brand</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fashions as $fashion)
                    <tr>
                        <td>{{ $fashion->id }}</td>
                        <td>{{ $fashion->nama_item }}</td>
                        <td>{{ $fashion->ukuran }}</td>
                        <td>{{ $fashion->warna }}</td>
                        <td>{{ $fashion->brand }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection