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
    <link rel="stylesheet" href="{{ asset('Css/style.css') }}">
</head>

<body>

    <section style="max-width: 90rem;">
        <div class="container-fluid main-container">
            <nav class="navbar navbar-expand-lg fixed-top" style="background-color: #EBE3C7;">
                <div class="container">
                    <!-- Logo -->
                    <a class="navbar-brand d-flex align-items-center" href="/">
                        <img src="images/ace-logo.png" alt="Ace Bouquet Logo" class="img-fluid m-0 p-0"
                            style="max-height: 70px;">
                    </a>

                    <!-- Toggler for mobile -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Navbar links and button -->
                    <div class="collapse navbar-collapse" id="navbarContent">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3 fw-normal"
                            style="font-size: 20px; font-family: 'Open Sans', sans-serif;">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}"
                                    href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('about-us') ? 'active' : '' }}"
                                    href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('gallery') ? 'active' : '' }}"
                                    href="{{ route('gallery') }}">Gallery</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}"
                                    href="{{ route('contact') }}">Contact Us</a>
                            </li>
                        </ul>
                        <div class="d-flex">
                            <a href="/contact-us"
                                class="btn btn-primary text-white rounded-1 px-4 py-2 fs-5 fw-semibold">
                                BOOK YOUR EVENT
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </section>

    <section class="mt-5 pt-5">
        <div class="d-flex flex-column justify-content-center align-items-center text-center text-white "
            style="
    height: 600px;
    background-image: url('images/hero-image.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-color: rgba(0, 0, 0, 0.54);
  ">
            <div class="container">
                <h1 class="display-3 fw-semibold">
                    EXTRAORDINARY EVENTS
                </h1>
                <h1 class="display-3 fw-semibold">
                    <span style="color:#FFBF24 ;"> UNFORGETTABLE</span> EXPERIENCES
                </h1>
                <p class="lead mb-4 fw-normal fs-4 py-2">
                    YOUR DESTINATION FOR GRAND CELEBRATIONS & EVENTS
                </p>
                <a href="/contact-us" class="btn btn-primary text-white rounded-1 px-4 py-2 fs-5 fw-semibold">
                    BOOK YOUR EVENT
                </a>
            </div>
        </div>
    </section>

    <section class="bg-golden">
        <div class="container py-5 ">
            <div class="row ">
                <div class="col-lg-6 text-center">
                    <img src="images/img1.jpg" alt="Experience Image" class="img-fluid rounded w-100 img-custom-height"
                        style="object-fit: cover;">
                </div>
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-primary pb-3">Creating Remarkable Experiences </h1>
                    <p class="fw-normal" style="font-size: 18px;">
                        ACE Banquet is Chicago's premier event venue, specializing in creating
                        extraordinary experiences for weddings, corporate gatherings, and
                        social celebrations. </p>
                    <p class="fw-normal" style="font-size: 18px;">
                        With over 15 years of experience in the event industry, our dedicated
                        team of professionals ensures impeccable service, exquisite cuisine,
                        and flawless execution for your special occasion. </p>
                    <div class="row">
                        <div class="col-md-6 col-6">
                            <h6 class="fw-semibold text-primary" style="font-size: 24px;">15+</h6>
                            <p class="fw-normal " style="font-size: 18px;">years experience</p>
                        </div>
                        <div class="col-md-6 col-6">
                            <h6 class="fw-semibold text-primary " style="font-size: 24px;">5000+</h6>
                            <p class="fw-normal " style="font-size: 18px;">Events Hosted</p>
                        </div>
                        <div class="col-md-6 col-6 mt-2">
                            <h6 class="fw-semibold text-primary" style="font-size: 24px;">20,000 SQ FT</h6>
                            <p class="fw-normal" style="font-size: 18px;">Event Space</p>
                        </div>
                        <div class="col-md-6 col-6 mt-2">
                            <h6 class="fw-semibold text-primary mb-" style="font-size: 24px;">600+</h6>
                            <p class="fw-normal" style="font-size: 18px;">Guest Capacity</p>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/contact-us" class="btn btn-primary px-5 py-2 mt-3 rounded-1 fs-5">
                            Contact us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-dark py-5">
        <div class="container py-3">
            <h2 class="fw-semibold text-secondary mb-3 text-center" style="font-size: 44px;">
                Exceptional Features
            </h2>

            <p class="mb-3 text-white text-center fs-5 fw-normal ">
                Discover why ACE Banquet is the perfect venue for your next event with our state-of-the-art <br
                    class="d-none d-lg-block">
                amenities and versatile spaces.
            </p>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-1">
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-house fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">GRAND BALLROOM</h4>
                            <p>Our 10,000 square foot ballroom can accommodate up yo 600 guests with customizable floor
                                plans to suit
                                any event.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-briefcase fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">FULL-SERVICE PLANNING</h4>
                            <p>Our 10,000 square foot ballroom can accommodate up yo 600 guests with customizable floor
                                plans to suit
                                any event.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-clock fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">FULL-SERVICE PLANNING</h4>
                            <p>Our 10,000 square foot ballroom can accommodate up yo 600 guests with customizable floor
                                plans to suit
                                any event.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-cup-hot fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">ADVANCED TECHNOLOGY</h4>
                            <p>Our 10,000 square foot ballroom can accommodate up yo 600 guests with customizable floor
                                plans to suit
                                any event.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-golden py-5 venue">
        <div class="container">
            <!-- Section Title -->
            <div class="text-center">
                <h6 class="text-uppercase fs-5 fw-semibold mt-3 text-primary">Discover</h6>
                <h2 class="fw-bold text-uppercase text-primary py-2" style="font-size: 44px;">Explore Our Venues</h2>
                <p class="mb-4 mt-3 text-center fs-5 fw-normal" style="color: #333333;">Browse through our gallery to
                    see the
                    elegance and sophistication of our venue <br class="d-none d-lg-block"> and previous events.</p>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs justify-content-center border-0" style="font-family: 'Playfair Display', serif;"
                id="venueTabs" role="tablist">
                <li class="nav-item " role="presentation">
                    <button class="nav-link active" id="ballrooms-tab" data-bs-toggle="tab"
                        data-bs-target="#ballrooms" type="button" role="tab">BALL ROOMS</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link " id="vip-tab" data-bs-toggle="tab" data-bs-target="#vip"
                        type="button" role="tab">VIP
                        ROOMS</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="terraces-tab" data-bs-toggle="tab" data-bs-target="#terraces"
                        type="button" role="tab">TERRACES</button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content rounded my-5" id="venueTabsContent">
                <!-- BALL ROOMS -->
                <div class="tab-pane fade show active" id="ballrooms" role="tabpanel">
                    <div class="position-relative d-flex align-items-center rounded overflow-hidden p-0"
                        style="height: 500px;">
                        <!-- Left Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; left: 5px;" type="button"
                            data-bs-target="#ballroomCarousel" data-bs-slide="prev">
                            <i class="fas fa-chevron-left text-black"></i>
                        </button>

                        <!-- Carousel -->
                        <div class="w-100 h-100 bg-dark">
                            <div id="ballroomCarousel" class="carousel slide h-100" data-bs-ride="carousel"
                                data-bs-interval="5000">
                                <div class="carousel-inner h-100">
                                    @foreach ($ballrooms as $index => $room)
                                        <div
                                            class="carousel-item @if ($index == 0) active @endif h-100">
                                            <div class="row align-items-center h-100 m-0 bg-dark">
                                                <div class="col-lg-6 p-0 h-100">
                                                    <img src="{{ asset('storage/' . $room->image) }}"
                                                        class="d-block w-100 h-100 object-fit-cover"
                                                        alt="{{ $room->title }}">
                                                </div>
                                                <div class="col-lg-6 py-4 px-5 text-white h-100 overflow-auto">
                                                    <h4 class="fw-semibold mb-3" style="font-size: 38px;">
                                                        <span style="border-bottom: 3px solid #3A6248;">
                                                            {{ explode(' ', $room->title)[0] ?? '' }}
                                                        </span>
                                                        {{ implode(' ', array_slice(explode(' ', $room->title), 1)) }}
                                                    </h4>
                                                    <p class="pt-3" style="font-size: 18px;">
                                                        {{ $room->description }}</p>
                                                    <div class="row my-4">
                                                        <div class="col">
                                                            <h5 class="fs-5">DIMENSIONS</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->dimension ?? 'N/A' }} METERS</p>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="fs-5">TOTAL AREA</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->total_area ?? 'N/A' }} SQ.FT</p>
                                                        </div>
                                                    </div>
                                                    <a href="/contact-us">
                                                        <button
                                                            class="btn btn-primary px-4 py-2 fs-5 fw-semibold">Request
                                                            Details</button>

                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Right Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; right: 5px;" type="button"
                            data-bs-target="#ballroomCarousel" data-bs-slide="next">
                            <i class="fas fa-chevron-right text-black"></i>
                        </button>
                    </div>
                </div>




                <!-- VIP ROOMS -->
                <div class="tab-pane fade" id="vip" role="tabpanel">
                    <div class="position-relative d-flex align-items-center rounded overflow-hidden p-0"
                        style="height: 500px;">
                        <!-- Left Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; left: 5px;" type="button"
                            data-bs-target="#vipCarousel" data-bs-slide="prev">
                            <i class="fas fa-chevron-left text-black"></i>
                        </button>

                        <!-- Carousel -->
                        <div class="w-100 h-100 bg-dark">
                            <div id="vipCarousel" class="carousel slide h-100" data-bs-ride="carousel"
                                data-bs-interval="5000">
                                <div class="carousel-inner h-100">
                                    @php $vipRooms = $vips->where('type', 'vip')->values(); @endphp
                                    @foreach ($vips as $index => $room)
                                        <div
                                            class="carousel-item @if ($index == 0) active @endif h-100">
                                            <div class="row align-items-center h-100 m-0 bg-dark">
                                                <div class="col-lg-6 p-0 h-100">
                                                    <img src="{{ asset('storage/' . $room->image) }}"
                                                        class="d-block w-100 h-100 object-fit-cover"
                                                        alt="{{ $room->title }}">
                                                </div>
                                                <div class="col-lg-6 py-4 px-5 text-white h-100 overflow-auto">
                                                    <h4 class="fw-semibold mb-3" style="font-size: 38px;">
                                                        <span style="border-bottom: 3px solid #3A6248;">
                                                            {{ explode(' ', $room->title)[0] ?? '' }}
                                                        </span>
                                                        {{ implode(' ', array_slice(explode(' ', $room->title), 1)) }}
                                                    </h4>
                                                    <p class="pt-3" style="font-size: 18px;">
                                                        {{ $room->description }}</p>
                                                    <div class="row my-4">
                                                        <div class="col">
                                                            <h5 class="fs-5">DIMENSIONS</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->dimension ?? 'N/A' }} METERS</p>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="fs-5">TOTAL AREA</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->total_area ?? 'N/A' }} SQ.FT</p>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary px-4 py-2 fs-5 fw-semibold">Request
                                                        Details</button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        <!-- Right Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; right: 5px;" type="button"
                            data-bs-target="#vipCarousel" data-bs-slide="next">
                            <i class="fas fa-chevron-right text-black"></i>
                        </button>
                    </div>
                </div>




                <!-- TERRACES -->
                <div class="tab-pane fade" id="terraces" role="tabpanel">
                    <div class="position-relative d-flex align-items-center rounded overflow-hidden p-0"
                        style="height: 500px;">
                        <!-- Left Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; left: 5px;" type="button"
                            data-bs-target="#terracesCarousel" data-bs-slide="prev">
                            <i class="fas fa-chevron-left text-black"></i>
                        </button>

                        <!-- Carousel -->
                        <div class="w-100 h-100 bg-dark">
                            <div id="terracesCarousel" class="carousel slide h-100" data-bs-ride="carousel"
                                data-bs-interval="5000">
                                <div class="carousel-inner h-100">
                                    @foreach ($terraces as $index => $room)
                                        <div
                                            class="carousel-item @if ($index == 0) active @endif h-100">
                                            <div class="row align-items-center h-100 m-0 bg-dark">
                                                <div class="col-lg-6 p-0 h-100">
                                                    <img src="{{ asset('storage/' . $room->image) }}"
                                                        class="d-block w-100 h-100 object-fit-cover"
                                                        alt="{{ $room->title }}">
                                                </div>
                                                <div class="col-lg-6 py-4 px-5 text-white h-100 overflow-auto">
                                                    <h4 class="fw-semibold mb-3" style="font-size: 38px;">
                                                        <span style="border-bottom: 3px solid #3A6248;">
                                                            {{ explode(' ', $room->title)[0] ?? '' }}
                                                        </span>
                                                        {{ implode(' ', array_slice(explode(' ', $room->title), 1)) }}
                                                    </h4>
                                                    <p class="pt-3" style="font-size: 18px;">
                                                        {{ $room->description }}</p>
                                                    <div class="row my-4">
                                                        <div class="col">
                                                            <h5 class="fs-5">DIMENSIONS</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->dimension ?? 'N/A' }} METERS</p>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="fs-5">TOTAL AREA</h5>
                                                            <p style="font-size: 18px;">
                                                                {{ $room->total_area ?? 'N/A' }} SQ.FT</p>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary px-4 py-2 fs-5 fw-semibold">Request
                                                        Details</button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Right Arrow -->
                        <button
                            class="position-absolute top-50 translate-middle-y z-3 rounded-circle bg-golden border-0 d-flex justify-content-center align-items-center"
                            style="height: 36px; width: 36px; right: 5px;" type="button"
                            data-bs-target="#terracesCarousel" data-bs-slide="next">
                            <i class="fas fa-chevron-right text-black"></i>
                        </button>
                    </div>
                </div>


            </div>
    </section>

    <section class="venue-stats bg-dark py-4 text-white">
        <div class="container py-5">
            <div class="row text-center justify-content-center">

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $venueStat->total_area ?? '0' }}+</h2>
                    <h5 class="fs-5 fw-normal">SQ.FT.</h5>
                </div>

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $ballrooms->count() }}</h2>
                    <h5 class="fs-5 fw-normal">BALL ROOMS</h5>
                </div>

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $vips->count() }}</h2>
                    <h5 class="fs-5 fw-normal">VIP ROOMS</h5>
                </div>

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $terraces->count() }}</h2>
                    <h5 class="fs-5 fw-normal">TERRACES</h5>
                </div>

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $venueStat->vehicle_parking ?? '0' }}+</h2>
                    <h5 class="fs-5 fw-normal">VEHICLES PARKING</h5>
                </div>

                <div class="col-6 col-lg-2 col-md-6 my-3">
                    <h2 class="display-5 fw-bold">{{ $venueStat->star_chefs ?? '0' }}</h2>
                    <h5 class="fs-5 fw-normal">STAR CHEFS</h5>
                </div>

            </div>
        </div>
    </section>



    <section class="bg-golden py-5  gallery">
        <div class="container py-2">
            <!-- Section Title -->
            <div class="text-center">
                <h6 class="text-uppercase fs-5 fw-semibold mt-1 text-primary">OUR GALLERY</h6>
                <h2 class="fw-bold text-uppercase text-primary py-2" style="font-size: 44px;">CAPTURE THE EXPERIENCE
                </h2>
                <p class="mb-4 mt-3 text-center fs-5 fw-normal" style="color: #333333;">
                    Browse through our gallery to see the elegance and sophistication of our venue and <br
                        class="d-none d-lg-block" />
                    previous events.
                </p>
            </div>

            @php
                $patterns = [
                    [5, 3, 4], // Row 1
                    [4, 5, 3], // Row 2
                    [3, 4, 5], // Row 3
                ];
                $imageIndex = 0;
            @endphp

            <!-- Fixed 3 rows with pattern -->
            @for ($row = 0; $row < 3; $row++)
                <div class="row g-4 mb-4"> <!-- g-4 adds gutters horizontally and vertically -->
                    @foreach ($patterns[$row] as $col)
                        @if (isset($images[$imageIndex]))
                            <div class="col-lg-{{ $col }}">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal"
                                    data-bs-image="{{ asset('storage/' . $images[$imageIndex]->image) }}">
                                    <img src="{{ asset('storage/' . $images[$imageIndex]->image) }}"
                                        alt="Gallery Image" class="img-fluid gallery-img"
                                        style="border-radius: 0;" />
                                </a>
                            </div>
                            @php $imageIndex++; @endphp
                        @endif
                    @endforeach
                </div>
            @endfor

            <!-- Optional button -->
            <div class="text-center mb-3 mt-4">
                <a href="{{ route('gallery') }}" class="btn btn-primary px-5 py-2 mt-3 fw-semibold rounded-1 fs-5">
                    View Full Gallery
                </a>
            </div>
        </div>
    </section>







    <section class=" bg-dark py-5">
        <div class="container py-2">
            <h2 class="fw-bold text-uppercase text-secondary text-center py-3" style="font-size: 44px;">Events At ACE
                Banquet
            </h2>
            <p class="mt-2 mb-3 text-center fs-5 fw-normal text-white">Discover why ACE Banquet is the perfect venue
                for your
                next event with our state-of-the-art
                <br class="d-none d-lg-block"> amenities and versatile spaces.
            </p>
            <div class="carousel-wrapper position-relative py-3">
                <div class="carousel-track" id="carouselTrack">
                    @foreach ($events as $event)
                        <div class="card card-event bg-white text-dark rounded-3 border-0 overflow-hidden">
                            <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top"
                                alt="{{ $event->title }}">
                            <div class="card-footer bg-white p-3">
                                <h5 class="mb-2 fw-semibold fs-3 my-2 mb-3">{{ $event->title }}</h5>
                                <a href="#contact"
                                    class="btn btn-primary px-5 py-2 my-2 rounded-1 fs-5 fw-semibold">Contact us</a>
                            </div>
                        </div>
                    @endforeach
                </div>


                <!-- Navigation Buttons -->
                <button class="btn bg-golden rounded-circle position-absolute top-50 start-0 translate-middle-y shadow"
                    onclick="scrollCarousel(-1)">
                    <i class="fas fa-chevron-left text-black"></i>

                </button>
                <button
                    class="btn bg-golden rounded-circle text-black position-absolute top-50 end-0 translate-middle-y shadow"
                    onclick="scrollCarousel(1)">
                    <i class="fas fa-chevron-right text-black"></i>
                </button>
            </div>
        </div>
    </section>

    <section class="bg-golden py-5">
        <div class="container py-2">
            <div class="text-center">
                <h6 class="text-uppercase fs-5 fw-semibold mt-3 text-primary">GET IN TOUCH</h6>
                <h2 class="fw-bold text-uppercase text-primary py-2" style="font-size: 44px;">BOOK YOUR EVENT</h2>
                <p class="mt-2 mb-3 text-center fs-5 fw-normal" style="color: #333333;">Ready to plan your next event?
                    Contact
                    us to check availability or to schedule a tour of our
                    <br class="d-none d-lg-block"> beautiful venue.
                </p>
            </div>
            <div class="row g-4 py-3">
                <!-- Contact Form -->
                <div class="col-lg-6 ">
                    <div class="contact-box bg-white rounded-1 p-4" id="contact-form">
                        <h5 class="fw-bold fs-3 text-primary mb-3">Send Us a Message</h5>

                        {{-- Success message --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Validation errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row mb-3 row-cols-1 row-cols-lg-2">
                                <div class="col">
                                    <p class="mb-2">Full Name</p>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Full Name" value="{{ old('name') }}" required>
                                </div>
                                <div class="col">
                                    <p class="mb-2">Email Address</p>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="youremail@.com" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="row mb-3 row-cols-1 row-cols-lg-2">
                                <div class="col">
                                    <p class="mb-2">Phone Number</p>
                                    <input type="tel" name="phone" class="form-control" placeholder=""
                                        value="{{ old('phone') }}" required>
                                </div>
                                <div class="col">
                                    <p class="mb-2">Event Type</p>
                                    <select class="form-select" name="event_type" required>
                                        <option selected disabled>Select Event Type</option>
                                        <option value="Wedding"
                                            {{ old('event_type') == 'Wedding' ? 'selected' : '' }}>Wedding</option>
                                        <option value="Corporate"
                                            {{ old('event_type') == 'Corporate' ? 'selected' : '' }}>Corporate</option>
                                        <option value="Birthday"
                                            {{ old('event_type') == 'Birthday' ? 'selected' : '' }}>Birthday</option>
                                        <option value="Other" {{ old('event_type') == 'Other' ? 'selected' : '' }}>
                                            Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <p class="mb-2">Message</p>
                                <textarea name="message" class="form-control" rows="4" placeholder="Tell me about your requirement" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-1 px-4 py-2">Send
                                    Inquiry</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-6">
                    <div class="contact-box bg-white rounded-1 p-4">
                        <h5 class="fw-bold fs-3 text-primary mb-3">Contact Information</h5>
                        <div class="py-2">
                            <h5 class="text-primary fw-bold"><i class="bi bi-geo-alt-fill me-3"></i>
                                Address:</h5>
                            <p class="ms-4 ps-3" style="font-size: 18px;">Pokhara, Nepal<br>Rambazar</p>
                        </div>
                        <div class="">
                            <h5 class="text-primary fw-bold"><i class="bi bi-telephone-fill me-3"></i>
                                Phone Number:</h5>
                            <p class="ms-4 ps-3" style="font-size: 18px;">+977 9123456789<br>+977 9876543210
                                <br>061-2345678 </p>
                        </div>
                        <div class="py-2 mb-1">
                            <h5 class="text-primary fw-bold"><i class="bi bi-envelope-fill me-3"></i>
                                Email:</h5>
                            <p class="ms-4 ps-3" style="font-size: 18px;">info@acebounquet.com<br>Rambazar, Pokhara
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="footer py-4 bg-dark text-white">
        <div class="container " style="color: #EBE3C7!important;">
            <div class="row pt-4 ">
                <div class="col-lg-12">
                    <div class="row ">
                        <div class="col-lg-4 py-3 text-start text-lg-center ">
                            <img src="Images/ace-logo.png" style="height: 60px; width: 80px;"
                                class="img-fluid mb-4 me-5" alt="">
                            <p class="text-start ms-lg-5" style="color: #EBE3C7;">
                                We create extraordinary events and <br> unforgettable experiences in our luxury <br>
                                venue, designed for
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
                            <p><a href="#" class="text-decoration-none p-0 "
                                    style="color: #EBE3C7!important;">Dashboard</a></p>
                            <p><a href="#" class="text-decoration-none p-0"
                                    style="color: #EBE3C7!important;">About Us</a></p>
                            <p><a href="#" class="text-decoration-none p-0"
                                    style="color: #EBE3C7!important;">Gallery</a></p>
                            <p><a href="#" class="text-decoration-none p-0"
                                    style="color: #EBE3C7!important;">Contact Us</a></p>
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
            <div class="row ">
                <div class="col-md-6 col-12 ">
                    © 2025 Golden Pokhara. All Rights Reserved.
                </div>
                <div class="col-md-6 col-12 text-start text-md-end">
                    Powered by Tuki Soft Pvt. Ltd
                </div>

            </div>
        </div>

    </section>

    <script>
        const track = document.getElementById('carouselTrack');
        const cardWidth = 430; // Width of each card + margin
        let position = 0;

        function scrollCarousel(direction) {
            const totalCards = track.children.length;
            const visibleCards = 3;
            const maxPosition = totalCards - visibleCards;

            position += direction;

            if (position > maxPosition) {
                position = 0; // Restart from beginning
            } else if (position < 0) {
                position = maxPosition; // Go to end if navigating backward
            }

            track.style.transform = `translateX(-${position * cardWidth}px)`;
        }

        // Auto-scroll every 3 seconds
        setInterval(() => scrollCarousel(1), 3000);
    </script>

    <script src="JS/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>
