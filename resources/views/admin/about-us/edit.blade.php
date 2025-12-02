@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>About Us</h2>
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
        <h2>Edit About Us</h2>
        <a href="{{ route('admin.abouts.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to About Us List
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

    <form action="{{ route('admin.abouts.update', $aboutus->id) }}" method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $aboutus->title) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $aboutus->image) }}" alt="About Image" width="150" class="mb-2">
            <input type="file" class="form-control" id="image" name="image">
            <small class="text-muted">Leave blank to keep current image</small>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="5" class="form-control" required>{{ old('description', $aboutus->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Update About Us
        </button>
    </form>
</div>

@endsection
