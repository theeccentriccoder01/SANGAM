<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/placement_news.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>PLACEMENT NEWS</title>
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

    <!-- back to top btn -->
    <a href="#" class="to-top">
        <i class="fa-solid fa-arrow-up" style="color:#000000;"></i>
    </a>
    <!-- navigation bar -->



    <!-- placement heading container  -->
    <section class="placemet-heading-container">
        <div class="topic">
            <div class="pl-tp">Placement news</div>
        </div>

        <!-- Content Section -->
        <section class="content">

            <div class="company-research">
                <h3>Company Research</h3><!-- detail of the placements happend in the university and there record  -->
                <marquee class="marequee">
                    <p>Learn about the company's mission, values, and recent achievements to tailor your application.
                    </p>
                </marquee>
            </div>

            <div class="plcmt-event">
                <!-- having all the events that are happened such like placement drive and workshops -->
                <h3>Placement Events</h3>
                <marquee>
                    <p>Participate in job fairs, campus recruitment drives, and workshops to increase visibility.</p>
                </marquee>
            </div>

            <div class="follow-up">
                <!-- getting connected to have more updates of the placemnt and further more detail  -->
                <h3>Follow Up</h3>
                <p class="follow-up-links">
                    <a href=""><i class="fa-solid fa-phone"></i></a>
                    <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                    <a href=""><i class="fa-brands fa-linkedin-in"></i></a>
                </p>
            </div>
        </section>
    </section>

    <!-- placement news cards  -->
    <section class="news">

        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>

        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>
        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>
        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>
        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>
        <div class="news-card"><!--card 1 -->
            <img src="https://img.freepik.com/premium-photo/graduation-concept-with-students-holding-blank-certificate-template_23-2148201876.jpg?ga=GA1.1.1482509210.1737446422&semt=ais_hybrid" alt="Placement News">
            <div class="news-content">
                <p class="date">Jan 21, 2025</p>
                <a href="" class="link"> <h3> Our volunteers and Vice-Chancellor Atul Khosla #YouWeCan</h3></a>
                <p>Our students excel in placements this year, securing roles in top-tier companies with incredible
                    opportunities ahead.</p>
                <div  class="share">
                    <span class="tag"><a href="read-more.html">read more</a></span>
                    <i class="fas fa-share-alt share-icon"  onclick="shareCard(this)"></i>
                </div>
            </div>
        </div>


    </section>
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
</body>
<script src="{{ asset('js/utils/toast.js') }}"></script>
<script src="{{ asset('js/utils/modal.js') }}"></script>
<script src="{{ asset('js/placement_news.js') }}"></script>
<script>
        //Hamburger
// Toggle menu function
function toggleMenu() {
    document.querySelector('.navbar').classList.toggle('show');
}
    </script>
</html>