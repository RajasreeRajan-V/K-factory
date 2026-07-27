<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K-Factory Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* Custom Styles */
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
        
        /* Optional CSS for image hover effect (FIXED with !important) */
        img.img-fluid:hover {
            /* Force override of inline transform */
            transform: rotate(0deg) scale(1.05) !important; 
            transition: transform 0.3s;
        }

        /* Custom color classes for readability/maintainability */
        .primary-color {
            color: #96004B;
        }
        .secondary-color {
            color: #c6b069;
        }
        .bg-primary-custom {
            background-color: #96004B;
        }
    </style>
</head>
<body>

<section class="vh-100" style="background: linear-gradient(to right, #96004B, #c6b069);">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">

           <div class="col-md-9 col-lg-6 col-xl-5 d-flex align-items-center justify-content-center">
                    <div class="d-flex position-relative gap-3">
                        <div class="position-relative">
                            <img src="img/k-factory.jpg" class="img-fluid rounded shadow-lg" alt="K Factory Image 1"
                                style="max-height: 300px; width: auto; transform: rotate(-2deg); 
                                       box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
                            <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                                        border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;"></div>
                        </div>
                
                        <div class="position-relative">
                            <img src="img/logo-k-factory.png" class="img-fluid rounded shadow-lg" alt="K Factory Image 2"
                                style="max-height: 300px; width: auto; transform: rotate(2deg); 
                                       box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
                            <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                                        border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;"></div>
                        </div>
                    </div>
                </div>


            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <div class="card shadow-lg" style="border-radius: 20px; background-color: rgba(255,255,255,0.95);">
                    <div class="card-body p-5">

                        <div class="text-center mb-5">
                            <img src="img/logo-k-factory.png" alt="K Factory Logo"
                                style="height:50px; width:50px; margin-right:10px; vertical-align:middle; border-radius:50%; object-fit:cover; border:2px solid #96004B; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                            <span style="font-size:1.8rem; font-weight:700;" class="primary-color">
                                Welcome to K-Factory
                            </span>
                        </div>


                        <form action="{{ route('admin.do.login') }}" method="POST">
                            @csrf

                            @error('login_failed')
                                <div class="alert alert-danger mb-4">{{ $message }}</div>
                            @enderror

                            <div class="form-outline mb-4">
                                <label class="form-label primary-color" for="form3Example3">E-mail address</label>
                                <input type="email" id="form3Example3" class="form-control form-control-lg"
                                    placeholder="Enter a valid email address" name="email" value="{{ old('email') }}" required />
                                @error('email')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-outline mb-3" style="position: relative;">
                                <label class="form-label primary-color" for="form3Example4">Password</label>
                                <input type="password" id="form3Example4" class="form-control form-control-lg"
                                    placeholder="Enter password" name="password" required />
                            
                                <i class="bi bi-eye-slash primary-color" id="togglePassword"
                                    style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); 
                                    cursor: pointer; font-size: 1.2rem; margin-top: 10px;">
                                </i>
                            
                                @error('password')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check mb-0">
                                    <input class="form-check-input me-2" type="checkbox" name="remember" id="form2Example3" />
                                    <label class="form-check-label primary-color" for="form2Example3">Remember me</label>
                                </div>
                                <a href="{{ route('password') }}" class="text-decoration-none primary-color">Forgot
                                    password?</a>
                            </div>

                            <div class="text-center text-lg-start mt-4 pt-2">
                                <button type="submit" class="btn btn-lg w-100 bg-primary-custom secondary-color"
                                    style="font-weight:600; border-radius:10px;">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // FIX: Wait for the DOM to be fully loaded before trying to find the element
    document.addEventListener("DOMContentLoaded", function() {
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("form3Example4");

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener("click", function () {
                // Toggle the type attribute
                const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
                passwordInput.setAttribute("type", type);
                
                // Toggle the icon
                this.classList.toggle("bi-eye");
                this.classList.toggle("bi-eye-slash");
            });
        }
    });
</script>

</body>
</html>