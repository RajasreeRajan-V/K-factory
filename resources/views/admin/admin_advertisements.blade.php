<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>K-Factory | Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="shortcut icon" href="img\kfactory-logo.png">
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
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ route('admin.ads.index') }}" class="nav-link">Advertisement</a>
    </li>
  </ul>

  <!-- SEARCH FORM -->
  <form class="form-inline ml-3" method="GET" action="{{ route('admin.ads.index') }}">
    <div class="input-group input-group-sm">
      <input id="searchInput" class="form-control form-control-navbar" type="search" name="search"
             value="{{ request('search') }}" placeholder="Search" aria-label="Search">
      <div class="input-group-append">
        <button class="btn btn-navbar" type="submit">
          <i class="fas fa-search"></i>
        </button>
      </div>
    </div>
  </form>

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
<!-- /.navbar -->


    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex flex-column align-items-center text-center">
        <div class="image">
          <img src="img/kfactory-logo.png" class="img-circle elevation-2" alt="User Image" style="width: 50px;">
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


      <div style="text-align: right; margin: 0px 10px 10px 10px; gap:10px;">
        <a href="#" class="primary-btn header-btn text-uppercase mt-10" style="color: #c6b069;" data-bs-toggle="modal"
          data-bs-target="#createModal">+ Create Ads</a>
      </div>
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center shadow-sm position-relative" role="alert"
          style="font-weight:500; font-size:15px; border-radius:8px;">
          <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
          <button type="button" class="position-absolute top-0 end-0 btn p-1" data-bs-dismiss="alert" aria-label="Close"
            style="background:none; border:none; font-size:20px; line-height:1; color:#155724;">
            &times;
          </button>
        </div>
      @endif
      <!-- Create Modal -->
      <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="createModalLabel">Create Ads</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                  class="lnr lnr-cross"></span>
              </button>
            </div>
            <div class="modal-body">
              <form id="aboutFormCreate" action="{{ route('admin.ads.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="form-group mb-3">
                  <label for="taglineCreate">First Tagline</label>
                  <input type="text" id="tagline" name="tagline" class="form-control"
                    placeholder="Write First Tagline...">
                </div>
                <div class="form-group mb-3">
                  <label for="taglineCreate">Second Tagline</label>
                  <input type="text" id="tagline" name="tagline1" class="form-control"
                    placeholder="Write Second Tagline...">
                </div>
                <div class="form-group mb-3">
                  <label for="titleCreate">Main Title</label>
                  <input type="text" id="title" name="title" class="form-control"
                    placeholder="Write Main Title...">
                </div>
                <div class="form-group mb-3">
                  <label for="descCreate">Image</label>
                  <input type="file" id="background_image" name="background_image" class="form-control" rows="3" required>
                </div>
                <div class="form-group mb-3">
                  <label for="desc">Description</label>
                  <textarea id="desc" name="desc" class="form-control" rows="6"
                    placeholder="Write Description here..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Info</button>
              </form>
            </div>
          </div>
        </div>
      </div>


      <!-- Start about-video Area -->
      <!-- Start blog Area -->
      <section class="blog-area section-gap">
        <div class="container">
          <div class="row d-flex justify-content-center">
            <div class="menu-content pb-60 col-lg-9">
              <div class="title text-center">
                <h1 class="mb-10">See Your Vision Come to Life</h1>
                <p>Explore our diverse portfolio of projects to see how we blend precision manufacturing and expert
                  installation to bring exceptional designs to life.</p>
              </div>
            </div>
          </div>

          <!-- Carousel -->
          <div class="row">
            <div class="active-blog-carusel">
              @foreach($ads as $ad)
                <div class="single-blog-post item">
                  <div class="thumb">
                    <img class="img-fluid" src="{{ asset('storage/' . $ad->background_image) }}" alt=""
                      style="height:200px; width:auto; object-fit:cover;">
                  </div>
                  <div class="details">
                    <div class="tags">
                      <ul>
                        <li><a href="#">{{ $ad->tagline ?? 'General' }}</a></li>
                        <li><a href="#">{{ $ad->tagline1 ?? 'Advertisement' }}</a></li>
                      </ul>
                    </div>
                    <a href="#">
                      <h4 class="title"
                          style="white-space:normal; overflow-wrap:break-word; word-wrap:break-word; word-break:break-word; margin-bottom:10px;">
                          {{ $ad->title }}
                      </h4>
                    </a>
                    <p style="font-size:15px; line-height:1.6; color:#444; white-space:normal; overflow-wrap:break-word; word-wrap:break-word; word-break:break-word; text-align:justify;">
                        {{ $ad->desc }}
                    </p>
                    <h6 class="date">Crafted by K Factory</h6>

                    <!-- Buttons (Edit + Delete) -->
                    <div class="d-flex justify-content-center mt-3">
                      <!-- Edit Button (BS4: mr-2) -->
                      <button type="button" class="btn btn-secondary mr-2" data-bs-toggle="modal"
                        data-bs-target="#editAdModal{{ $ad->id }}">
                        Edit
                      </button>

                      <!-- Delete Form -->
                      <form action="{{ route('admin.ads.destroy', $ad->id) }}" method="POST" class="deleteContactForm">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </form>
                    </div>

                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <!-- ================== All Modals (outside carousel) ================== -->
      @foreach($ads as $ad)
        <div class="modal fade" id="editAdModal{{ $ad->id }}" tabindex="-1"
          aria-labelledby="editAdModalLabel{{ $ad->id }}" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

              <!-- Modal Header -->
              <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editAdModalLabel{{ $ad->id }}">
                  Edit Ad: {{ $ad->title }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                  <span class="lnr lnr-cross"></span>
                </button>
              </div>

              <!-- Modal Body -->
              <div class="modal-body">
                <form action="{{ route('admin.ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data"
                  id="adFormEdit{{ $ad->id }}">
                  @csrf
                  @method('PUT')

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="taglineEdit{{ $ad->id }}" class="form-label">First Tagline</label>
                      <input type="text" name="tagline" id="taglineEdit{{ $ad->id }}" class="form-control"
                        value="{{ $ad->tagline }}">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="tagline1Edit{{ $ad->id }}" class="form-label">Second Tagline</label>
                      <input type="text" name="tagline1" id="tagline1Edit{{ $ad->id }}" class="form-control"
                        value="{{ $ad->tagline1 }}">
                    </div>

                    <div class="col-12 mb-3">
                      <label for="titleEdit{{ $ad->id }}" class="form-label">Main Title</label>
                      <input type="text" name="title" id="titleEdit{{ $ad->id }}" class="form-control"
                        value="{{ $ad->title }}">
                    </div>

                    <div class="col-12 mb-3">
                      <label for="imageEdit{{ $ad->id }}" class="form-label">Background Image</label>
                      <input type="file" name="background_image" id="imageEdit{{ $ad->id }}" class="form-control" required>
                      @if($ad->background_image)
                        <div class="mt-2">
                          <label class="form-label">Current Image:</label>
                          <div class="border rounded p-2 d-inline-block">
                            <img src="{{ asset('storage/' . $ad->background_image) }}" alt="Ad Image" class="img-fluid"
                              style="height:120px; width:auto;">
                          </div>
                        </div>
                      @endif
                    </div>

                    <div class="col-12 mb-3">
                      <label for="descEdit{{ $ad->id }}" class="form-label">Description</label>
                      <textarea name="desc" id="descEdit{{ $ad->id }}" class="form-control"
                        rows="4">{{ $ad->desc }}</textarea>
                    </div>
                  </div>

                  <div class="text-end">
                    <button type="submit" class="btn btn-success">Update Ad</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </form>
              </div>

            </div>
          </div>
        </div>
      @endforeach




      <!-- End blog Area -->


      <hr style="border: 0; height: 1px; background: #ccc; margin: 40px 0;">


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
                <a href="https://wa.me/919061701937" target="_blank"
                  style="display:flex; align-items:center; gap:4px; text-decoration:none; color:#25D366;">
                  <i class="fa fa-whatsapp" style="font-size:18px;color:#25D366;"></i>
                  <span style="font-family:'Poppins',sans-serif;color:#25D366;">+91 90617 01937</span>
                </a>
                <a href="https://m.facebook.com/61552164827845/" target="_blank"
                  style="margin-left:3px; color:#3b5998;">
                  <i class="fa fa-facebook" style="font-size:18px;color:#3b5998;"></i>
                </a>
                <a href="https://www.instagram.com/k_factory_2022?igsh=MTZheDltdjZzN2x5cQ==" target="_blank"
                  style="margin-left:3px; color:#E1306C;">
                  <i class="fa fa-instagram" style="font-size:18px;color:#E1306C;"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </footer>
      <!-- End footer Area -->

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
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const deleteForms = document.querySelectorAll('.deleteContactForm');

      deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
          e.preventDefault(); // prevent form from submitting

          Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit(); // submit form if confirmed
            }
          });
        });
      });
    });
  </script>
  <!-- jQuery -->
  <script src="plugins/jquery/jquery.min.js"></script>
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
  <script src="js/vendor/jquery-2.2.4.min.js"></script>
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
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.nice-select.min.js"></script>
  <script src="js/mail-script.js"></script>
  <script src="js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>