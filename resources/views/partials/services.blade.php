<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link rel="shortcut icon" href="{{asset('img\logo-k-factory.png')}}">
	<!-- Author Meta -->
	<meta name="author" content="colorlib">
	<!-- Meta Description -->
	<meta name="description" content="">
	<!-- Meta Keyword -->
	<meta name="keywords" content="">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>K Factory Interiors</title>

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<!--
			CSS
			============================================= -->
	<link rel="stylesheet" href="{{ asset('css/linearicons.css')}}">
	<link rel="stylesheet" href="{{ asset('css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{ asset('css/bootstrap.css')}}">
	<link rel="stylesheet" href="{{ asset('css/magnific-popup.css')}}">
	<link rel="stylesheet" href="{{ asset('css/nice-select.css')}}">
	<link rel="stylesheet" href="{{ asset('css/animate.min.css')}}">
	<link rel="stylesheet" href="{{ asset('css/owl.carousel.css')}}">
	<link rel="stylesheet" href="{{ asset('css/main.css')}}">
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
	   <header id="header" id="home">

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
                            <span class="hdr-ico">
                                <i class="fa-brands fa-whatsapp"></i>
                            </span>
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
                    <a href="{{ route('welcome') }}" class="kf-logo-link">
                        <a href="{{ route('welcome') }}"
                            style="display:flex; align-items:center; text-decoration:none; gap:10px;">
                            <div
                                style="
    width:50px;
    height:50px;
    border-radius:50%;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
">
                                <img src="{{ asset('img/logo-k-factory.png') }}" alt="Logo"
                                    style="
            width:100%;
            height:100%;
            object-fit:cover;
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
                        <li  class="menu-active"><a href="{{ route('services') }}">Services</a></li>
						<li><a href="{{ route('projects') }}">Projects</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li><a href="{{ route('contact.index') }}" class="nav-cta-btn">Contact</a></li>
                    </ul>
                </nav>

            </div>
        </div>
    </header>


	<!-- start banner Area -->
	<!-- start banner Area -->
<section class="banner-area relative" id="home">
    <div class="overlay overlay-bg"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="about-content col-lg-12 text-center">
                <div class="glass-box">
                    <h1 class="project-title">Services</h1>
                    <br>

                    <p class="text-white link-nav">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span class="lnr lnr-arrow-right"></span>
                        <a href="{{ route('services') }}">Services</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End banner Area -->
	<!-- End banner Area -->

	<!-- Start service Area -->
	<section class="service-area section-gap" id="service">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 pb-50 header-text text-center">
					<h1 class="mb-10">Crafting Your Perfect Space.</h1>
					<p>
						Your space should feel like a true reflection of you. At K FACTORY INTERIOR SOLUTIONS, we take
						the stress out of interior design, delivering reliable commercial and residential interiors
						across Kerala. We're passionate about the details, using our in-house modular facility and
						expert craftsmanship to ensure a seamless, high-quality process from start to finish. We work
						tirelessly to bring your vision to life, so you can simply enjoy the results.
					</p>
				</div>
			</div>
			<div class="row">
				@foreach ($services as $service)
					<div class="col-lg-4 mb-4">
						<div class="single-service position-relative">
							<a href="{{ $service->link ?? '#' }}">
								<!--<h4>{{ $service->title }}</h4>-->
								<h4 style="word-wrap: break-word; overflow-wrap: break-word; white-space: normal; flex: 1;">
                                  {{ $service->title }}
                                </h4>
							</a>
							<p style="word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
								@if ($service->highlight)
									<strong>{{ $service->highlight }}</strong>
								@endif
								{{ $service->description }}
							</p>
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<!-- End service Area -->

	<!-- Start feature Area -->
	<section class="feature-area section-gap">

		<div class="container">
			<div class="row justify-content-center">
				<div class="callto-action-wrap col-lg-12 relative section-gap">
					<div class="content">
						<h1>
							Our Commitment to Excellence
						</h1>
						<br><br>
						<ul class="row chooselist">
							<li class="col-lg-3 col-sm-6">
								<div class="thumb-icon"><i class="fa fa-briefcase" aria-hidden="true"></i></div>
								<h3 style="color: white;">Experience</h3>
								<p>Our team is very experienced and offer a range of unique and innovative designs.</p>
							</li>
							<li class="col-lg-3 col-sm-6">
								<div class="thumb-icon"><i class="fa fa-cogs" aria-hidden="true"></i></div>
								<h3 style="color: white;">Professional</h3>
								<p>A solid project will be found, when you have our crew around. Precision will be found
									in every task.</p>
							</li>
							<li class="col-lg-3 col-sm-6">
								<div class="thumb-icon"><i class="fa fa-users" aria-hidden="true"></i></div>
								<h3 style="color: white;">Qualified Staff</h3>

								<p>We have qualified engineering consultants,who strive for excellence with each and
									every interaction.</p>
							</li>
							<li class="col-lg-3 col-sm-6">
								<div class="thumb-icon"><i class="fa fa-home" aria-hidden="true"></i></div>
								<h3 style="color: white;">Quality Work</h3>
								<p>Our top priority is quality in our work. We concentrate in building better
									communities with you.</p>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End feature Area -->

	<!-- start footer Area -->
	<footer class="footer-area section-gap">
		<div class="container">
			<div class="row">
				<div class="col-lg-5 col-md-6 col-sm-6">
					<div class="single-footer-widget">
						<h6>About Us</h6>
						<p>
							We are K Factory Interior Solutions, a team passionate about crafting interiors that
							inspire. With our own modular manufacturing facility and skilled craftsmen, we deliver high
							quality, durable, and stylish spaces. From homes to commercial projects, we partner with
							clients across Kerala to bring their vision to life crafting dreams into reality.
						</p>
						<p class="footer-text">
							Copyright &copy; 2025 <a href="http://astrasoftwaresolutions.com/" target="_blank"
								style="color: #96004B"> ASTRA SOFTWARE SOLUTIONS </a>| All rights reserved</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-6 col-sm-6">
					<div class="single-footer-widget">
						<h3 class="footer-lwf-title">Quick Links</h3>
						<br>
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
				<div class="col-lg-2 col-md-12 col-sm-12">
					<div class="single-footer-widget">
						<h6>Contact</h6>
						<div class="d-flex flex-column gap-2 mt-2">
							<a href="tel:+919895933476" class="d-flex align-items-center gap-2"
								style="color:#f8f8f8; text-decoration:none;">
								<i class="fa fa-phone" style="font-size:18px;"></i>
								+91 98959 33476
							</a>
							<a href="https://wa.me/919061701937" target="_blank" class="d-flex align-items-center gap-2"
								style="color:#25D366; text-decoration:none;">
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

	<script src="{{ asset('js/vendor/jquery-2.2.4.min.js')}}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
		integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
		crossorigin="anonymous"></script>
	<script src="{{ asset('js/vendor/bootstrap.min.js')}}"></script>
	<script type="text/javascript"
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
	<script src="{{ asset('js/easing.min.js')}}"></script>
	<script src="{{ asset('js/hoverIntent.js')}}"></script>
	<script src="{{ asset('js/superfish.min.js')}}"></script>
	<script src="{{ asset('js/jquery.ajaxchimp.min.js')}}"></script>
	<script src="{{ asset('js/jquery.magnific-popup.min.js')}}"></script>
	<script src="{{ asset('js/owl.carousel.min.js')}}"></script>
	<script src="{{ asset('js/jquery.nice-select.min.js')}}"></script>
	<script src="{{ asset('js/mail-script.js')}}"></script>
	<script src="{{ asset('js/main.js')}}"></script>
</body>

</html>