@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Room List</h2>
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
            <h2>Add New Room</h2>
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Room List
            </a>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="myForm" action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="type" class="form-label">Room Type</label>
                <select class="form-select" id="type" name="type" required>
                    <option value="" disabled selected>Select type</option>
                    <option value="Ballroom">Ballroom</option>
                    <option value="VIP Room">VIP Room</option>
                    <option value="Terraces">Terraces</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Room Title</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Room Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Dimension</label>
                <div class="d-flex gap-2">
                    <input type="number" class="form-control" id="width" placeholder="Width" min="0" step="any" required>
                    <span class="align-self-center">X</span>
                    <input type="number" class="form-control" id="height" placeholder="Height" min="0" step="any" required>
                </div>
                <input type="hidden" name="dimension" id="dimension">
            </div>




            <div class="mb-3">
                <label for="total_area" class="form-label">Total Area </label>
                <input type="text" class="form-control" id="total_area" name="total_area" value="{{ old('total_area') }}">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Room
            </button>
        </form>
    </div>
</div>







<script>
    document.getElementById('myForm').addEventListener('submit', function(e) {
        const width = document.getElementById('width').value.trim();
        const height = document.getElementById('height').value.trim();
        if (width && height) {
            document.getElementById('dimension').value = width + ' * ' + height;
        } else {
            // Optional: prevent submit if empty
            e.preventDefault();
            alert('Please enter both width and height.');
        }
    });
</script>

@endsection