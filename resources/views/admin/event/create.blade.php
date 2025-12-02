@extends('admin.layouts.main')

@section('content')

<div class="banner mt-3 bg-light text-dark p-4 d-flex justify-content-between align-items-center border rounded shadow-sm">
    <div>
        <h2 class="mb-1">Event Details</h2>
        <p class="mb-0"><span id="current-date"></span></p>
    </div>
    <div>
        <h3 class="mb-0" id="current-time"></h3>
    </div>
</div>

@push('scripts')
<script>
    function updateDateTime() {
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', {
            year: 'numeric', month: 'long', day: 'numeric'
        });
        document.getElementById('current-time').textContent = new Date().toLocaleTimeString([], {
            hour: '2-digit', minute: '2-digit'
        });
    }

    updateDateTime();
    setInterval(updateDateTime, 60000); // Update every minute
</script>
@endpush


<div class="container mt-4">
    <div class="card border shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Add New Event</h2>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Events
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

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="image" class="form-label">Select Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Event Title</label>
                <input type="text" class="form-control" id="title" name="title" required value="{{ old('title') }}">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Event
            </button>
        </form>
    </div>
</div>
@endsection
