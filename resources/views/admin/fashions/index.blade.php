@extends('layouts.admin')

@section('title', 'Data Fashion')
@section('page-heading', 'Fashion Collection Management')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4>Fashion Collection</h4>
            <p class="text-secondary mb-0">Manage all fashion items.</p>
        </div>

        <a href="{{ route('admin.fashions.create') }}"
           class="btn btn-dark">
            + Add New Fashion
        </a>
    </div>

    <form method="GET" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Search fashion or brand...">

            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <div class="table-responsive">
        <table id="fashionTable" class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Fashion Name</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Brand</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($fashions as $fashion)
                    <tr>
                        <td>{{ $fashion->id }}</td>

                        <td>
                            <img
                                src="{{ asset('storage/'.$fashion->gambar) }}"
                                width="55" height="65"
                                style="object-fit:cover">
                        </td>

                        <td>{{ $fashion->nama_item }}</td>
                        <td>{{ $fashion->ukuran }}</td>
                        <td>{{ $fashion->warna }}</td>
                        <td>{{ $fashion->brand }}</td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.fashions.show', $fashion) }}"
                                   class="btn btn-info btn-sm text-white">
                                    View
                                </a>

                                <a href="{{ route('admin.fashions.edit', $fashion) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.fashions.destroy', $fashion) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $fashions->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#fashionTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        language: {
            emptyTable: "Belum ada data fashion"
        }
    });
});
</script>
@endpush