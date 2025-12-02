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
    <section class="bg-golden mt-5 py-5 ">
        <div class="container  pb-3">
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
                    <div class="contact-box bg-white rounded-1 p-4">
                        <h5 class="fw-bold fs-3 text-primary mb-3">Send Us a Message</h5>

                        {{-- Success message --}}
                        @if(session('success'))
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
                                    <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}" required>
                                </div>
                                <div class="col">
                                    <p class="mb-2">Email Address</p>
                                    <input type="email" name="email" class="form-control" placeholder="youremail@.com" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="row mb-3 row-cols-1 row-cols-lg-2">
                                <div class="col">
                                    <p class="mb-2">Phone Number</p>
                                    <input type="tel" name="phone" class="form-control" placeholder="" value="{{ old('phone') }}" required>
                                </div>
                                <div class="col">
                                    <p class="mb-2">Event Type</p>
                                    <select class="form-select" name="event_type" required>
                                        <option selected disabled>Select Event Type</option>
                                        <option value="Wedding" {{ old('event_type') == 'Wedding' ? 'selected' : '' }}>Wedding</option>
                                        <option value="Corporate" {{ old('event_type') == 'Corporate' ? 'selected' : '' }}>Corporate</option>
                                        <option value="Birthday" {{ old('event_type') == 'Birthday' ? 'selected' : '' }}>Birthday</option>
                                        <option value="Other" {{ old('event_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <p class="mb-2">Message</p>
                                <textarea name="message" class="form-control" rows="4" placeholder="Tell me about your requirement" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-1 px-4 py-2">Send Inquiry</button>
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
                                <br>061-2345678
                            </p>
                        </div>
                        <div class="py-2 mb-1">
                            <h5 class="text-primary fw-bold"><i class="bi bi-envelope-fill me-3"></i>
                                Email:</h5>
                            <p class="ms-4 ps-3" style="font-size: 18px;">info@acebounquet.com<br>Rambazar, Pokhara</p>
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