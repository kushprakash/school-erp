<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ $school->school_name }} ERP</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --school-color: #1F2937; /* Dark green primary */
            --school-color-hover: #455061ff;
            --school-secondary: #1e3a5f; /* Dark blue */
            --school-accent: #ffc107; /* Golden yellow */
            --bg-neutral: #f4f6f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-neutral);
            /* Education/Notebook subtle grid pattern */
            background-image: 
                linear-gradient(rgba(59, 130, 246, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.08) 1px, transparent 1px);
            background-size: 30px 30px;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 960px;
            min-height: 520px;
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Left Side: Brand Gradient Banner */
        .brand-banner-side {
            flex: 1;
            background: linear-gradient(135deg, #1F2937 0%, #3b4252 100%);
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .brand-logo-wrapper {
            width: 90px;
            height: 90px;
            background-color: white;
            color: var(--school-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            font-weight: 700;
            font-size: 28px;
            overflow: hidden;
        }
        
        .brand-logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .brand-title {
            font-weight: 800;
            font-size: 28px;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            color: var(--school-accent); /* Golden yellow */
        }

        .brand-subtitle {
            font-size: 16px;
            color: white;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .brand-description {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 320px;
            margin-bottom: 35px;
            line-height: 1.6;
            font-weight: 400;
        }

        .badge-pill-verification {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            margin-bottom: 12px;
            width: 100%;
            max-width: 280px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .badge-pill-verification:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }
        
        .badge-pill-verification i {
            color: #4ade80; /* Bright green checkmark */
            font-size: 16px;
        }

        /* Right Side: Form Inputs */
        .form-side {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title-section h3 {
            font-weight: 800;
            color: var(--school-secondary);
            margin-bottom: 6px;
            font-size: 28px;
        }

        .form-title-section p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .input-group-modern {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-modern label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: var(--school-color);
            margin-bottom: 8px;
            letter-spacing: 0.2px;
        }
        
        .input-group-modern label i {
            font-size: 14px;
        }

        .input-group-wrapper {
            position: relative;
        }

        .input-group-wrapper i.input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            z-index: 10;
        }

        .form-control-modern {
            width: 100%;
            border-radius: 8px;
            padding: 12px 16px 12px 16px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            background-color: white;
            color: #1e293b;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
        }

        .form-control-modern:focus {
            border-color: var(--school-color);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.1);
            outline: none;
        }

        .btn-modern-submit {
            background-color: var(--school-color);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(27, 126, 58, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-modern-submit:hover {
            background-color: var(--school-color-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(21, 128, 61, 0.3);
        }

        .btn-modern-submit:active {
            transform: translateY(0);
        }

        .remember-forgot-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 13px;
        }

        .remember-forgot-row a {
            color: var(--school-color);
            text-decoration: none;
            font-weight: 500;
        }

        .remember-forgot-row a:hover {
            text-decoration: underline;
        }

        /* Mobile View Rules */
        @media(max-width: 767px) {
            .login-container-card {
                flex-direction: column;
                min-height: auto;
            }
            .brand-banner-side {
                display: none; /* Mobile view me hide ho jayega */
            }
            .form-side {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container-card">
        <!-- Left Side: Custom Gradient Banner -->
        <div class="brand-banner-side">
            <!-- Professional School Image/Icon -->
            <div class="brand-logo-wrapper">
                <img src="{{ !empty($school->logo) ? asset($school->logo) : 'https://cdn-icons-png.flaticon.com/512/3364/3364134.png' }}" alt="{{ $school->school_name ?? 'School' }} Logo">
            </div>
            
            <h2 class="brand-title">{{ $school->school_name ?? 'Gramin Pathshala' }}</h2>
            <div class="brand-subtitle">
                School Code: {{ $school->school_code ?? 'GP001' }}
            </div>
            
            <p class="brand-description">
                Empowering rural & urban minds through quality education, administrative precision, and seamless digital integration.
            </p>
            
            <!-- Professional Educational Feature Badges -->
            <div class="d-flex flex-column gap-2 w-100 align-items-center mt-3">
                <div class="badge-pill-verification">
                    <i class="fa-solid fa-circle-check"></i> Secure & Verified Portal
                </div>
                <div class="badge-pill-verification">
                    <i class="fa-solid fa-circle-check"></i> Instant Access to Services
                </div>
            </div>
        </div>

        <!-- Right Side: Clean Form -->
        <div class="form-side">
            <!-- Mobile Branding & Welcome (Visible only on mobile) -->
            <div class="d-md-none text-center mb-4">
                <img src="{{ !empty($school->logo) ? asset($school->logo) : 'https://cdn-icons-png.flaticon.com/512/3364/3364134.png' }}" alt="{{ $school->school_name ?? 'School' }} Logo" style="width: 65px; height: 65px; object-fit: contain; margin-bottom: 10px;">
                <h2 style="font-weight: 800; font-size: 22px; color: var(--school-color); margin-bottom: 2px;">{{ $school->school_name ?? 'Gramin Pathshala' }}</h2>
                <div style="font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 16px;">School Code: {{ $school->school_code ?? 'GP001' }}</div>
                
                <!-- Seamless Mobile Welcome Banner -->
                <div style="background-color: #f1f5f9; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <h3 style="font-weight: 800; color: var(--school-secondary); margin-bottom: 2px; font-size: 18px;">Welcome Back!</h3>
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 0;">Please log in to access your portal</p>
                </div>
            </div>

            <!-- Desktop Title (Hidden on mobile) -->
            <div class="form-title-section d-none d-md-block">
                <h3>Welcome Back</h3>
                <p>Please log in to access your portal</p>
            </div>

            <form action="{{ route('school.login.submit') }}" method="POST">
                @csrf
                
                @if($errors->any())
                    <div class="alert alert-danger border-0 p-3 rounded-3 small mb-4">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <!-- Email Input -->
                <div class="input-group-modern">
                    <label><i class="fa-solid fa-envelope"></i> Email Address</label>
                    <div class="input-group-wrapper">
                        <input type="email" name="email" class="form-control-modern" placeholder="Enter your registered email" required>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="input-group-modern">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="mb-0"><i class="fa-solid fa-lock"></i> Password</label>
                        <a href="#" style="font-size: 12px; font-weight: 600; color: var(--school-color); text-decoration: none;">Forgot Password?</a>
                    </div>
                    <div class="input-group-wrapper">
                        <input type="password" name="password" id="password" class="form-control-modern" placeholder="••••••••" required style="padding-right: 45px;">
                        <button type="button" class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y text-decoration-none" id="togglePassword" style="z-index: 100; border: none; background: transparent; padding: 0 16px;">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="remember-forgot-row">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-muted" for="remember" style="font-weight: 500; font-size: 13px;">
                            Remember Me
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-modern-submit">
                    Login <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const toggleIcon = document.querySelector('#toggleIcon');

            if (togglePassword && password && toggleIcon) {
                togglePassword.addEventListener('click', function (e) {
                    // Toggle the type attribute
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    // Toggle the eye / eye slash icon
                    if(type === 'password') {
                        toggleIcon.classList.remove('fa-eye-slash');
                        toggleIcon.classList.add('fa-eye');
                    } else {
                        toggleIcon.classList.remove('fa-eye');
                        toggleIcon.classList.add('fa-eye-slash');
                    }
                });
            }
        });
    </script>
</body>
</html>
