@extends('admin.layouts.main')

@section('content')


<div class="banner mt-3 bg-light text-text p-4 d-flex justify-content-between align-items-center">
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Room</h2>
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

    <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="image" class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $room->image) }}" alt="Room Image" width="150" class="mb-2">
            <input type="file" class="form-control" id="image" name="image">
            <small class="text-muted">Leave blank to keep current image</small>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Room Type</label>
            <select id="type" name="type" class="form-select" required>
                <option value="">-- Select Type --</option>
                <option value="Ballroom" {{ $room->type == 'Ballroom' ? 'selected' : '' }}>Ballroom</option>
                <option value="VIP Room" {{ $room->type == 'VIP Room' ? 'selected' : '' }}>VIP Room</option>
                <option value="Terraces" {{ $room->type == 'Terraces' ? 'selected' : '' }}>Terraces</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Room Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $room->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Room Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="dimension" class="form-label">Dimension (optional)</label>
            <input type="text" class="form-control" id="dimension" name="dimension" value="{{ old('dimension', $room->dimension) }}">
        </div>

        <div class="mb-3">
            <label for="total_area" class="form-label">Total Area (optional)</label>
            <input type="text" class="form-control" id="total_area" name="total_area" value="{{ old('total_area', $room->total_area) }}">
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Update Room
        </button>
    </form>
</div>
@endsection
