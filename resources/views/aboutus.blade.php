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



    @if(isset($abouts['About us']))
    <section class="bg-golden mt-5 pt-5 pb-4">
        <div class="container py-3">
            <div class="row pt-3">
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('storage/' . $abouts['About us']->image) }}" alt="About Image" class="img-fluid rounded w-100 about-img">
                </div>
                <div class="col-lg-6">
                    <h1 class="fw-bold text-primary pb-3 mt-4" style="font-size: 36px;">
                        <span style="border-bottom: 2px solid #3A6248;">{{ $abouts['About us']->title }}</span>
                    </h1>
                    <p class="fs-5 fw-normal" style="color: #212121;">
                        {!! nl2br(e($abouts['About us']->description)) !!}
                    </p>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if(isset($abouts['OUR STORY']))
    <section class="bg-dark py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="fw-bold text-secondary pb-3 mt-4" style="font-size: 36px;">
                        <span style="border-bottom: 2px solid #CFBB8B;">{{ $abouts['OUR STORY']->title }}</span>
                    </h1>
                    <p class="fs-5 text-white fw-normal">
                        {!! nl2br(e($abouts['OUR STORY']->description)) !!}
                    </p>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('storage/' . $abouts['OUR STORY']->image) }}" alt="Story Image" class="img-fluid rounded w-100 about-img">
                </div>
            </div>
        </div>
    </section>
    @endif



    <section class="bg-golden py-5">
        <div class="container py-2">
            <h5 class="text-center fs-5 fw-semibold text-primary pb-1">WHAT WE STAND FOR</h5>
            <h2 class="fw-semibold text-primary mb-3 text-center" style="font-size: 44px;">
                OUR VALUES </h2>

            <p class="mb-3  text-center fs-5 fw-normal " style="color: #333333;">
                Our core values guide everything we do at ACE Banquet, from how we treat our clients to <br
                    class="d-none d-lg-block">
                how we prepare our spaces.
            </p>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mt-1">
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-trophy fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">EXCELLENCE</h4>
                            <p>We strive for excellence in every detail, from the food we serve to the way we set up our spaces. No
                                detail is too small when it comes to creating the perfect event.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-tree fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">SUSTAINABILITY</h4>
                            <p>We're committed to reducing our environmental impact through sustainable practices, from sourcing local
                                ingredients to minimizing waste at all our events.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-lightbulb fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">INNOVATION</h4>
                            <p>We constantly evolve our offerings, incorporating the latest trends and technologies to provide
                                innovative solutions for modern events.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-4 border rounded bg-white position-relative h-100">
                        <div class="position-absolute">
                            <i class="bi bi-cpu fs-3 text-primary"></i>
                        </div>

                        <div class=" pt-5">
                            <h4 class="fw-bold text-primary mb-2">ADVANCED TECHNOLOGY</h4>
                            <p>Our 10,000 square foot ballroom can accommodate up yo 600 guests with customizable floor plans to suit
                                any event.</p>
                        </div>
                    </div>
                </div>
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