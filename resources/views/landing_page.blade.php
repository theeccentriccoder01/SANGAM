<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/landing_page.css') }}">
    <title>About Us</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body id="bodyElement">
    <!-- Skeleton Loader -->
    <div class="skeleton-loader">
        <!-- Header Skeleton -->
        <div class="skeleton-header">
            <div class="skeleton-hamburger skeleton-pulse"></div>
            <div class="skeleton-logo skeleton-pulse"></div>
            <div class="skeleton-nav">
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
                <div class="skeleton-nav-item skeleton-pulse"></div>
            </div>
            <div class="skeleton-button skeleton-pulse"></div>
        </div>

        <!-- Slideshow Skeleton -->
        <div class="skeleton-slideshow">
            <div class="skeleton-slide skeleton-pulse"></div>
            <div class="skeleton-arrow skeleton-arrow-left skeleton-pulse"></div>
            <div class="skeleton-arrow skeleton-arrow-right skeleton-pulse"></div>
            <div class="skeleton-indicators skeleton-pulse"></div>
        </div>

        <!-- Events and Notice Board Skeleton -->
        <div class="skeleton-events-notice">
            <!-- Notice Board Skeleton -->
            <div class="skeleton-notice-container">
                <div class="skeleton-notice-header skeleton-pulse"></div>
                <div class="skeleton-notice-items">
                    <div class="skeleton-notice-item skeleton-pulse"></div>
                    <div class="skeleton-notice-item skeleton-pulse"></div>
                    <div class="skeleton-notice-item skeleton-pulse"></div>
                    <div class="skeleton-notice-item skeleton-pulse"></div>
                    <div class="skeleton-notice-item skeleton-pulse"></div>
                </div>
            </div>

            <!-- Events Skeleton -->
            <div class="skeleton-events-container">
                <div class="skeleton-events-cards">
                    <div class="skeleton-event-card skeleton-pulse">
                        <div class="skeleton-event-image"></div>
                        <div class="skeleton-event-info">
                            <div class="skeleton-event-title"></div>
                            <div class="skeleton-event-desc"></div>
                            <div class="skeleton-event-details"></div>
                        </div>
                    </div>
                    <div class="skeleton-event-card skeleton-pulse">
                        <div class="skeleton-event-image"></div>
                        <div class="skeleton-event-info">
                            <div class="skeleton-event-title"></div>
                            <div class="skeleton-event-desc"></div>
                            <div class="skeleton-event-details"></div>
                        </div>
                    </div>
                    <div class="skeleton-event-card skeleton-pulse">
                        <div class="skeleton-event-image"></div>
                        <div class="skeleton-event-info">
                            <div class="skeleton-event-title"></div>
                            <div class="skeleton-event-desc"></div>
                            <div class="skeleton-event-details"></div>
                        </div>
                    </div>
                </div>
                <div class="skeleton-events-bottom skeleton-pulse">
                    <div class="skeleton-events-left"></div>
                    <div class="skeleton-events-middle"></div>
                    <div class="skeleton-events-right"></div>
                </div>
            </div>
        </div>

        <!-- Welcome Register Section Skeleton -->
        <div class="skeleton-welcome-register">
            <div class="skeleton-member-container skeleton-pulse">
                <div class="skeleton-member-header"></div>
                <div class="skeleton-member-content"></div>
                <div class="skeleton-member-button"></div>
            </div>
            <div class="skeleton-directors-message skeleton-pulse">
                <div class="skeleton-director-image"></div>
                <div class="skeleton-message-box">
                    <div class="skeleton-message-content"></div>
                    <div class="skeleton-message-button"></div>
                </div>
            </div>
        </div>

        <!-- Stats Horizontal Section Skeleton -->
        <div class="skeleton-stats-horizontal">
            <div class="skeleton-social-post skeleton-pulse">
                <div class="skeleton-social-header"></div>
                <div class="skeleton-social-content"></div>
                <div class="skeleton-social-links">
                    <div class="skeleton-social-link"></div>
                    <div class="skeleton-social-link"></div>
                    <div class="skeleton-social-link"></div>
                    <div class="skeleton-social-link"></div>
                    <div class="skeleton-social-link"></div>
                </div>
                <div class="skeleton-social-stats">
                    <div class="skeleton-stat"></div>
                    <div class="skeleton-stat"></div>
                    <div class="skeleton-stat"></div>
                </div>
            </div>
            <div class="skeleton-chapters-batch skeleton-pulse">
                <div class="skeleton-chapters-row">
                    <div class="skeleton-volunteer-container">
                        <div class="skeleton-volunteer-card"></div>
                        <div class="skeleton-volunteer-buttons"></div>
                    </div>
                    <div class="skeleton-chapters-col"></div>
                </div>
                <div class="skeleton-chapters-heading"></div>
            </div>
        </div>

        <!-- Alumni Section Skeleton -->
        <div class="skeleton-alumni-section skeleton-pulse">
            <div class="skeleton-alumni-info">
                <div class="skeleton-alumni-title"></div>
                <div class="skeleton-alumni-description"></div>
                <div class="skeleton-alumni-stats"></div>
            </div>
            <div class="skeleton-alumni-container">
                <div class="skeleton-alumni-card">
                    <div class="skeleton-alumni-image"></div>
                    <div class="skeleton-alumni-details"></div>
                </div>
                <div class="skeleton-alumni-card">
                    <div class="skeleton-alumni-image"></div>
                    <div class="skeleton-alumni-details"></div>
                </div>
                <div class="skeleton-alumni-card">
                    <div class="skeleton-alumni-image"></div>
                    <div class="skeleton-alumni-details"></div>
                </div>
            </div>
        </div>

        <!-- Gallery Section Skeleton -->
        <div class="skeleton-gallery-section skeleton-pulse">
            <div class="skeleton-gallery-title"></div>
            <div class="skeleton-gallery-menu">
                <div class="skeleton-gallery-filter"></div>
                <div class="skeleton-gallery-filter"></div>
                <div class="skeleton-gallery-filter"></div>
                <div class="skeleton-gallery-filter"></div>
                <div class="skeleton-gallery-filter"></div>
            </div>
            <div class="skeleton-gallery-grid">
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
                <div class="skeleton-gallery-item"></div>
            </div>
        </div>

        <!-- Footer Skeleton -->
        <div class="skeleton-footer">
            <div class="skeleton-footer-container">
                <div class="skeleton-footer-section"></div>
                <div class="skeleton-footer-section"></div>
                <div class="skeleton-footer-section"></div>
                <div class="skeleton-footer-section"></div>
            </div>
        </div>
    </div>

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

            <script>
                document.getElementById("loginButton").addEventListener("click", function() {
                    window.location.href = this.getAttribute("data-url");
                });
            </script>
            @endif
        </div>
    </header>


    <!--Image-SlideShow-Section-->
    <section class="slideshow">
        <div class="my-slideshow">
            <div class="my-slide">
                <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f" alt="University Campus"
                    class="slide-single-image">
            </div>
            <div class="my-slide">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1" alt="University Library"
                    class="slide-single-image">
            </div>
        </div>
        <button class="arrow prev">❮</button>
        <button class="arrow next">❯</button>
        <div class="indicators"></div>
    </section>

