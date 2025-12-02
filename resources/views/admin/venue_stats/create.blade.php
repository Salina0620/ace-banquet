@extends('admin.layouts.main')

@section('content')






<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Venue Stats</h2>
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
            <h2>Add New Venue Stat</h2>
            <a href="{{ route('admin.venue_stats.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Venue Stats List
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

        <form action="{{ route('admin.venue_stats.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="total_area" class="form-label">Total Area (SQ.FT.)</label>
                <input type="number" class="form-control" id="total_area" name="total_area" value="{{ old('total_area') }}" required min="0" step="any" placeholder="Enter total area in sq.ft.">
            </div>

            <div class="mb-3">
                <label for="vehicle_parking" class="form-label">Vehicle Parking</label>
                <input type="number" class="form-control" id="vehicle_parking" name="vehicle_parking" value="{{ old('vehicle_parking') }}" required min="0" placeholder="Enter number of parking spaces">
            </div>

            <div class="mb-3">
                <label for="star_chefs" class="form-label">Star Chefs</label>
                <input type="number" class="form-control" id="star_chefs" name="star_chefs" value="{{ old('star_chefs') }}" required min="0" placeholder="Enter number of star chefs">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Venue Stat
            </button>
        </form>
    </div>
</div>

@endsection
