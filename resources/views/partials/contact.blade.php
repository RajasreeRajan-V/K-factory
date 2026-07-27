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
	<link rel="stylesheet" href="{{asset('css/linearicons.css')}}">
	<link rel="stylesheet" href="{{asset('css/font-awesome.min.css')}}">
	<link rel="stylesheet" href="{{asset('css/bootstrap.css')}}">
	<link rel="stylesheet" href="{{asset('css/magnific-popup.css')}}">
	<link rel="stylesheet" href="{{asset('css/nice-select.css')}}">
	<link rel="stylesheet" href="{{asset('css/animate.min.css')}}">
	<link rel="stylesheet" href="{{asset('css/owl.carousel.css')}}">
	<link rel="stylesheet" href="{{asset('css/main.css')}}">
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
                        <li><a href="{{ route('services') }}">Services</a></li>
						 <li><a href="{{ route('projects') }}">Projects</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                        <li  class="menu-active"><a href="{{ route('contact.index') }}" class="nav-cta-btn">Contact</a></li>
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
                    <h1 class="project-title">Contact Us</h1>
                    <br>

                    <p class="text-white link-nav">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span class="lnr lnr-arrow-right"></span>
                        <a href="{{ route('contact.index') }}">Contact Us</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End banner Area -->
	<!-- End banner Area -->

	<!-- Start contact-page Area -->
	<section class="contact-page-area section-gap">
		<div class="container">
			<!-- Row 1: Map + Form -->
			<div class="row mb-5">
				<!-- Map -->
				<div class="col-lg-6">
					<div class="map-wrap" style="width:100%; height: 445px;">
						<iframe
							src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3897.833049120299!2d75.10669401080932!3d12.327021528631596!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba47d2b08c15813%3A0xbbdaffe99ab875d0!2sK%20FACTORY%20INTERIOR%20SOLUTIONS!5e0!3m2!1sen!2sin!4v1758866206397!5m2!1sen!2sin"
							width="100%" height="445" style="border:0;" allowfullscreen loading="lazy"
							referrerpolicy="no-referrer-when-downgrade">
						</iframe>
					</div>
				</div>

				<!-- Contact Form -->
				<div class="col-lg-6">
					@if(session('success'))
						<div class="alert alert-success alert-dismissible fade show text-center shadow-sm position-relative"
							role="alert" style="font-weight:500; font-size:15px; border-radius:8px;">
							<i class="fas fa-check-circle me-2"></i> {{ session('success') }}
							<button type="button" class="position-absolute top-0 end-0 btn p-1" data-dismiss="alert"
								aria-label="Close"
								style="background:none; border:none; font-size:20px; line-height:1; color:#155724;">
								&times;
							</button>
						</div>
					@endif
					<form action="{{ route('contact.store') }}" method="POST" class="form-area" id="myForm">
						@csrf
						<div class="row">
							<div class="col-lg-12 form-group">
								<input name="name" placeholder="Enter your name" class="common-input mb-20 form-control"
									required type="text">
								<input name="email" placeholder="Enter email address"
									class="common-input mb-20 form-control" required type="email">
								<input name="subject" placeholder="Enter your subject"
									class="common-input mb-20 form-control" required type="text">
								<textarea class="common-textarea form-control" name="message" placeholder="Message"
									required></textarea>
							</div>
							<div class="col-lg-12">
								<button type="submit" class="genric-btn primary circle w-100 mt-3">Send Message</button>
							</div>
						</div>
					</form>
				</div>
			</div>

			<!-- Row 2: Image + Address -->
			<div class="row">
				<!-- Image -->
				<div class="col-lg-8">
					<img src="{{asset('img/kfacory-contact.jpeg')}}" class="img-fluid"
						style="width:100%; height:445px; object-fit:cover;">
				</div>

				<!-- Address & Social -->
				<div class="col-lg-4 d-flex flex-column address-wrap">
					<div class="single-contact-address d-flex flex-row">
						<div class="icon"><span class="lnr lnr-home"></span></div>
						<div class="contact-details">
							<h5>K FACTORY INTERIOR SOLUTIONS</h5>
							<p>Kanhangad, Kerala 671531</p>
						</div>
					</div>

					<div class="single-contact-address d-flex flex-row">
						<div class="icon"><span class="lnr lnr-phone-handset"></span></div>
						<div class="contact-details">
							<h5>9895933476</h5>
							<p>Mon to Sat 9am – 6pm</p>
						</div>
					</div>

					<div class="single-contact-address d-flex flex-row">
						<div class="icon"><i class="fa fa-facebook"></i></div>
						<div class="contact-details">
							<h5><a href="https://m.facebook.com/61552164827845/" target="_blank">Facebook</a></h5>
							<p>Follow us for updates</p>
						</div>
					</div>

					<div class="single-contact-address d-flex flex-row">
						<div class="icon"><i class="fa fa-instagram"></i></div>
						<div class="contact-details">
							<h5><a href="https://www.instagram.com/k_factory_2022?igsh=MTZheDltdjZzN2x5cQ=="
									target="_blank">Instagram</a></h5>
							<p>See our latest designs</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- End contact-page Area -->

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

	<script src="{{asset('js/vendor/jquery-2.2.4.min.js')}}"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
		integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
		crossorigin="anonymous"></script>
	<script src="{{asset('js/vendor/bootstrap.min.js')}}"></script>
	<script type="text/javascript"
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
	<script src="{{asset('js/easing.min.js')}}"></script>
	<script src="{{asset('js/hoverIntent.js')}}"></script>
	<script src="{{asset('js/superfish.min.js')}}"></script>
	<script src="{{asset('js/jquery.ajaxchimp.min.js')}}"></script>
	<script src="{{asset('js/jquery.magnific-popup.min.js')}}"></script>
	<script src="{{asset('js/owl.carousel.min.js')}}"></script>
	<script src="{{asset('js/jquery.nice-select.min.js')}}"></script>
	{{--
	<script src="{{asset('js/mail-script.js')}}"></script> --}}
	<script src="{{asset('js/main.js')}}"></script>
</body>

</html>