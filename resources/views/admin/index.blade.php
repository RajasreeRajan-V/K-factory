<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>K-Factory | Dashboard</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">

  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">

  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">

  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">

  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="shortcut icon" href="img\logo-k-factory.png">
  <meta name="author" content="colorlib">
  <meta name="description" content="">
  <meta name="keywords" content="">
  <meta charset="UTF-8">
  <title>K Factory Interiors</title>
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/linearicons.css">
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/nice-select.css">
  <link rel="stylesheet" href="css/animate.min.css">
  <link rel="stylesheet" href="css/owl.carousel.css">
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <script src="plugins/jquery/jquery.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script>
    $(document).ready(function () {
      $(".banner-carousel").owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 4000,
        animateOut: 'fadeOut',
        dots: true
      });
    });
  </script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
     <nav class="main-header navbar navbar-expand navbar-dark navbar-light">
          <!-- Left navbar links -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
              <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
              <a href="{{ route('admin.contactUs.index') }}" class="nav-link">Contact</a>
            </li>
          </ul>
        
          <!-- Right navbar links -->
          <ul class="navbar-nav ml-auto">
            <!-- Logout Button -->
            <li class="nav-item">
             <a href="{{ route('logout') }}"
           style="background: linear-gradient(to right, #96004B, #c6b069);
                  color: #fff;
                  font-weight: 600;
                  padding: 8px 12px;
                  border-radius: 8px;
                  text-decoration: none;
                  display: inline-block;">
           <i class="fas fa-sign-out-alt" style="margin-right: 5px;"></i> Logout
        </a>
            </li>
          </ul>
        </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex flex-column align-items-center text-center">
        <div class="image">
          <img src="img/logo-k-factory.png" class="img-circle elevation-2" alt="User Image" style="width: 50px;">
        </div>
        <span class="brand-text font-weight-light" style="font-size: 1.2rem;">
          <span style="color:gold;">K</span><span style="color:#fff;"> Factory</span>
        </span>
      </a>



      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex justify-content-center">
          <div class="info">
            <a href="#" style="background: linear-gradient(to right, #96004B, #c6b069);
                  color: #fff;
                  font-weight: 600;
                  padding: 8px 12px;
                  border-radius: 8px;
                  text-decoration: none;
                  display: inline-block;">
              ADMIN PANEL
            </a>
          </div>
        </div>


        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item">
              <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <p>Home</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.about-us.index') }}" class="nav-link">
                <p>About Us</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.gallery.index') }}" class="nav-link">
                <p>
                  Gallery
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.services.index') }}" class="nav-link">
                <p>
                  Services
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.feature.index') }}" class="nav-link">
                <p>
                  Features
                </p>
              </a>
            </li>
              <li class="nav-item">
              <a href="{{ route('admin.products.index') }}" class="nav-link">
                <p>
                  Projects
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.ads.index') }}" class="nav-link">
                <p>
                  Advertisement
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.contactUs.index') }}" class="nav-link">
                <p>
                  Contact Us
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('logout') }}" class="nav-link">
                <p>
                  Log Out
                </p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->

      <!-- /.content-header -->

      <!-- Main content -->
      {{--
      =======================================================================================================================
      --}}
      <header id="header" id="home">
        <div class="header-top">
          <div class="container">
            <div class="row">
              <div class="col-lg-6 col-sm-6 col-4 header-top-left no-padding"
                style="display:flex; align-items:center; gap:20px;">

                <a href="tel:+919895933476"
                  style="text-decoration:none; color:#f5efef; font-family:'Poppins', sans-serif;">
                  📞 +91 98959 33476
                </a>

                <a href="https://wa.me/919061701937" target="_blank"
                  style="display:flex; align-items:center; gap:8px; text-decoration:none; color:#25D366; font-family:'Poppins', sans-serif;">
                  <i class="fab fa-whatsapp" style="font-size:20px;"></i>
                  <span>+91 90617 01937</span>
                </a>

              </div>

              <div class="col-lg-6 col-sm-6 col-8 header-top-right no-padding">
                <ul>
                  <li><a href="https://m.facebook.com/61552164827845/"><i class="fa fa-facebook"></i></a></li>
                  <li><a href="https://www.instagram.com/k_factory_2022?igsh=MTZheDltdjZzN2x5cQ=="><i
                        class="fab fa-instagram"></i></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="container main-menu">
          <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
              <a href="{{ route('admin.dashboard') }}"
                style="display:flex; align-items:center; text-decoration:none; gap:10px;">
                <img src="img/logo-k-factory.png" alt="Logo" title="Logo" width="50" height="50"
                  style="border-radius:50%; box-shadow:0 2px 6px rgba(0,0,0,0.3);" />

                <div>
                  <h2
                    style="margin:0; font-size:18px; font-weight:500; font-family: 'Poppins', sans-serif; letter-spacing:1px; text-shadow: 1px 1px 3px black;">
                    <span style="color:gold;">K</span><span style="color:#fff;"> Factory</span>
                  </h2>
                  <p
                    style="margin:0; font-size:12px; color:#ddd; font-family: 'Roboto', sans-serif; letter-spacing:0.5px;">
                    Commercial & Residential Interior Solutions
                  </p>
                </div>
              </a>


            </div>
            <nav id="nav-menu-container">
              <ul class="nav-menu">
                <li class="menu-active"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li><a href="{{ route('admin.about-us.index') }}">About Us</a></li>
                <li><a href="{{ route('admin.services.index') }}">Services</a></li>
                <li><a href="{{ route('admin.gallery.index') }}">Gallery</a></li>
                <li><a href="{{ route('admin.contactUs.index') }}">Contact</a></li>
              </ul>
            </nav><!-- #nav-menu-container -->
          </div>
        </div>
      </header><!-- #header -->

      <section class="banner-area relative" id="home" style="height:100vh; min-height:400px;">
        <div class="overlay overlay-bg" style="height:100vh; position:absolute; width:100%; top:0; left:0;"></div>
        <div class="container" style="height:100vh;">

        </div>
      </section>
      <!-- End banner Area -->

      <!-- start footer Area -->
      <footer class="footer-area section-gap">
        <div class="container">
          <div class="row">
            <div class="col-lg-5 col-md-6 col-sm-6">
              <div class="single-footer-widget">
                <h6>About Us</h6>
                <p>
                  We are K Factory Interior Solutions, a team passionate about crafting interiors that inspire. With our
                  own modular manufacturing facility and skilled craftsmen, we deliver high quality, durable, and
                  stylish spaces. From homes to commercial projects, we partner with clients across Kerala to bring
                  their vision to life crafting dreams into reality.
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
                <ul class="quick-links-list">
                  <li>
                    <a href="{{ route('admin.dashboard') }}" style="color: #96004B;">
                      <i class="fas fa-home" style="margin-right: 12px;"></i>Home
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('admin.about-us.index') }}" style="color: #96004B;">
                      <i class="fas fa-info-circle" style="margin-right: 12px;"></i>About Company
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('admin.services.index') }}" style="color: #96004B;">
                      <i class="fas fa-tools" style="margin-right: 12px;"></i>Our Services
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('admin.gallery.index') }}" style="color: #96004B;">
                      <i class="fas fa-images" style="margin-right: 12px;"></i>Projects
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('admin.contactUs.index') }}" style="color: #96004B;">
                      <i class="fas fa-envelope" style="margin-right: 12px;"></i>Contact Us
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-6">
              <div class="footer-social d-flex flex-row align-items-center" style="gap:18px;">

                <a href="tel:+919895933476"
                  style="display:flex; align-items:center; gap:4px; text-decoration:none; color:#333;">
                  <i class="fa fa-phone" style="font-size:18px;color:#333;"></i>
                  <span style="font-family:'Poppins',sans-serif;color:#333;">+91 98959 33476</span>
                </a>

                <a href="https://wa.me/919061701937"
                  style="display:flex; align-items:center; gap:4px; text-decoration:none; color:#25D366;">
                  <i class="fa fa-whatsapp" style="font-size:18px;color:#25D366;"></i>
                  <span style="font-family:'Poppins',sans-serif;color:#25D366;">+91 90617 01937</span>
                </a>

                <a href="https://m.facebook.com/61552164827845/" style="margin-left:3px; color:#3b5998;">
                  <i class="fa fa-facebook" style="font-size:18px;color:#3b5998;"></i>
                </a>

                <a href="https://www.instagram.com/k_factory_2022?igsh=MTZheDltdjZzN2x5cQ=="
                  style="margin-left:3px; color:#E1306C;">
                  <i class="fa fa-instagram" style="font-size:18px;color:#E1306C;"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </footer>
      <!-- End footer Area -->

      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
      <script src="js/vendor/bootstrap.min.js"></script>
      <script type="text/javascript"
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
      <script src="js/easing.min.js"></script>
      <script src="js/hoverIntent.js"></script>
      <script src="js/superfish.min.js"></script>
      <script src="js/jquery.ajaxchimp.min.js"></script>
      <script src="js/jquery.magnific-popup.min.js"></script>
      {{--
      <script src="js/owl.carousel.min.js"></script> --}}
      <script src="js/jquery.nice-select.min.js"></script>
      <script src="js/mail-script.js"></script>
      <script src="js/main.js"></script>


      {{--
      ========================================================================================================================
      --}}
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <p class="footer-text">
        Copyright &copy; 2025 <a href="http://astrasoftwaresolutions.com/" target="_blank" style="color: #96004B"> ASTRA
          SOFTWARE SOLUTIONS </a>| All rights reserved</p>

  </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <!-- jQuery UI 1.11.4 -->
  <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- ChartJS -->
  <script src="plugins/chart.js/Chart.min.js"></script>
  <!-- Sparkline -->
  <script src="plugins/sparklines/sparkline.js"></script>
  <!-- JQVMap -->
  <script src="plugins/jqvmap/jquery.vmap.min.js"></script>
  <script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <!-- jQuery Knob Chart -->
  <script src="plugins/jquery-knob/jquery.knob.min.js"></script>
  <!-- daterangepicker -->
  <script src="plugins/moment/moment.min.js"></script>
  <script src="plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Summernote -->
  <script src="plugins/summernote/summernote-bs4.min.js"></script>
  <!-- overlayScrollbars -->
  <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <!-- AdminLTE App -->
  <script src="dist/js/adminlte.js"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <script src="dist/js/pages/dashboard.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="dist/js/demo.js"></script>

</body>

</html>