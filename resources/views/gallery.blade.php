<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACE BANQUET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Playfair+Display:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="CSS/style.css">

</head>

<body>


    <!-- Image Modal  -->
    <!-- Bootstrap Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 position-relative">
                <!-- Close button -->
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2 z-1 shadow bg-light" data-bs-dismiss="modal" aria-label="Close"></button>

                <!-- Modal Body with Image -->
                <div class="modal-body p-0">
                    <img src="" class="img-fluid w-100" id="modalImage" alt="Popup Image">
                </div>
            </div>
        </div>
    </div>

    <!-- Script to load image dynamically -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageModal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');

            imageModal.addEventListener('show.bs.modal', function(event) {
                const trigger = event.relatedTarget;
                const imgSrc = trigger.getAttribute('data-bs-image');
                modalImage.src = imgSrc;
            });
        });
    </script>
    <!-- Image Modal end -->

    <section style="max-width: 90rem;">
        <div class="container-fluid main-container">
            <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #EBE3C7;">
                <div class="container">
                    <!-- Logo -->
                    <a class="navbar-brand d-flex align-items-center" href="/">
                        <img src="images/ace-logo.png" alt="Ace Bouquet Logo" class="img-fluid m-0 p-0" style="max-height: 70px;">
                    </a>

                    <!-- Toggler for mobile -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                        aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Navbar links and button -->
                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3 fw-normal"
                            style="font-size: 20px; font-family: 'Open Sans', sans-serif;">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('about-us') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a>
                            </li>
                        </ul>
                        <div class="d-flex">
                            <a href="/contact-us" class="btn btn-primary text-white rounded-1 px-4 py-2 fs-5 fw-semibold">
                                BOOK YOUR EVENT
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </section>

    <section class="bg-golden py-5 mt-5 gallery">
        <div class="container py-2">
            <!-- Section Title -->
            <div class="text-center">
                <h6 class="text-uppercase fs-5 fw-semibold mt-1 text-primary">OUR GALLERY</h6>
                <h2 class="fw-bold text-uppercase text-primary py-2" style="font-size: 44px;">CAPTURE THE EXPERIENCE</h2>
                <p class="mb-4 mt-3 text-center fs-5 fw-normal" style="color: #333333;">
                    Browse through our gallery to see the elegance and sophistication of our venue and <br class="d-none d-lg-block" />
                    previous events.
                </p>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs justify-content-center pt-2 gap-4" id="venueTabs" role="tablist">
                @foreach($galleries->keys() as $index => $category)
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if($index === 0) active @endif"
                        id="{{ strtolower($category) }}-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#{{ strtolower($category) }}"
                        type="button"
                        role="tab"
                        aria-controls="{{ strtolower($category) }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                        {{ ucfirst($category) }}
                    </button>
                </li>
                @endforeach
            </ul>

            <!-- Tab Content -->
            <div class="tab-content rounded my-5" id="venueTabsContent">
                @foreach($galleries as $category => $images)
                <div class="tab-pane fade @if($loop->first) show active @endif"
                    id="{{ strtolower($category) }}"
                    role="tabpanel"
                    aria-labelledby="{{ strtolower($category) }}-tab">
                    @php
                    $patterns = [
                    [5, 3, 4],
                    [4, 5, 3],
                    [3, 4, 5],
                    ];
                    $patternIndex = 0;
                    $colIndex = 0;
                    @endphp

                    <div class="row g-4">
                        @foreach($images as $index => $gallery)
                        @php
                        $currentPattern = $patterns[$patternIndex];
                        $colSize = $currentPattern[$colIndex];

                        // Move to next column in the current pattern
                        $colIndex++;

                        // If end of pattern row, reset column index and go to next pattern
                        if ($colIndex >= count($currentPattern)) {
                        $colIndex = 0;
                        $patternIndex++;

                        // If we've used all patterns, start again (optional)
                        if ($patternIndex >= count($patterns)) {
                        $patternIndex = 0;
                        }
                        }
                        @endphp

                        <div class="col-lg-{{ $colSize }}">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal"
                                data-bs-image="{{ asset('storage/' . $gallery->image) }}">
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="Gallery Image"
                                    class="img-fluid gallery-img" />
                            </a>
                        </div>
                        @endforeach
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </section>



    <section class="footer py-4 bg-dark text-white">
        <div class="container" style="color: #EBE3C7!important;">
            <div class="row pt-4 ">
                <div class="col-lg-12">
                    <div class="row ">
                        <div class="col-lg-4 py-3 text-start text-lg-center ">
                            <img src="Images/ace-logo.png" style="height: 60px; width: 80px;" class="img-fluid mb-4 me-5" alt="">
                            <p class="text-start ms-lg-5" style="color: #EBE3C7;">
                                We create extraordinary events and <br> unforgettable experiences in our luxury <br> venue, designed for
                                timeless elegance. </p>
                            <div class="mt-4 me-5 d-flex justify-content-start justify-content-lg-center gap-3"
                                style="color:#EBE3C7;">
                                <span class="border rounded-circle d-flex justify-content-center align-items-center "
                                    style="height: 36px; width: 36px; border: 1px solid #EBE3C7; cursor: pointer;">
                                    <i class="bi bi-facebook fs-5"></i>
                                </span>
                                <span class="border rounded-circle d-flex justify-content-center align-items-center"
                                    style="height: 36px; width: 36px; border: 1px solid #EBE3C7; cursor: pointer;">
                                    <i class="bi bi-twitter fs-5"></i>
                                </span>
                                <span class="border rounded-circle d-flex justify-content-center align-items-center"
                                    style="height: 36px; width: 36px; border: 1px solid #EBE3C7; cursor: pointer;">
                                    <i class="bi bi-instagram fs-5"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-lg-2 py-3">
                            <h5 class="pb-3">Quick Link</h5>
                            <p><a href="#" class="text-decoration-none p-0 " style="color: #EBE3C7!important;">Home</a></p>
                            <p><a href="#" class="text-decoration-none p-0" style="color: #EBE3C7!important;">About Us</a></p>
                            <p><a href="#" class="text-decoration-none p-0" style="color: #EBE3C7!important;">Gallery</a></p>
                            <p><a href="#" class="text-decoration-none p-0" style="color: #EBE3C7!important;">Contact Us</a></p>
                        </div>
                        <div class="col-lg-3 py-3">
                            <h5 class="pb-3 ">Our Services</h5>
                            <p class="">Weddings</p>
                            <p class="">Events</p>
                            <p class="">Social Gatherings</p>
                            <p class="">Custom Events</p>
                        </div>
                        <div class="col-lg-3 py-3">
                            <h5 class="pb-3">Contact Us</h5>
                            <p><i class="fa fa-map-marker-alt me-3"></i>Kathmandu,Nepal</p>
                            <p><i class="fa fa-envelope me-3"></i>sandeepsingh.y2018@hmail.com</p>
                            <p><i class="fas fa-phone me-3"></i>9745620743 | 9814317185</p>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="">
            <div class="row">
                <div class="col-md-6 col-12 ">
                    © 2025 Golden Pokhara. All Rights Reserved.
                </div>
                <div class="col-md-6 col-12 text-start text-md-end">
                    Powered by Tuki Soft Pvt. Ltd
                </div>

            </div>
        </div>

    </section>

    <script src="JS/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Get all tab buttons
    const tabButtons = document.querySelectorAll('#venueTabs button[data-bs-toggle="tab"]');

    // When a tab is shown, update the URL hash without scrolling
    tabButtons.forEach(button => {
        button.addEventListener('shown.bs.tab', function (event) {
            const targetId = event.target.getAttribute('data-bs-target').substring(1); // remove #
            history.replaceState(null, null, '#' + targetId);
        });
    });

    // On page load, activate tab if hash exists
    const hash = window.location.hash;
    if (hash) {
        const triggerEl = document.querySelector(`#venueTabs button[data-bs-target="${hash}"]`);
        if (triggerEl) {
            // Use Bootstrap's tab show method
            const tab = new bootstrap.Tab(triggerEl);
            tab.show();
        }
    }
});

</script>