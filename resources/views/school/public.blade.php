<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enexa ERP | School Portal Search</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --school-color: #1F2937;
            --school-color-hover: #455061;
            --school-secondary: #1e3a5f;
            --school-accent: #ffffffff;
            --bg-neutral: #f4f6f9;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            /* Premium Education/Math Graph Paper Pattern */
            background-image: 
                url("data:image/svg+xml,%3Csvg width='20' height='20' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M 20 0 L 0 0 0 20' fill='none' stroke='%233b82f6' stroke-width='0.5' stroke-opacity='0.15'/%3E%3C/svg%3E"),
                url("data:image/svg+xml,%3Csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M 100 0 L 0 0 0 100' fill='none' stroke='%233b82f6' stroke-width='1' stroke-opacity='0.25'/%3E%3C/svg%3E");
            background-size: 30px 30px;
            background-attachment: fixed;
            min-height: 100vh;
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
            color: #ffc107
        }

        .brand-subtitle {
            font-size: 16px;
            color: var(--school-accent);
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
            color: #4ade80;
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

        .form-control-modern {
            width: 100%;
            border-radius: 8px;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            background-color: white;
            color: #1e293b;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
            text-transform: uppercase;
        }

        .form-control-modern:focus {
            border-color: var(--school-color);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(31, 41, 55, 0.1);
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
            box-shadow: 0 4px 12px rgba(31, 41, 55, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-modern-submit:hover {
            background-color: var(--school-color-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(31, 41, 55, 0.3);
            color: white;
        }

        .btn-modern-submit:active {
            transform: translateY(0);
        }

        /* Mobile View Rules */
        @media(max-width: 767px) {
            .login-container-card {
                flex-direction: column;
                min-height: auto;
            }
            .brand-banner-side {
                display: none;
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
                <img src="https://enexa.in/assets/logo/logo.webp" alt="Enexa Logo">
            </div>
            
            <h2 class="brand-title">Enexa ERP Solutions</h2>
            <div class="brand-subtitle">
                Next-Generation Education Technology
            </div>
            
            <p class="brand-description">
                Streamline your institution's operations with our comprehensive, highly secure, and intuitive cloud-based campus management platform.
            </p>
            
            <!-- Professional Educational Feature Badges -->
            <div class="d-flex flex-column gap-2 w-100 align-items-center mt-3">
                <div class="badge-pill-verification">
                    <i class="fa-solid fa-shield-halved"></i> Enterprise-Grade Security
                </div>
                <div class="badge-pill-verification">
                    <i class="fa-solid fa-bolt"></i> Seamless Management
                </div>
            </div>
        </div>

        <!-- Right Side: Clean Form -->
        <div class="form-side">
            <!-- Mobile Branding & Welcome (Visible only on mobile) -->
            <div class="d-md-none text-center mb-4">
                <img src="https://enexa.in/assets/logo/logo.webp" alt="Enexa Logo" style="width: 65px; height: 65px; object-fit: contain; margin-bottom: 10px;">
                <h2 style="font-weight: 800; font-size: 22px; color: var(--school-color); margin-bottom: 2px;">Enexa ERP Solutions</h2>
                <div style="font-size: 13px; font-weight: 600; color: var(--school-accent); margin-bottom: 16px;">Next-Generation Education Technology</div>
                
                <!-- Seamless Mobile Welcome Banner -->
                <div style="background-color: #f1f5f9; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0;">
                    <h3 style="font-weight: 800; color: var(--school-secondary); margin-bottom: 2px; font-size: 18px;">School Portal</h3>
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 0;">Access your dedicated institution workspace</p>
                </div>
            </div>

            <!-- Desktop Title (Hidden on mobile) -->
            <div class="form-title-section d-none d-md-block">
                <h3>School Login Portal</h3>
                <p>Access your dedicated institution workspace</p>
            </div>

            <form action="{{ route('public.search') }}" method="POST">
                @csrf
                
                @if($errors->has('school_code'))
                    <div class="alert alert-danger border-0 p-3 rounded-3 small mb-4">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ $errors->first('school_code') }}
                    </div>
                @endif

                <!-- School Code Input -->
                <div class="input-group-modern">
                    <label><i class="fa-solid fa-magnifying-glass"></i> Search by School Code</label>
                    <div class="input-group-wrapper">
                        <input type="text" name="school_code" class="form-control-modern" placeholder="e.g. ENX001" required>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-modern-submit mt-3">
                    Continue to Portal <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
            
            <!-- Footer Text -->
            <div class="text-center mt-5">
                <span class="text-muted small" style="font-size: 12px;">&copy; {{ date('Y') }} Enexa School ERP Solutions.</span>
            </div>
        </div>
    </div>

</body>
</html>
