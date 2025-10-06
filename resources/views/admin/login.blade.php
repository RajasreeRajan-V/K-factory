<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">

<style>
  .divider:after,
  .divider:before {
    content: "";
    flex: 1;
    height: 1px;
    background: #eee;
  }

  .h-custom {
    height: calc(100% - 73px);
  }

  @media (max-width: 450px) {
    .h-custom {
      height: 100%;
    }
  }
</style>
<section class="vh-100" style="background: linear-gradient(to right, #96004B, #c6b069);">
  <div class="container-fluid h-custom">
    <div class="row d-flex justify-content-center align-items-center h-100">

      <!-- Hero Image -->
      <div class="col-md-9 col-lg-6 col-xl-5 d-flex align-items-center justify-content-center">
        <div class="d-flex position-relative gap-3">
          <!-- First Image -->
          <div class="position-relative">
            <img src="img/k-factory.jpg" class="img-fluid rounded shadow-lg" alt="K Factory Image 1" style="max-height: 300px; width: auto; transform: rotate(-2deg); 
                        box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
            <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                        border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;"></div>
          </div>

          <!-- Second Image -->
          <div class="position-relative">
            <img src="img/logo.jpg" class="img-fluid rounded shadow-lg" alt="K Factory Image 2" style="max-height: 300px; width: auto; transform: rotate(2deg); 
                        box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
            <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                        border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;"></div>
          </div>
        </div>
      </div>


      <!-- Login Form -->
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
        <div class="card shadow-lg" style="border-radius: 20px; background-color: rgba(255,255,255,0.95);">
          <div class="card-body p-5">

            <!-- Heading with logo -->
            <div class="text-center mb-4">
              <img src="img/logo.jpg" alt="K Factory Logo"
                style="height:50px; width:50px; margin-right:10px; vertical-align:middle; 
                          border-radius:50%; object-fit:cover; border:2px solid #96004B; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
              <span style="font-size:1.8rem; font-weight:700; color:#96004B; vertical-align:middle;">
                Welcome to K-Factory
              </span>
            </div>


            <form action="{{ route('admin.do.login') }}" method="POST">
              @csrf

              <!-- Display login failure -->
              @error('login_failed')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror

              <!-- Email input -->
              <div data-mdb-input-init class="form-outline mb-4">
                <input type="email" id="form3Example3" class="form-control form-control-lg"
                  placeholder="Enter a valid email address" name="email" value="{{ old('email') }}" />
                <label class="form-label" for="form3Example3" style="color:#96004B;">E-mail address</label>
                @error('email')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <!-- Password input -->
              <div data-mdb-input-init class="form-outline mb-3">
                <input type="password" id="form3Example4" class="form-control form-control-lg"
                  placeholder="Enter password" name="password" />
                <label class="form-label" for="form3Example4" style="color:#96004B;">Password</label>
                @error('password')
                  <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check mb-0">
                  <input class="form-check-input me-2" type="checkbox" name="remember" id="form2Example3" />
                  <label class="form-check-label" for="form2Example3" style="color:#96004B;">Remember me</label>
                </div>
                <a href="{{ route('password') }}" class="text-decoration-none" style="color:#96004B;">Forgot
                  password?</a>
              </div>

              <div class="text-center text-lg-start mt-4 pt-2">
                <button type="submit" class="btn btn-lg w-100"
                  style="background-color:#96004B; color:#c6b069; font-weight:600; border-radius:10px;">
                  Login
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Optional CSS for image hover effect -->
<style>
  img.img-fluid:hover {
    transform: rotate(0deg) scale(1.05);
    transition: transform 0.3s;
  }
</style>