<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Seller Panel - Tiffin Time</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sellerPanel.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('seller.panel') }}">
                <div class="logo-container">
                    <i class="fas fa-utensils logo-icon"></i>
                    <span class="logo-text">Tiffin Time</span>
                </div>
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <i class="fas fa-bars"></i>
            </button>
            
            <!-- Nav Content -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('seller.panel') }}">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link active" href="{{ route('seller.panel') }}">
                            <i class="fas fa-plus-circle me-1"></i> Add Service
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('seller.panel') }}">
                            <i class="fas fa-wallet me-1"></i> Earnings
                        </a>
                    </li>
                    @if(!auth()->guard('seller')->user()->is_verified)
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('seller.panel') }}">
                            <i class="fas fa-certificate me-1"></i> Get Verified
                        </a>
                    </li>
                    @endif
                                        
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> {{ auth()->guard('seller')->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            @if(session('admin_id'))
                                <li>
                                    <form action="{{ route('admin.returnToAdmin') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-user-shield me-2"></i> Return to Admin
                                        </button>
                                    </form>
                                </li>
                            @endif
                            <li>
                                <form id="logout-form" action="{{ route('logout.seller') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container dashboard-container">
            <!-- Welcome Card -->
            <div class="welcome-card animate__animated animate__fadeIn">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="welcome-title">Welcome, {{ auth()->guard('seller')->user()->name }}!</h1>
                        <p class="welcome-text">Manage your laundry services, track orders, and grow your business.</p>
                    </div>
                    <div class="col-md-4 text-end d-none d-md-block">
                        <i class="fas fa-store welcome-icon"></i>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards Row -->
            <div class="row stats-row">
                <div class="col-md-4">
                    <div class="stats-card animate__animated animate__fadeIn">
                        <div class="stats-icon bg-primary">
                            <i class="fas fa-bowl-food"></i>
                        </div>
                        <div class="stats-content">
                            <p class="stats-label">Total Services</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card animate__animated animate__fadeIn" style="animation-delay: 0.1s;">
                        <div class="stats-icon bg-success">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stats-content">
                            <p class="stats-label">Total Orders</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card animate__animated animate__fadeIn" style="animation-delay: 0.2s;">
                        <div class="stats-icon bg-warning">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stats-content">
                            <h3 class="stats-number">{{ isset($rating) ? number_format($rating, 1) : '0.0' }}</h3>
                            <p class="stats-label">Average Rating</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Toast Notifications -->
            @if (session('success'))
            <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050">
                <div class="toast show bg-white" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong class="me-auto">Success</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Services Section -->
            <div class="section-card animate__animated animate__fadeIn">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-store"></i> Your Services
                    </h2>
                        <i class="fas fa-plus-circle me-1"></i> Add New
                    </a>
                </div>
                
               
                    
            </div>
 
                           
                             
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Tiffin Time. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Initialize toasts
        document.addEventListener('DOMContentLoaded', function() {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'));
            var toastList = toastElList.map(function(toastEl) {
                return new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 5000
                });
            });
            
            // Auto-hide toasts after 5 seconds
            setTimeout(function() {
                toastList.forEach(toast => toast.hide());
            }, 5000);
            
            // Enable all tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    <!-- Toast container for notifications -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="serviceApprovedToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Service Approved</strong>
                <small>Just now</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <span id="toast-message">Your service has been approved by admin!</span>
            </div>
        </div>
    </div>

    @section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check URL parameters for service_approved
            const urlParams = new URLSearchParams(window.location.search);
            
            @if(session('service_approved'))
                // Show toast for service approval from session
                const toast = new bootstrap.Toast(document.getElementById('serviceApprovedToast'));
                document.getElementById('toast-message').textContent = "{{ session('service_approved') }}";
                toast.show();
            @endif
            
            // Check for new service_approved notifications and show toast
            const notifications = document.querySelectorAll('.notification-item');
            notifications.forEach(notification => {
                const text = notification.textContent;
                if (text.includes('Service Approved') && notification.getAttribute('data-read') !== 'true') {
                    const toast = new bootstrap.Toast(document.getElementById('serviceApprovedToast'));
                    const message = notification.querySelector('p').textContent.trim();
                    document.getElementById('toast-message').textContent = message;
                    toast.show();
                    notification.setAttribute('data-read', 'true');
                }
            });
        });
    </script>
    @endsection
</body>
</html>
