<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School ERP Portal')</title>
    
    @php
        $favicon = \App\Models\Setting::where('school_id', $current_school->id ?? null)->where('key_name', 'favicon')->value('key_value');
    @endphp
    @if($favicon)
    <link rel="icon" href="{{ asset($favicon) }}">
    @endif
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (Local) -->
    <link href="{{ asset('assets/css/bootstrap-icons.css') }}" rel="stylesheet">
    <!-- Custom Modern Admin CSS -->
    <link href="{{ asset('assets/css/admin-modern.css') }}" rel="stylesheet">
    
    <!-- Inline styles to support dynamic white-label theme colors -->
    <style>
        :root {
            --primary: {{ $current_school->theme_color ?? '#24384D' }};
            --primary-hover: {{ ($current_school->theme_color ?? '#24384D') . 'dd' }};
        }
    </style>
    @yield('styles')
</head>
<body>
    
    <div class="app-wrapper">
        <!-- Collapsible Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Sticky Top Navbar Component -->
            @include('components.topbar')

            <!-- Page Main Content Area -->
            <div class="page-container flex-grow-1">
                <div class="container-fluid px-4 py-2 animate-slide-up">
                    <!-- Action Alert Banners -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                            <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 alert-dismissible fade show mb-4 animate-fade-in" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <!-- Modern Compact Footer -->
            <footer class="py-3 px-4 bg-white border-top text-center text-muted small mt-auto sticky-bottom" style="z-index: 999;">
                <div>&copy; {{ date('Y') }} {{ $current_school->school_name ?? 'SchoolWala ERP' }}. All rights reserved.</div>
            </footer>
        </div>
    </div>

    <!-- Modals Stacking Context Fix -->
    @yield('modals')

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Modern Admin JS -->
    <script src="{{ asset('assets/js/admin-modern.js') }}"></script>
    @yield('scripts')
</body>
</html>
