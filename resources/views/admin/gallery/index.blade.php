@extends('admin.layouts.main')


@section('content')



<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>    Galleries</h2>
        <p><span id="current-date"></span></p>
        <script>
            document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        </script>
    </div>
    <div>
        <h2 id="current-time"></h2>
        <script>
            document.getElementById('current-time').textContent = new Date().toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
        </script>
    </div>
</div>



<div class="container mt-4">
    <div class="card border shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gallery</h2>
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Image
            </a>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%;">S.N</th>
                    <th style="width: 15%;">Image</th>
                    <th>Category</th>
                    <th style="width: 15%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galleries as $gallery)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image" style="width: 100px; height: auto; object-fit: cover;">
                    </td>
                    <td>{{ $gallery->category }}</td>
                    <td>
                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this image?')">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-url="{{ route('admin.galleries.destroy', $gallery->id) }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>

                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No gallery images found.</td>
                </tr>
                @endforelse
            </tbody>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete this gallery image?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                var deleteModal = document.getElementById('deleteModal');
                deleteModal.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;
                    var url = button.getAttribute('data-url');
                    var form = deleteModal.querySelector('#deleteForm');
                    form.action = url;
                });
            </script>
        </table>

        <div class="d-flex justify-content-end mt-3">
            {{ $galleries->links('vendor.pagination.bootstrap-5') }}
        </div>




    </div>








    @endsection