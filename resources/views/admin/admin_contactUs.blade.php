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
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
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

  <!-- SEARCH FORM -->
  <form class="form-inline ml-3" method="GET" action="{{ route('admin.contactUs.index') }}">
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

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const searchInput = document.getElementById('searchInput');
      searchInput.addEventListener('input', function () {
        if (this.value === '') {
          window.location.href = "{{ route('admin.contactUs.index') }}";
        }
      });
    });
  </script>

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
      <br><br>


      <section class="content">
        <div class="container-fluid">
          <div class="card shadow-sm">
            <div class="card-body">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0; border: 2px solid dark; border-radius: 10px; overflow: hidden; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <!--<thead style="background-color: #96004B; color: #fff; font-weight: bold; text-align: left;">-->
    <thead style="background: linear-gradient(to right, #96004B, #c6b069); color: #fff; font-weight: bold; text-align: left;">
        <tr>
            <th style="padding: 12px;">No:</th>
            <th style="padding: 12px;">Name</th>
            <th style="padding: 12px;">Email</th>
            <th style="padding: 12px;">Subject</th>
            <th style="padding: 12px;">Message</th>
            <th style="padding: 12px;">Status</th>
            <th style="padding: 12px;">Received At</th>
            <th style="padding: 12px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($contacts as $contact)
        <tr style="background-color: {{ $loop->index % 2 == 0 ? '#f5f1f0' : '#fff' }}; color: #333; transition: all 0.3s;"
            onmouseover="this.style.backgroundColor='#e6d8c3'; this.style.color='#000';"
            onmouseout="this.style.backgroundColor='{{ $loop->index % 2 == 0 ? '#f5f1f0' : '#fff' }}'; this.style.color='#333';">
            <td style="padding: 10px; font-weight: 500;">{{ $contacts->firstItem() + $loop->index }}</td>
            <td style="padding: 10px; font-weight: 500;">{{ $contact->name }}</td>
            <td style="padding: 10px; font-weight: 500;">{{ $contact->email }}</td>
            <td style="padding: 10px; font-weight: 500;">{{ $contact->subject }}</td>
            <td style="padding: 10px; font-weight: 400;">{{ $contact->message }}</td>
            <td class="status-badge" style="padding: 10px; font-weight: 600; color: {{ $contact->status === 'pending' ? '#dc3545' : '#28a745' }};">
                {{ ucfirst($contact->status) }}
            </td>


            <td style="padding: 10px; font-weight: 400;">{{ $contact->created_at->timezone('Asia/Kolkata')->format('d M Y h:i A') }}</td>
            <td class="status-badge" style="padding: 10px; display: flex; gap: 5px;">
                <a href="javascript:void(0)" 
                   style="background-color: #96004B; color: #fff; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500;"
                   class="viewContactBtn"
                   data-id="{{ $contact->id }}" data-name="{{ $contact->name }}" data-email="{{ $contact->email }}"
                   data-subject="{{ $contact->subject }}" data-message="{{ $contact->message }}">
                   <i class="fas fa-eye"></i>
                </a>

                <form class="deleteContactForm" action="{{ route('admin.contactUs.destroy', $contact->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            style="background-color: #b3003e; color: #fff; padding: 6px 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 500;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>

                <a href="javascript:void(0)" 
                   style="background-color: #c6b069; color: #3d0026; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500;"
                   class="replyContactBtn" data-id="{{ $contact->id }}" data-email="{{ $contact->email }}" data-name="{{ $contact->name }}">
                   <i class="fas fa-reply"></i>
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" style="text-align: center; padding: 15px; color: #96004B; font-weight: 500;">No contacts found</td>
        </tr>
        @endforelse
    </tbody>
</table>


              <div class="mt-3">
                {{ $contacts->links() }}
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Modal -->
      <div class="modal fade" id="viewContactModal" tabindex="-1" aria-labelledby="viewContactModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="viewContactModalLabel">Contact Details</h5>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
                style="background:none; border:none; font-size:22px; color:#333;">
                <span class="lnr lnr-cross"></span>
              </button>


            </div>
            <div class="modal-body">
              <p><strong>Name:</strong> <span id="contactName"></span></p>
              <p><strong>Email:</strong> <span id="contactEmail"></span></p>
              <p><strong>Subject:</strong> <span id="contactSubject"></span></p>
              <p><strong>Message:</strong></p>
              <p id="contactMessage"></p>
            </div>
          </div>
        </div>
      </div>
      <!-- Reply Modal -->
      <div class="modal fade" id="replyContactModal" tabindex="-1" aria-labelledby="replyContactModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form id="replyForm" method="POST" action="{{ route('admin.contactUs.reply') }}">
              @csrf
              <input type="hidden" name="contact_id" id="replyContactId">
              <div class="modal-header">
                <h5 class="modal-title" id="replyContactModalLabel">Reply to Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                          class="lnr lnr-cross"></span>
                </button>
              </div>
              <div class="modal-body">
                <p><strong>To:</strong> <span id="replyEmail"></span></p>
                <p><strong>Name:</strong> <span id="replyName"></span></p>
                <div class="form-group">
                  <label for="replyMessage">Your Reply</label>
                  <textarea class="form-control" name="message" id="replyMessage" rows="5" required></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Send Reply</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- JS for modal -->
     <script>
        document.addEventListener('DOMContentLoaded', function () {
            // View Contact Modal
            const viewButtons = document.querySelectorAll('.viewContactBtn');
            viewButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const contactId = this.dataset.id;
        
                    fetch(`{{ route('admin.contactUs.index') }}/${contactId}`)
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(contact => {
                            // Fill modal fields
                            document.getElementById('contactName').textContent = contact.name;
                            document.getElementById('contactEmail').textContent = contact.email;
                            document.getElementById('contactSubject').textContent = contact.subject;
                            document.getElementById('contactMessage').textContent = contact.message;
        
                            // Show modal
                            const modal = new bootstrap.Modal(document.getElementById('viewContactModal'));
                            modal.show();
        
                            // Update status badge in table
                            const rowBadge = document.querySelector(`a.viewContactBtn[data-id="${contact.id}"]`)
                                .closest('tr')
                                .querySelector('.status-badge');
                            if (rowBadge) {
                                rowBadge.innerHTML = '<span class="badge bg-success">Read</span>';
                            }
                        })
                        .catch(error => console.error('Error fetching contact:', error));
                });
            });
        
            // Reply Contact Modal
            const replyButtons = document.querySelectorAll('.replyContactBtn');
            replyButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const contactId = this.dataset.id;
                    const email = this.dataset.email;
                    const name = this.dataset.name;
        
                    document.getElementById('replyContactId').value = contactId;
                    document.getElementById('replyEmail').textContent = email;
                    document.getElementById('replyName').textContent = name;
        
                    const modal = new bootstrap.Modal(document.getElementById('replyContactModal'));
                    modal.show();
                });
            });
        
            // Delete Contact with confirmation
            const deleteForms = document.querySelectorAll('.deleteContactForm');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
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
                        if (result.isConfirmed) form.submit();
                    });
                });
            });
        });
        </script>





      <!-- End service Area -->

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

  <!-- jQuery -->
  <script src="plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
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