<!--Events Card and Notice Board-->
<section class="Events-Notice-Section">
    <div class="notice-board-container">
        <div class="notice-board-main">
            <div class="notice-board">
                <h3>Notice Board</h3>
                <p>Recent Updates & Announcements</p>

                <div class="notice-list">
                    <div class="notice-item">
                        <span class="notice-date">Dec 15, 2023</span>
                        <a href="#" class="notice-link">
                            Registration Open for Winter Alumni Meet 2024
                            <span class="new-badge">New</span>
                        </a>
                    </div>

                    <div class="notice-item">
                        <span class="notice-date">Dec 12, 2023</span>
                        <a href="#" class="notice-link">
                            Shoolini Ranked #1 in Research Quality
                        </a>
                    </div>

                    <div class="notice-item">
                        <span class="notice-date">Dec 10, 2023</span>
                        <a href="#" class="notice-link">
                            Alumni Mentorship Program - Batch 2024
                        </a>
                    </div>

                    <div class="notice-item">
                        <span class="notice-date">Dec 5, 2023</span>
                        <a href="#" class="notice-link">
                            International Conference on AI & ML - Call for Papers
                        </a>
                    </div>

                    <div class="notice-item">
                        <span class="notice-date">Dec 1, 2023</span>
                        <a href="#" class="notice-link">
                            Campus Placement Drive - January 2024 Schedule
                        </a>
                    </div>

                    <div class="notice-item">
                        <span class="notice-date">Nov 28, 2023</span>
                        <a href="#" class="notice-link">
                            New Research Center Inauguration
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dynamic Events Section -->
    <div class="events-detail-cards-box">
        <div class="events-highlights-row1">
            <div class="events-container-main">
                <div class="events-container">
                    @foreach ($events as $event)
                        <div class="event-card">
                            <div class="event-image"
                                style="background-image: url('{{ $event->image_url ?? 'https://via.placeholder.com/500' }}'); background-size: cover;">
                            </div>
                            <div class="event-info">
                                <h3>{{ $event->title }}</h3>
                                <p class="event-description">
                                    {{ $event->description }}
                                </p>
                                <p><strong>Location:</strong> {{ $event->location }}</p>
                                <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="find-event-row2">
            <div class="find-event-left">
                <h2 class="vertical-text">E<br>V<br>E<br>N<br>T<br>S</h2>
            </div>
            <div class="find-event-middle">
                <h4>Explore Upcoming Events</h4>
                <p>
                    Stay informed about exciting opportunities, workshops, meetups, and alumni events
                    happening near you. Don't miss out on valuable experiences.
                </p>
            </div>
            <div class="find-event-right">
                <a href="#">
                    <button class="view-events-button">View All Events</button>
                </a>
            </div>
        </div>
    </div>
