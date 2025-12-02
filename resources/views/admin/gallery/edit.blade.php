@extends('admin.layouts.main')

@section('content')


<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Galleries</h2>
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
        <h2>Edit Gallery Image</h2>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Gallery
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

    <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="image" class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image" width="150" class="mb-2">
            <input type="file" class="form-control" id="image" name="image">
            <small class="text-muted">Leave blank to keep current image</small>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-select" required>
                <option value="">-- Select Category --</option>
                <option value="Ballroom" {{ $gallery->category == 'Ballroom' ? 'selected' : '' }}>Ballroom</option>
                <option value="VIP Room" {{ $gallery->category == 'VIP Room' ? 'selected' : '' }}>VIP Room</option>
                <option value="Terraces" {{ $gallery->category == 'Terraces' ? 'selected' : '' }}>Terraces</option>
                <!-- Add more categories as needed -->
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Update Image
        </button>
    </form>
</div>
@endsection