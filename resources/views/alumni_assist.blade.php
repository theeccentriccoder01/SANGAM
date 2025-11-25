<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/alumni_assist.css') }}"">
    <title>Alumni Assist</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quintessential&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Alumini Assist</title>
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
                <a href="{{ url('/aboutus') }}">About Us</a>
                <a href="#">Alumni Trails</a>
                <a href="{{ url('/placement-news') }}">Placement News</a>
                <a href="{{ url('/alumni-assist') }}">Alumni Assist</a>
                <a href="#">Volunteer</a>
            </nav>


            <!-- Login Button -->
            <div class="Sponsership">
                <button id="loginButton" data-url="{{ url('/login') }}">Login</button>
            </div>

            <script>
                document.getElementById("loginButton").addEventListener("click", function() {
                    window.location.href = this.getAttribute("data-url");
                });
            </script>
        </div>
    </header>


    <main class="main-content">

        <!--Shoolini Socials Description and Directors Message-->
        <section class="AluminiHead-View">
            <div class="aluminiSuppHead-Section">
                <div class="aluminiSuppText">Alumini Assist</div>
            </div>
        </section>

        <section class="Article-card-container-main">
            <div class="overview-Section">
                <div class="overviewImage-Section">
                    <img class="overviewImage" src="{{ asset('images/AluminiAssist-Image/image.jpg') }}" aria-placeholder="Overview Image" \>
                </div>
                <div class="overviewText-Section">
                    <p class="overviewText">The <strong>Center for Alumni Connect</strong> at Shoolini University was
                        established in
                        2021. Its primary goal is to engage alumni in various activities to strengthen the university’s
                        community and
                        further its development. The first batch of BBA, BSc, Post Graduate Diploma in Data Science, and
                        Post Graduate
                        Diploma in Dietetics graduated in June 2020, with a total of 171 students.<br>

                        The center recognizes that alumni are vital to the university’s growth, as they serve as brand
                        ambassadors who
                        can help with networking, placement activities, and even attracting new students for admissions.
                        Their
                        involvement in these areas can play a significant role in the university's success.</p>
                </div>
            </div>
        </section>

        <section class="horizontalMenu_Section">
            <div class="menu-Section">
                <ul class="menu">
                    <li class="active"><a href="{{ route('alumni.objective') }}">OBJECTIVE</a></li>
                    <li><a href="{{ route('alumni.committees') }}">COMMITTEES</a></li>
                    <li><a href="{{ route('alumni.BeAMember') }}">BE A MEMBER</a></li>
                    <li><a href="{{ route('alumni.campusvisit') }}">CAMPUS VISIT</a></li>
                    <li><a href="{{ route('alumni.mentorship') }}">MENTORSHIP</a></li>
                    <li><a href="{{ route('alumni.volunteer') }}">VOLUNTEER</a></li>
                    <li><a href="{{ route('alumni.Contact') }}">CONTACT</a></li>
                    <li><a href="{{ route('alumni.sponsorship') }}">SPONSORSHIP</a></li>
                </ul>
            </div>
        </section>

        <section class="MenuDisplay_Section">
            <iframe src="" id="contentFrame"></iframe>
        </section>

    </main>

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
                    <li><a href="{{ url('/landing_page') }}">home</a></li>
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

    <script src="{{ asset('js/alumni_assist.js') }}"></script>
    <script>
        //Hamburger
// Toggle menu function
function toggleMenu() {
    document.querySelector('.navbar').classList.toggle('show');
}
    </script>
</body>



</html>