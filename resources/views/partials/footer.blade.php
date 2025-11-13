<footer class="py-5 mt-5" style="background: linear-gradient(135deg, #667eea 0%,rgb(45, 0, 90) 100%); color: white;">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-md-6 col-lg-6 mb-4">
                <h3 class="h4 fw-bold mb-3">
                    <i class="fas fa-car me-2"></i>Apex Rental System
                </h3>
                <p class="text-light mb-3">
                    Your trusted partner for premium vehicle rentals. Experience the best rides with our exceptional service.
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-light fs-5">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-light fs-5">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-light fs-5">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-light fs-5">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-3 col-lg-2 mb-4">
                <h4 class="h5 fw-semibold mb-3">Quick Links</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-light text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-light text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}" class="text-light text-decoration-none">Login</a></li>
                    <li class="mb-2"><a href="{{ route('register') }}" class="text-light text-decoration-none">Register</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3 col-lg-4 mb-4">
                <h4 class="h5 fw-semibold mb-3">Contact Info</h4>
                <ul class="list-unstyled text-light">
                    <li class="mb-2 d-flex align-items-center">
                        <i class="fas fa-map-marker-alt me-3"></i>
                        <span>123 Street, City, Country</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="fas fa-phone me-3"></i>
                        <span>+1 234 567 8900</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="fas fa-envelope me-3"></i>
                        <span>info@vehiclerental.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="row">
            <div class="col-12">
                <div class="border-top border-secondary pt-4 mt-3 text-center">
                    <p class="mb-0 text-light">&copy; {{ date('Y') }} Apex Rental System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
