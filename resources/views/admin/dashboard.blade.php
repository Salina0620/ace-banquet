@extends('admin.layouts.main')

@section('content')



<div class="banner mt-3 bg-light text-black p-4 d-flex justify-content-between align-items-center">
    <div>
        <h2>Welcome Admin</h2>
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


<!-- Add other dashboard cards here -->
@endsection