</section>

    <!--Shoolini Socials Description and Directors Message-->
    <section class="Welcome-Register-Section">
        <div class="shoolini-socials-intro-container">
            <div class="shoolini-socials-intro">
                <h2>BECOME A MEMBER</h2>
                <p>
                    Become a proud member of the Shoolini Alumni Association and stay connected with your
                    university family.
                    <br>
                    <i><strong>"Connect, Engage, Post, Events"</strong></i>
                    <br>
                    Register to Shoolini Socials Website and become a member.
                    By registering, you'll gain access to exclusive alumni events, alumni mentorship programs,
                    and
                    networking opportunities.

                    <br>
                    Join us today and contribute to the Shoolini legacy.
                </p>
                <a href="https://socialmediawebsite.com" target="_blank" class="register-now-button">Register
                    Now</a>
            </div>
        </div>
        <div class="Directors-Message">
            <div class="director-content">
                <div class="director-image">
                    <img src="{{ asset('images/LandingPage-Image/pk-khosla.webp') }}" alt="Director's Image" class="director-logo">
                    <p>"Message from chancellor"</p>
                    <p id="name">Dr. P.K Khosla</p>
                </div>


                <div class="message-box">
                    <div class="scrolling-message">
                        <p>
                            Warm Greetings to the Shoolini Family,

                            Welcome to the Shoolini Alumni Association, where legacy meets opportunity and
                            connections transcend boundaries. We are delighted to extend a heartfelt invitation
                            to all our alumni to join this dynamic community and continue shaping the story of
                            Shoolini University together.

                            Our alumni are the pride and foundation of our institution, representing excellence
                            and innovation across the globe. This association is more than a network; it is a
                            thriving ecosystem designed to strengthen the bond between past graduates, current
                            students, and the future trailblazers of the Shoolini family.

                            By registering as a member, you become part of an exclusive circle that offers:

                            Participation in mentorship programs to guide and inspire young minds.
                            Access to alumni-only events and opportunities to collaborate with industry leaders.
                            Volunteer initiatives to give back to the community that shaped your journey.
                            Your journey with Shoolini University does not end with your graduation—it evolves.
                            Together, let's inspire greatness, innovate for the future, and empower each other
                            to achieve new heights.

                            Our alumni have made remarkable contributions across diverse industries, leaving an
                            indelible mark worldwide. Now is your chance to reconnect, rediscover, and amplify
                            your impact by joining this extraordinary network.

                            Register today to unlock valuable resources, build lifelong relationships, and
                            contribute to the enduring legacy of Shoolini University.

                            We eagerly await your presence in this vibrant community, where every member plays a
                            pivotal role in shaping our shared future.

                            With warm regards,
                            The Shoolini Alumni Association Team
                        </p>
                    </div>
                    <a href="directors-message.html" class="read-more-button">Read More >></a>
                </div>
            </div>
        </div>
    </section>

    <!--Alumni Stats and Shoolini Social Media Stats-->
    <section class="Stats-Horizontal-Section">
        <div class="alumni-stats">

            <div class="social-post">
                <div class="social-content">
                    <div class="social-image"
                        style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3'); background-size: cover;">
                    </div>
                    <div class="social-text">
                        <h3>Stay Connected with Shoolini University</h3>
                        <p id="tags">UPDATES &#128920; STORIES &#128920; OPPORTUNITIES &#128920; MORE </p>
                        <p>Join our vibrant community of over 50,000+ followers across social media
                            platforms.</p>
                    </div>

                    <div class="social-links">
                        <a href="https://www.facebook.com/ShooliniUniversityOfficial" target="_blank"
                            class="social-link facebook">
                            <i class="fab fa-facebook"></i>
                            <span>facebook</span>
                        </a>
                        <a href="https://twitter.com/ShooliniUniv" target="_blank" class="social-link twitter">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a href="https://www.instagram.com/shooliniuniversity/" target="_blank"
                            class="social-link instagram">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="https://www.linkedin.com/school/shoolini-university/" target="_blank"
                            class="social-link linkedin">
                            <i class="fab fa-linkedin"></i>
                            <span>LinkedIn</span>
                        </a>
                        <a href="https://www.youtube.com/user/ShooliniUniversity" target="_blank"
                            class="social-link youtube">
                            <i class="fab fa-youtube"></i>
                            <span>YouTube</span>
                        </a>
                    </div>

                    <div class="social-stats">
                        <div class="stat">
                            <div class="counter-wrapper">
                                <span class="number" data-target="50">0</span>
                                <span class="plus">K+</span>
                            </div>
                            <span class="label">Followers</span>
                        </div>
                        <div class="stat">
                            <div class="counter-wrapper">
                                <span class="number" data-target="1000">0</span>
                                <span class="plus">+</span>
                            </div>
                            <span class="label">Posts</span>
                        </div>
                        <div class="stat">
                            <div class="counter-wrapper">
                                <span class="number" data-target="100">0</span>
                                <span class="plus">K+</span>
                            </div>
                            <span class="label">Engagements</span>
                        </div>
                    </div>


                </div>
            </div>

            <div class="chapters-batch-box">
                <div class="chapters-row1">
                    <div class="be-a-mentor-container">
                        <div class="be-a-mentor">
                            <div class="mentor-card">
                                <h3>Volunteer</h3>
                                <p>
                                    Join us as a volunteer for AMP and make a meaningful impact! By sharing your
                                    time and skills, you can contribute to exciting projects, gain valuable
                                    experience, and connect with a passionate community. Volunteering is a
                                    chance to grow, learn, and make a difference. Whether you have a few hours
                                    or more, your efforts will help drive positive change. We welcome everyone
                                    willing to lend a helping hand. Sign up today and be a part of something
                                    bigger—your contributions matter!

                                </p>
                            </div>
                        </div>

                        <div class="buttons-container">
                            <button class="AMP-button">Apply Now</button>
                            <button class="AMP-button">Know More</button>
                        </div>
                    </div>

                    <div class="chapters-row1-col2">
                        <div class="chapters-batch-box-col2">
                            <h3>What is the Alumni Mentorship Program?</h3>
                            <p>This program connects alumni with students to guide, inspire, empower and network
                                with them
                                for a brighter future.
                                <br>
                                <strong>AMP</strong> will provide you:
                            </p>
                            <ul>
                                <li>
                                    <strong>One-on-One Mentorship:</strong> Personalized guidance for career and
                                    academics.
                                </li>
                                <li>
                                    <strong>Career Insights:</strong> Real-world knowledge about industries and
                                    roles.
                                </li>
                                <li>
                                    <strong>Networking:</strong> Build connections with professionals and peers.
                                </li>
                                <li>
                                    <strong>Skill Development:</strong> Enhance soft and technical skills.
                                </li>
                                <li>
                                    <strong>Resume Support:</strong> Help with resumes and interview prep.
                                </li>
                            </ul>
                        </div>
                    </div>


                </div>

                <div class="description-chapter-batch-box-row2-col1">
                    <div class="description-chapter-batch-box-row2-col1-text">
                        <div class="heading-intro">
                            <h3>Alumni Mentorship Program</h3>
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <!-- alumni-section.html -->
    <section class="alumni-section">
        <div class="section-container">
            <div class="info-section">
                <h2 class="section-title">Notable Alumni</h2>
                <p class="info-description">
                    Discover our network of exceptional graduates making waves across industries.
                </p>
                <div class="highlight-stat">
                    500+ Global Leaders
                </div>
                <div class="highlight-stat">
                    100+ Fortune 500 Companies
                </div>
                <div class="highlight-stat">
                    45+ Countries Worldwide
                </div>
            </div>

            <div class="alumni-container" id="alumniContainer">
                <div class="alumni-card">
                    <div class="card-image"></div>
                    <div class="alumni-info">
                        <h3 class="alumni-name">Vibhor Tiwari</h3>
                        <p class="alumni-role">Senior Software Engineer</p>
                        <p class="alumni-company">Google, Class of 2018</p>
                        <div class="alumni-contact">
                            <button class="contact-button email-button">
                                <i class="fas fa-envelope"></i>
                            </button>
                            <button class="contact-button linkedin-button">
                                <i class="fas fa-user"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Repeat for other cards -->
            </div>
        </div>
    </section>

    <section id="gallery-area" class="section-padding">
        <div class="container">
            <div class="section-title">
                <h2>Our Gallery</h2>
            </div>

            <div class="gallery-content-wrapper">
                <div class="gallery-menu">
                    <span class="active" data-filter="*">All</span>
                    <span data-filter=".old">Old Memories</span>
                    <span data-filter=".event">Event</span>
                    <span data-filter=".pic">Our Picnic</span>
                    <span data-filter=".recent">Recent</span>
                </div>

                <div class="gallery-gird">
                    <!-- Gallery items -->
                    <div class="col-lg-3 recent event">
                        <div class="single-gallery-item gallery-bg-1">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 old event pic">
                        <div class="single-gallery-item video gallery-bg-2">
                            <a href="https://www.youtube.com/watch?v=BObRw2vXXzA"
                                class="btn btn-video-play video-popup">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 recent pic">
                        <div class="single-gallery-item gallery-bg-3">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 old">
                        <div class="single-gallery-item gallery-bg-4">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 pic event">
                        <div class="single-gallery-item gallery-bg-5">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 old recent">
                        <div class="single-gallery-item gallery-bg-6">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 pic">
                        <div class="single-gallery-item video gallery-bg-7">
                            <a href="https://player.vimeo.com/video/181545195" class="btn btn-video-play video-popup">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 pic recent old">
                        <div class="single-gallery-item gallery-bg-8">
                            <div class="gallery-hvr-wrap">
                                <div class="gallery-hvr-text">
                                    <h4>University Campus</h4>
                                    <p class="gallery-event-date">28 Oct, 2023</p>
                                </div>
                                <a href="/api/placeholder/800/600" class="btn-zoom image-popup">
                                    <i class="fas fa-search-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>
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
