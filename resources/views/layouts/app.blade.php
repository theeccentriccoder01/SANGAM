<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event Management')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-items">
            <!-- Hamburger Icon -->
            <div class="hamburger" onclick="toggleMenu()">&#9776;</div>

            <!-- Logo -->
            <div class="header-logo">
                <div class="logo-container">
                    <a href="{{ url('/') }}">
                        <img class="logo-white" src="{{ asset('images/Logo/shoolini-logo-white.png') }}" alt="White Logo">
                        <img class="logo-red" src="{{ asset('images/Logo/newlogo.png') }}" alt="Red Logo">
                    </a>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="navbar">
                @if (!Request::is('about_us'))
                    <a href="{{ url('/aboutus') }}">About Us</a>
                @endif
                @if (Request::is('about_us'))
                    <a href="{{ url('/globe') }}">Alumni Trails</a>
                @else
                    <a href="#">Alumni Trails</a>
                @endif
                <a href="{{ url('/placement-news') }}">Placement News</a>
                <a href="{{ url('/alumni-assist') }}">Alumni Assist</a>
                <a href="#">Volunteer</a>
            </nav>


            <!-- Login Button -->
            @if (!Request::is('about_us'))
            <div class="Sponsership">
                <button id="loginButton" data-url="{{ url('/login') }}">Login</button>
            </div>
            @endif

            <script>
                document.getElementById("loginButton").addEventListener("click", function() {
                    window.location.href = this.getAttribute("data-url");
                });
            </script>
        </div>
    </header>

    <div class="Secondary-Body">
        @yield('content')
    </div>

    <footer class="footer">
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-section logo-section">
                <img src="{{ asset('images/Logo/shoolini-logo-white.png') }}" alt="Shoolini University Logo" class="logo">
                <p>Think Learning. Think Success.</p>
                <div class="social-links">
                    <a href=""><i class="fab fa-facebook-f"></i></a>
                    <a href=""><i class="fab fa-twitter"></i></a>
                    <a href=""><i class="fab fa-instagram"></i></a>
                    <a href=""><i class="fab fa-linkedin"></i></a>
                </div>
                <img src="{{ asset('images/Logo/image.png') }}" alt="Great Place to Work" class="certification">
            </div>

            <!-- Quick Links Section -->
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ url('/about_us') }}">About Us</a></li>
                    <li><a href="{{ url('/aboutus') }}">About Us</a></li>
                    <li><a href="#">help</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>

            <!-- Other Links Section -->
            <div class="footer-section links">
                <h3>Other Links</h3>
                <ul>
                    <li><a href="#">College coordinators</a></li>
                    <li><a href="#">student coordinators</a></li>
                    <li><a href="#">your mentor</a></li>
                    <li><a href="#">Admissions</a></li>
                    <li><a href="#">RTI Act</a></li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div class="footer-section contact-section links">
                <h3>Contact</h3>
                <p><strong>City Office:</strong> SILB, The Mall, Solan - 173212, Himachal Pradesh</p>
                <p><strong>Address:</strong> Shoolini University, Solan-Oachghat-Kumarhatti Highway, Bajhol, IN 173229
                </p>
                <p><strong>Mailing Address:</strong><a href="" class="mail-link"> admissions@shooliniuniversity.com</a>
                </p>
                <p><strong>Reception:</strong> 01792-350000 / 7807899712</p>
                <p class="footer-link">
                    Copyright ©2025 Shoolini Foundation of Life Sciences and Business Management
                </p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/landing_page.js') }}"></script>
</body>
</html>
