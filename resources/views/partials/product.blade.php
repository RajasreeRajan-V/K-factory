<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="{{ asset('img/logo-k-factory.png') }}">
    <meta name="author" content="colorlib">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta charset="UTF-8">
    <title>K Factory Interiors</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/linearicons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    <style>
        /* ─── Scrollbar hide ─── */
        p[style*="overflow-y:auto"]::-webkit-scrollbar {
            display: none;
        }

        /* Gallery row */
        #gallery-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start; /* don't force all cards to equal height */
        }

        .gallery-item {
            display: flex;
            align-items: flex-start; /* card hugs its own content height */
            margin-bottom: 30px;
        }

        /* Card fills its column */
        .kf-gallery-card {
            width: 100%;
            display: flex;
            flex-direction: column;
            border-radius: 14px;
            overflow: hidden;
            border: 2.5px solid #96004B;
            background: #1a1a1a; /* fallback color instead of pure black */
            height: fit-content;   /* never stretch taller than its own content */
        }

        /* ---------- Images ---------- */
        .kf-card-img {
            position: relative;
            width: 100%;
            height: 260px;
            overflow: hidden;
            flex-shrink: 0;
            background: #1a1a1a;
        }

        .kf-card-img img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        /* ---------- Videos ---------- */
        .reel-col-wrap {
            display: flex;
            justify-content: center;
            align-items: flex-start; /* don't stretch this column */
        }

        .kf-reel-card {
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
            height: fit-content;     /* card hugs its own content only */
            align-self: flex-start;  /* never stretch to row height */
        }

        .kf-screen {
            position: relative;
            width: 100%;
            aspect-ratio: 9 / 16;   /* true reel proportions */
            overflow: hidden;
            background: #000;
        }

        .kf-screen video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;     /* fills the reel frame, crops excess like Instagram/YouTube Shorts */
            object-position: center;
            display: block;
        }

        .kf-reel-caption {
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            font-size: 13px;
        }

        /* Image overlay */
        .kf-img-frame {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0);
            transition: 0.3s ease;
        }

        /* Show dark overlay on hover */
        .kf-gallery-card:hover .kf-img-frame {
            background: rgba(60, 0, 20, 0.55);
        }

        /* Image title */
        .kf-img-frame h3 {
            color: #ffffff !important;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            padding: 0 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
        }

        /* Show title on hover */
        .kf-gallery-card:hover .kf-img-frame h3 {
            opacity: 1;
        }

        /* Video title */
        .kf-reel-caption {
            background: #111;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            padding: 12px;
            min-height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ---------- Filter buttons ---------- */
        .kf-filter-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .kf-filter-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 2px solid #96004B;
            background: transparent;
            color: #96004B;
            padding: 10px 26px;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .kf-filter-btn i {
            font-size: 14px;
        }

        .kf-filter-btn:hover,
        .kf-filter-btn.active {
            background: #96004B;
            color: #ffffff;
        }

        /* Mobile responsiveness for filter buttons */
        @media (max-width: 576px) {
            .kf-filter-wrap {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                gap: 10px;
                padding: 4px 6px 10px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }

            .kf-filter-wrap::-webkit-scrollbar {
                display: none;
            }

            .kf-filter-btn {
                flex: 0 0 auto;
                padding: 8px 18px;
                font-size: 13px;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .kf-filter-btn {
                padding: 9px 20px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <div id="preloader">
        <div class="preloader-inner">
            <div class="preloader-ring"></div>
            <div class="preloader-ring ring-2"></div>
            <div class="preloader-dot"></div>
        </div>
    </div>

    <div class="section-underline"></div>

    {{-- ===== HEADER ===== --}}
    <header id="header">

        {{-- TOP INFO BAR --}}
        <div class="header-top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-sm-6 col-4 header-top-left no-padding"
                        style="display:flex; align-items:center; gap:20px;">
                        <a href="tel:+919061701937" class="hdr-contact">
                            <span class="hdr-ico"><i class="fas fa-phone-alt"></i></span>
                            <span>+91 906 170 1937</span>
                        </a>
                        <a href="https://wa.me/919061701937" target="_blank" class="hdr-contact hdr-wa">
                            <span class="hdr-ico"><i class="fa-brands fa-whatsapp"></i></span>
                            <span>+91 90617 01937</span>
                        </a>
                    </div>
                    <div class="col-lg-6 col-sm-6 col-8 header-top-right no-padding">
                        <ul>
                            <li>
                                <a href="https://wa.me/919061701937" target="_blank" class="hdr-social"
                                    aria-label="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://m.facebook.com/61552164827845/" class="hdr-social facebook"
                                    aria-label="Facebook">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/kfactory_interiors?utm_source=qr&igsh=c3QxcW5mNGV6N2k0"
                                    class="hdr-social" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN NAVBAR --}}
        <div class="container main-menu">
            <div class="row align-items-center justify-content-between d-flex">
                <div id="logo">
                    <a href="{{ route('welcome') }}"
   style="display:flex; align-items:center; text-decoration:none; gap:10px;">
    <div style="
        height:52px;
        width:52px;
        display:flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
    ">
        <img src="{{ asset('img/logo-k-factory.png') }}" alt="K Factory Logo"
             style="
                height:100%;
                width:100%;
                object-fit:contain;
             ">
    </div>
    <div>
        <div class="kf-logo-name">
            <span class="kf-k">K</span><span class="kf-rest"> Factory</span>
        </div>
        <p class="kf-logo-sub">Commercial &amp; Residential Interiors</p>
    </div>
</a>
                </div>

                <nav id="nav-menu-container">
                    <ul class="nav-menu">
                        <li><a href="{{ route('welcome') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li class="menu-active"><a href="{{ route('projects') }}">Projects</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('contact.index') }}" class="nav-cta-btn">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    {{-- ===== END HEADER ===== --}}

    <section class="banner-area relative" id="home">
        <div class="overlay overlay-bg"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="row d-flex align-items-center justify-content-center">
                <div class="about-content col-lg-12 text-center">
                    <div class="glass-box">
                        <h1 class="project-title">Projects</h1>
                        <br>

                        <p class="text-white link-nav">
                            <a href="{{ route('welcome') }}">Home</a>
                            <span class="lnr lnr-arrow-right"></span>
                            <a href="{{ route('projects') }}">Project</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Start gallery Area -->
    <br>
    <section class="gallery-area pb-120">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-12 pb-40 header-text text-center">
                    <h1 class="pb-10">Explore Our Featured Projects</h1>
                    <p>Discover the creativity, innovation, and craftsmanship behind our work.</p>
                </div>
            </div>

            {{-- Filter Buttons --}}
            <div class="row d-flex justify-content-center mb-4">
                <div class="col-md-12 text-center">
                    <div class="kf-filter-wrap">
                        <button class="kf-filter-btn active" data-filter="all">
                            <i class="fas fa-th"></i> <span>All</span>
                        </button>
                        <button class="kf-filter-btn" data-filter="image">
                            <i class="fas fa-image"></i> <span>Images</span>
                        </button>
                        <button class="kf-filter-btn" data-filter="video">
                            <i class="fas fa-video"></i> <span>Videos</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row" id="gallery-grid">
                @if ($products->count() > 0)

                    {{-- ===== IMAGE ITEMS ===== --}}
                    @foreach ($products->where('video', null) as $product)
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 mb-4 gallery-item"
                            data-type="image">

                            <div class="kf-gallery-card">
                                <div class="kf-card-img">
                                    @if ($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->title }}"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('img/placeholder.jpg') }}';">
                                    @else
                                        <img src="{{ asset('img/placeholder.jpg') }}"
                                             alt="{{ $product->title }}"
                                             loading="lazy">
                                    @endif

                                    <div class="kf-img-frame">
                                        <h3>{{ $product->title }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- ===== FORCE NEW ROW BETWEEN IMAGES AND VIDEOS ===== --}}
                    @if ($products->where('video', '!=', null)->count() > 0)
                        <div class="w-100"></div>
                    @endif

                    {{-- ===== VIDEO ITEMS ===== --}}
                    @foreach ($products->where('video', '!=', null) as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 reel-col-wrap mb-4 gallery-item"
                            data-type="video">

                            <div class="kf-gallery-card kf-reel-card">
                                <div class="kf-screen">
                                    <video controls
                                           controlsList="nodownload nofullscreen"
                                           preload="metadata"
                                           playsinline
                                           oncontextmenu="return false;">
                                        <source src="{{ asset('storage/' . $product->video) }}"
                                                type="video/mp4">
                                    </video>
                                </div>

                                <div class="kf-reel-caption">
                                    {{ $product->title }}
                                </div>
                            </div>
                        </div>
                    @endforeach

                @else
                    <div class="col-12 text-center py-5">
                        <p style="font-size:18px; color:#888;">No projects available yet. Please check back soon.</p>
                    </div>
                @endif
            </div>

            {{-- No results message --}}
            <div class="row" id="kf-no-results" style="display:none;">
                <div class="col-12 text-center py-5">
                    <p style="font-size:18px; color:#888;">No items found.</p>
                </div>
            </div>

        </div>
    </section>
    <!-- End gallery Area -->



    <!-- Start footer Area -->
    <footer class="footer-area section-gap" style=" padding:60px 0;">
        <div class="container">
            <div class="row">
                <!-- About Us -->
                <div class="col-lg-5 col-md-6 col-sm-12 mb-4">
                    <div class="footer-logo mb-3">
                        <img src="{{ asset('img/logo-k-factory.png') }}" alt="K Factory Interior Solutions"
                            style="max-height: 120px; width: auto;">
                    </div>
                    <div class="single-footer-widget">
                        <h6>About Us</h6>
                        <p>
                            We are K Factory Interior Solutions, a team passionate about crafting interiors that
                            inspire.
                            With our own modular manufacturing facility and skilled craftsmen, we deliver high-quality,
                            durable, and stylish spaces. From homes to commercial projects, we partner with clients
                            across Kerala to bring their vision to life crafting dreams into reality.
                        </p>
                        <p class="footer-text" style="margin-top:15px;">
                            Copyright &copy; 2025
                            <a href="http://astrasoftwaresolutions.com/" target="_blank"
                                style="color: #96004B;">ASTRA
                                SOFTWARE SOLUTIONS</a> | All rights reserved
                        </p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-5 col-md-6 col-sm-12 mb-4">
                    <div class="single-footer-widget">
                        <h6>Quick Links</h6>
                        <ul class="quick-links-list list-unstyled" style="padding-left:0; margin-top:15px;">
                            <li><a href="{{ route('welcome') }}" style="color: #96004B;">
                                    <i class="fas fa-home" style="margin-right: 12px;"></i>Home
                                </a></li>
                            <li><a href="{{ route('about') }}" style="color: #96004B;">
                                    <i class="fas fa-info-circle" style="margin-right: 12px;"></i>About Company
                                </a></li>
                            <li><a href="{{ route('services') }}" style="color: #96004B;">
                                    <i class="fas fa-tools" style="margin-right: 12px;"></i>Our Services
                                </a></li>
                            <li><a href="{{ route('gallery') }}" style="color: #96004B;">
                                    <i class="fas fa-images" style="margin-right: 12px;"></i>Projects
                                </a></li>
                            <li><a href="{{ route('contact.index') }}" style="color: #96004B;">
                                    <i class="fas fa-envelope" style="margin-right: 12px;"></i>Contact Us
                                </a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact / Social -->
                <div class="col-lg-2 col-md-12 col-sm-12">
                    <div class="single-footer-widget">
                        <h6>Contact</h6>
                        <div class="d-flex flex-column gap-2 mt-2">
                            <a href="tel:+919895933476" class="d-flex align-items-center gap-2"
                                style="color:#f8f8f8; text-decoration:none;">
                                <i class="fa fa-phone" style="font-size:18px;"></i>
                                +91 98959 33476
                            </a>
                            <a href="https://wa.me/919061701937" target="_blank"
                                class="d-flex align-items-center gap-2" style="color:#25D366; text-decoration:none;">
                                <i class="fa fa-whatsapp" style="font-size:18px;"></i>
                                +91 90617 01937
                            </a>
                            <div class="d-flex gap-2 mt-2">
                                <a href="https://m.facebook.com/61552164827845/" target="_blank">
                                    <i class="fa fa-facebook" style="font-size:18px; color:#3b5998;"></i>
                                </a>
                                <a href="https://www.instagram.com/k_factory_2022" target="_blank"
                                    style="margin-left:12px;">
                                    <i class="fa fa-instagram" style="font-size:18px; color:#E1306C;"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- End footer Area -->

    <!-- Scripts -->
    <script src="{{ asset('js/vendor/jquery-2.2.4.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="{{ asset('js/vendor/bootstrap.min.js') }}"></script>
    <script type="text/javascript"
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
    <script src="{{ asset('js/easing.min.js') }}"></script>
    <script src="{{ asset('js/hoverIntent.js') }}"></script>
    <script src="{{ asset('js/superfish.min.js') }}"></script>
    <script src="{{ asset('js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('js/mail-script.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // Gallery filter
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.kf-filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');
            const noResults = document.getElementById('kf-no-results');

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');
                    let visibleCount = 0;

                    galleryItems.forEach(function(item) {
                        const type = item.getAttribute('data-type');
                        if (filter === 'all' || type === filter) {
                            item.style.display = '';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    noResults.style.display = visibleCount === 0 ? 'flex' : 'none';
                });
            });
        });
    </script>
</body>

</html>