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
    <link rel="shortcut icon" href="img\logo.jpg">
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
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('admin.about-us.index') }}" class="nav-link">About Us</a>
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
        <!-- /.navbar -->


        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('admin.dashboard') }}"
                class="brand-link d-flex flex-column align-items-center text-center">
                <div class="image">
                    <img src="img/logo.jpg" class="img-circle elevation-2" alt="User Image" style="width: 50px;">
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
                        <a href="#"
                            style="background: linear-gradient(to right, #96004B, #c6b069);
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
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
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

            <div style="text-align: right; margin: 0px 10px 10px 10px; gap:10px;">
                <a href="#" class="primary-btn header-btn text-uppercase mt-10" style="color: #c6b069;"
                    data-bs-toggle="modal" data-bs-target="#createModal">+ Create Projects</a>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center shadow-sm position-relative"
                    role="alert" style="font-weight:500; font-size:15px; border-radius:8px;">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="position-absolute top-0 end-0 btn p-1" data-bs-dismiss="alert"
                        aria-label="Close"
                        style="background:none; border:none; font-size:20px; line-height:1; color:#155724;">
                        &times;
                    </button>
                </div>
            @endif

            <!-- ===================== CREATE PRODUCT MODAL ===================== -->
            <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="createModalLabel">Create Project</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span class="lnr lnr-cross"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="productFormCreate" action="{{ route('admin.products.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                {{-- After the title input --}}
                                <div class="form-group mb-3">
                                    <label for="titleCreate">Title</label>
                                    <input type="text" id="titleCreate" name="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter project title" value="{{ old('title') }}">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Global media error (shown above image/video fields) --}}
                                @error('media')
                                    <div class="alert alert-danger py-2 mb-3">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-group mb-3">
                                    <label for="imageCreate">Image</label>
                                    <input type="file" id="imageCreate" name="image"
                                        class="form-control @error('image') is-invalid @enderror" accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="videoCreate">Video</label>
                                    <input type="file" id="videoCreate" name="video"
                                        class="form-control @error('video') is-invalid @enderror" accept="video/*">
                                    @error('video')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div id="mediaErrorCreate" class="alert alert-danger py-2 mb-3"
                                    style="display:none;">
                                    <i class="fas fa-exclamation-circle me-1"></i> Please upload either an image or a
                                    video, not both.
                                </div>
                                <div id="mediaErrorNoneCreate" class="alert alert-danger py-2 mb-3"
                                    style="display:none;">
                                    <i class="fas fa-exclamation-circle me-1"></i> Please upload at least an image or a
                                    video.
                                </div>
                                <button type="submit" class="btn btn-primary">Save Project</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================== EDIT PRODUCT MODAL ===================== -->
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Project

                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span class="lnr lnr-cross"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {{-- AFTER --}}
                            <form action="" method="POST" enctype="multipart/form-data" id="productFormEdit">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="titleEdit">Title</label>
                                    <input type="text" name="title" id="titleEdit" class="form-control"
                                        value="" placeholder="Enter project title">
                                </div>

                                {{-- Image field --}}
                                <div id="imageFieldEdit" class="form-group mb-3" style="display:none;">
                                    <label for="imageEdit">Image</label>
                                    <input type="file" name="image" id="imageEdit" class="form-control"
                                        accept="image/*">
                                    <img id="imagePreview" src="" alt="Project Image"
                                        class="img-thumbnail mt-2" style="max-height: 150px; display: none;">
                                </div>

                                {{-- Video field --}}
                                <div id="videoFieldEdit" class="form-group mb-3" style="display:none;">
                                    <label for="videoEdit">Video</label>
                                    <input type="file" name="video" id="videoEdit" class="form-control"
                                        accept="video/*">
                                    <video id="videoPreview" controls class="mt-2 w-100"
                                        style="max-height: 200px; display: none;">
                                        <source id="videoSource" src="" type="video/mp4">
                                    </video>
                                </div>

                                <button type="submit" class="btn btn-success">Update Project</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================== PROJECTS LIST ===================== -->
            <section class="section-gap">
                <div class="container">
                    <div class="row">

                        @forelse($products as $product)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card shadow-sm h-100">

                                    <!-- Image -->
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                            alt="{{ $product->title }}" style="height: 200px; object-fit: cover;">
                                    @endif

                                    <div class="card-body">
                                        <h5 class="card-title" style="color: #96004B;">{{ $product->title }}</h5>

                                        <!-- Video -->
                                        @if ($product->video)
                                            <video controls class="w-100 mt-2" style="max-height: 180px;">
                                                <source src="{{ asset('storage/' . $product->video) }}"
                                                    type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div class="card-footer d-flex justify-content-between">
                                        <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal" data-id="{{ $product->id }}"
                                            data-title="{{ $product->title }}" data-image="{{ $product->image }}"
                                            data-video="{{ $product->video }}"
                                            data-type="{{ $product->image ? 'image' : 'video' }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted py-5">
                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                <p>No products found. Click <strong>+ Create Product</strong> to add one.</p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </section>

        </div>
        <!-- /.content-wrapper -->

        <!-- ===================== JS: Populate Edit Modal ===================== -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const editModal = document.getElementById('editModal');
                editModal.addEventListener('show.bs.modal', function(event) {
                    const btn = event.relatedTarget;
                    const id = btn.getAttribute('data-id');
                    const title = btn.getAttribute('data-title');
                    const image = btn.getAttribute('data-image');
                    const video = btn.getAttribute('data-video');
                    const type = btn.getAttribute('data-type'); // ✅ get type

                    const form = document.getElementById('productFormEdit');
                    form.action = '/admin/products/' + id; // cleaner than regex replace

                    document.getElementById('titleEdit').value = title;

                    const imageField = document.getElementById('imageFieldEdit');
                    const videoField = document.getElementById('videoFieldEdit');

                    // ✅ Show only the relevant field
                    if (type === 'image') {
                        imageField.style.display = 'block';
                        videoField.style.display = 'none';

                        const imgPreview = document.getElementById('imagePreview');
                        imgPreview.src = '/storage/' + image;
                        imgPreview.style.display = 'block';

                    } else {
                        videoField.style.display = 'block';
                        imageField.style.display = 'none';

                        const videoSource = document.getElementById('videoSource');
                        videoSource.src = '/storage/' + video;
                        const videoPreview = document.getElementById('videoPreview');
                        videoPreview.load(); // reload video with new src
                        videoPreview.style.display = 'block';
                    }
                });
                document.getElementById('createModal').addEventListener('hidden.bs.modal', function() {
                    document.getElementById('mediaErrorCreate').style.display = 'none';
                    document.getElementById('mediaErrorNoneCreate').style.display = 'none';
                    document.getElementById('productFormCreate').reset();

                    const serverAlert = document.querySelector('#createModal .alert-danger');
                    if (serverAlert) serverAlert.style.display = 'none';
                });
            });
        </script>
        @if (session('open_create_modal'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var createModal = new bootstrap.Modal(document.getElementById('createModal'));
                    createModal.show();
                });
            </script>
        @endif
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <p class="footer-text">
                Copyright &copy; 2025 <a href="http://astrasoftwaresolutions.com/" target="_blank"
                    style="color: #96004B"> ASTRA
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
    <script>
        document.getElementById('productFormCreate').addEventListener('submit', function(e) {
            const image = document.getElementById('imageCreate').files.length;
            const video = document.getElementById('videoCreate').files.length;

            if (image && video) {
                e.preventDefault();
                document.getElementById('mediaErrorCreate').style.display = 'block';
            } else if (!image && !video) {
                e.preventDefault();
                document.getElementById('mediaErrorNoneCreate').style.display = 'block';
            }
        });

        document.getElementById('imageCreate').addEventListener('change', function() {
            document.getElementById('mediaErrorCreate').style.display = 'none';
            document.getElementById('mediaErrorNoneCreate').style.display = 'none';
        });

        document.getElementById('videoCreate').addEventListener('change', function() {
            document.getElementById('mediaErrorCreate').style.display = 'none';
            document.getElementById('mediaErrorNoneCreate').style.display = 'none';
        });
    </script>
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
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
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
