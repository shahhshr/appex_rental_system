<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Apex Rental System - Home</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%,rgb(45, 0, 90) 100%);
            color: white;
        }
        .feature-card {
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<!-- Header -->
@include('partials.header')

<!-- Main Content -->
<main>
    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Welcome to Apex Rental System</h1>
                    <p class="lead mb-5 opacity-90">Discover amazing features and services tailored for you</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg text-purple-600 fw-semibold px-4 py-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg fw-semibold px-4 py-3 border-2">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold text-dark mb-3">Why Choose Apex Rental System?</h2>
                    <p class="lead text-muted">Experience the best services with these amazing features</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="feature-card card border-0 shadow h-100 text-center">
                        <div class="card-body p-4">
                            <div class="w-75 h-75 bg-blue-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4">
                                <i class="fas fa-rocket text-blue-600 fs-2"></i>
                            </div>
                            <h3 class="h4 fw-semibold mb-3">Fast & Reliable</h3>
                            <p class="text-muted">Lightning-fast performance with 99.9% uptime guarantee.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="feature-card card border-0 shadow h-100 text-center">
                        <div class="card-body p-4">
                            <div class="w-75 h-75 bg-green-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4">
                                <i class="fas fa-shield-alt text-green-600 fs-2"></i>
                            </div>
                            <h3 class="h4 fw-semibold mb-3">Secure & Safe</h3>
                            <p class="text-muted">Your data is protected with enterprise-grade security.</p>
                        </div>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="feature-card card border-0 shadow h-100 text-center">
                        <div class="card-body p-4">
                            <div class="w-75 h-75 bg-purple-100 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4">
                                <i class="fas fa-car text-purple-600 fs-2"></i>
                            </div>
                            <h3 class="h4 fw-semibold mb-3">Best Rides</h3>
                            <p class="text-muted">Premium vehicles with the best riding experience for your journeys.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Footer -->
@include('partials.footer')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
