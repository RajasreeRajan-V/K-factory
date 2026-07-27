<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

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

    img.img-fluid:hover {
        transform: rotate(0deg) scale(1.05);
        transition: transform 0.3s;
    }
</style>

<section class="vh-100" style="background: linear-gradient(to right, #96004B, #c6b069);">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">

            <!-- Hero Image -->
            <div class="col-md-9 col-lg-6 col-xl-5 d-flex align-items-center justify-content-center">
                <div class="d-flex position-relative gap-3">
                    <div class="position-relative">
                        <img src="{{ asset('img/k-factory.jpg') }}" class="img-fluid rounded shadow-lg"
                            alt="K Factory Image 1" style="max-height: 300px; width: auto; transform: rotate(-2deg); 
                            box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
                        <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                            border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;">
                        </div>
                    </div>

                    <div class="position-relative">
                        <img src="{{ asset('img/logo-k-factory.png') }}" class="img-fluid rounded shadow-lg"
                            alt="K Factory Image 2" style="max-height: 300px; width: auto; transform: rotate(2deg); 
                            box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s;">
                        <div style="position:absolute; top:0; left:0; width:100%; height:100%; 
                            border-radius:15px; box-shadow: 0 0 30px rgba(198,176,105,0.5); pointer-events:none;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reset Password Form -->
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <div class="card shadow-lg" style="border-radius: 20px; background-color: rgba(255,255,255,0.95);">
                    <div class="card-body p-5">

                        <!-- Heading with logo -->
                        <div class="text-center mb-4">
                            <img src="{{ asset('img/logo-k-factory.png') }}" alt="K Factory Logo"
                                style="height:50px; width:50px; margin-right:10px; vertical-align:middle; 
                          border-radius:50%; object-fit:cover; border:2px solid #96004B; box-shadow:0 2px 6px rgba(0,0,0,0.2);">
                            <span style="font-size:1.8rem; font-weight:700; color:#96004B; vertical-align:middle;">
                                Reset Password
                            </span>
                        </div>

                        <!-- Success & Error Messages -->
                        @if(session('status'))
                            <div class="alert alert-success text-center">{{ session('status') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
                        @endif

                        <!-- Password Reset Form -->
                        <form method="POST" action="{{ route('password.store') }}">
                            @csrf

                            <!-- Password Reset Token -->
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <!-- Email input -->
                            <div class="form-outline mb-4">
                                <input type="email" id="email" class="form-control form-control-lg"
                                    placeholder="Enter your registered email" name="email"
                                    value="{{ old('email', $request->email) }}" required autofocus />
                                <label class="form-label" for="email" style="color:#96004B;">E-mail address</label>
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="form-outline mb-4">
                                <input type="password" id="password" class="form-control form-control-lg"
                                    name="password" placeholder="Enter new password" required />
                                <label class="form-label" for="password" style="color:#96004B;">New Password</label>
                                @error('password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-outline mb-4">
                                <input type="password" id="password_confirmation" class="form-control form-control-lg"
                                    name="password_confirmation" placeholder="Confirm new password" required />
                                <label class="form-label" for="password_confirmation" style="color:#96004B;">Confirm
                                    Password</label>
                                @error('password_confirmation')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center text-lg-start mt-4 pt-2">
                                <button type="submit" class="btn btn-lg w-100"
                                    style="background-color:#96004B; color:#c6b069; font-weight:600; border-radius:10px;">
                                    Reset Password
                                </button>
                            </div>

                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="text-decoration-none" style="color:#96004B;">
                                    ← Back to Login
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>