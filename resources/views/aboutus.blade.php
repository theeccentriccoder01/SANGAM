<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SANGAM - Shoolini University's alumni, faculty and student network fostering growth, mentorship, collaboration and lifelong connections." />
    <link rel="canonical" href="{{ url('/aboutus') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Squada+One&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/aboutus.css') }}">
    <title>About Us - Shoolini University</title>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "SANGAM - Shoolini Alumni Network",
            "url": "{{ url('/') }}",
            "logo": "{{ asset('images/Logo/newlogo.png') }}",
            "sameAs": [
                "https://www.facebook.com/shooliniuniversity",
                "https://www.linkedin.com/school/shoolini-university/",
                "https://twitter.com/shooliniuniv",
                "https://www.instagram.com/shooliniuniversity/"
            ],
            "department": {
                "@type": "AlumniOrganization",
                "name": "Shoolini University Alumni"
            }
        }
        </script>
</head>
<body>
    <a class="skip-link" href="#mainContent">Skip to main content</a>
    @include('partials.marketing-header')

    <main id="mainContent">
        <!-- Hero Section with Animation -->
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="animated-title">SANGAM</h1>
                <p class="hero-subtitle">Shoolini Alumni Network for Growth, Association and Mentorship</p>
                <div class="hero-buttons">
                    <a href="#about" class="hero-btn">Learn More</a>
                    <a href="#join" class="hero-btn accent">Join Now</a>
                </div>
            </div>
            <div class="hero-overlay"></div>
        </section>

        <!-- About Section with Card Design -->
        <section id="about" class="about-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Welcome to SANGAM</h2>
                    <div class="title-underline"></div>
                </div>

                <div class="about-card">
                    <div class="about-content">
                        <p>SANGAM is the social platform where faculty, alumni, and students of Shoolini University can connect and collaborate. Our mission is to foster growth, association, and mentorship among all members of the Shoolini community.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Purpose Section with Visual Elements -->
        <section class="purpose-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Our Purpose</h2>
                    <div class="title-underline"></div>
                </div>

                <div class="purpose-content">
                    <div class="purpose-image">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="purpose-text">
                        <p>SANGAM was created to strengthen the bonds within the Shoolini University community. We aim to provide a platform for networking, knowledge sharing, and career development. Through SANGAM, we facilitate meaningful connections between current students, alumni, and faculty, ensuring a continued exchange of ideas, experiences, and opportunities.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Join Section with Icons -->
        <section class="why-join-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Why Join SANGAM?</h2>
                    <div class="title-underline"></div>
                </div>

                <ul class="benefits-grid" role="list">
                    <li class="benefit-item">
                        <div class="benefit-icon"><i class="fas fa-network-wired" aria-hidden="true"></i></div>
                        <h3>Connect</h3>
                        <p>Network with alumni, faculty, and students</p>
                    </li>
                    <li class="benefit-item">
                        <div class="benefit-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
                        <h3>Grow</h3>
                        <p>Access career resources and opportunities</p>
                    </li>
                    <li class="benefit-item">
                        <div class="benefit-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                        <h3>Associate</h3>
                        <p>Participate in events and discussions</p>
                    </li>
                    <li class="benefit-item">
                        <div class="benefit-icon"><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i></div>
                        <h3>Mentor</h3>
                        <p>Share your expertise with current students</p>
                    </li>
                    <li class="benefit-item">
                        <div class="benefit-icon"><i class="fas fa-graduation-cap" aria-hidden="true"></i></div>
                        <h3>Learn</h3>
                        <p>Stay updated on university news and achievements</p>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Stats Section with Animation -->
        <section class="stats-section">
            <div class="section-container">
                <div class="stats-container" aria-describedby="statsDesc">
                    <div id="statsDesc" class="visually-hidden">Key network metrics</div>
                    <div class="stat-item" data-count="500" aria-label="Over 500 mentorship connections formed">
                        <div class="stat-number" aria-hidden="true">500+</div>
                        <div class="stat-label">Mentorship Connections</div>
                    </div>
                    <div class="stat-item" data-count="100" aria-label="Over 100 annual events organized">
                        <div class="stat-number" aria-hidden="true">100+</div>
                        <div class="stat-label">Annual Events</div>
                    </div>
                    <div class="stat-item" data-count="50" aria-label="Over 50 industry partnerships established">
                        <div class="stat-number" aria-hidden="true">50+</div>
                        <div class="stat-label">Industry Partnerships</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section with Improved Cards -->
        <section class="teams-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Our Team</h2>
                    <div class="title-underline"></div>
                </div>

                <!-- Project Administrator -->
                <h3 class="team-category">Project Administrator</h3>
                <div class="leader-container">
                    <div class="team-leader">
                        <div class="member-image-container">
                            <img loading="lazy" src="{{ asset('images/AboutUs-Image/Pankaj sir.png') }}" alt="Photo of Dr. Pankaj Vaidya, Project Administrator">
                        </div>
                        <div class="member-info">
                            <h3>Dr. Pankaj Vaidya</h3>
                            <p class="member-role">Project Administrator</p>
                            <p class="member-description">Dr. Pankaj Vaidya is not only the Project Administrator but also our Head of Department (HOD). He has supported and inspired us throughout the project, providing invaluable guidance and leadership. His unwavering support and belief in us gave us the opportunity to bring our ideas to life.</p>
                        </div>
                    </div>
                </div>

                <!-- Technical Advisors -->
                <div class="team-section">
                    <h3 class="team-category">Technical Advisors</h3>
                    <div class="team-grid">
                        <!-- Anurag Sir -->
                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/anurag-rana.jpg') }}" alt="Anurag Rana - Technical Advisor">
                            </div>
                            <h4>Anurag Sir</h4>
                            <p>Assisted with the technical aspects of the project, ensuring smooth execution and addressing complex challenges.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>

                        <!-- Nitesh Sir -->
                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/nitesh-sharma.jpg') }}" alt="Nitesh Sharma - Project Visionary & Technical Advisor">
                            </div>
                            <h4>Nitesh Sir</h4>
                            <p>Project Visionary: Led the overall project vision, conceptualized ideas, and provided strategic direction.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>

                        <!-- Anjali Ma'am -->
                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/AnjaliThakur.jpeg') }}" alt="Anjali Thakur - Faculty Relations">
                            </div>
                            <h4>Anjali Ma'am</h4>
                            <p>Helped maintain strong relationships between faculty and students, facilitating effective communication and collaboration.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Core Team Members -->
                <div class="team-section">
                    <h3 class="team-category">Core Team</h3>
                    <div class="team-grid">
                        <!-- Row 1 -->
                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/Mrizuu.jpg') }}" alt="Mrizzu - Cybersecurity Lead">
                            </div>
                            <h4>Mrizzu</h4>
                            <p>Mrizzu served as the Cybersecurity Lead, ensuring the project's security architecture was robust and resilient. He was responsible for implementing security best practices, conducting vulnerability assessments, and safeguarding user data throughout the development lifecycle.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                            </div>
                        </div>

                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/Kavlin.jpg') }}" alt="Kavlin - Documentation Lead">
                            </div>
                            <h4>Kavlin</h4>
                            <p>Kavlin took the lead on documentation, meticulously recording every technical, design, and operational decision made during the project. Her work ensured clear communication across teams and laid the foundation for scalability and future development efforts.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-behance"></i></a>
                            </div>
                        </div>

                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/Vibhor.jpeg') }}" alt="Vibhor - Project Manager & Technical Head">
                            </div>
                            <h4>Vibhor</h4>
                            <p>Vibhor acted as the Project Manager and Technical Head, overseeing backend development and ensuring seamless technical execution. He was responsible for the core server-side functionalities, system architecture decisions, and maintaining overall project coherence and direction.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/Yash.jpeg') }}" alt="Yash - Backend Operator & Tester">
                            </div>
                            <h4>Yash</h4>
                            <p>Yash contributed as a Backend Operator and Tester, supporting backend module development and leading the system testing phase. His role was pivotal in validating core functionalities, identifying edge cases, and ensuring a stable and high-performing application.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                            </div>
                        </div>

                        <div class="team-member">
                            <div class="member-image">
                                <img loading="lazy" src="{{ asset('images/AboutUs-Image/Keshav.jpg') }}" alt="Keshav - UI/UX Lead">
                            </div>
                            <h4>Keshav</h4>
                            <p>Keshav led the UI/UX Design initiatives, ensuring that every page, interaction, and user journey was visually cohesive and intuitive. He focused on crafting a user-centric design language that elevated both usability and aesthetic quality across devices.</p>
                            <div class="member-social">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                    </div>
                </div>


        <!-- Roles Section with Improved Layout -->
        <section class="roles-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Our Community Roles</h2>
                    <div class="title-underline"></div>
                </div>

                <div class="roles-container">
                    <div class="role-card">
                        <div class="role-header">
                            <i class="fas fa-user-tie"></i>
                            <h3>Member Opportunities</h3>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-check-circle"></i> Mentor students and young alumni</li>
                            <li><i class="fas fa-check-circle"></i> Participate in virtual and physical events</li>
                            <li><i class="fas fa-check-circle"></i> Share success stories and experiences</li>
                            <li><i class="fas fa-check-circle"></i> Create networking opportunities</li>
                            <li><i class="fas fa-check-circle"></i> Contribute to community discussions</li>
                        </ul>
                    </div>

                    <div class="role-card">
                        <div class="role-header">
                            <i class="fas fa-hands-helping"></i>
                            <h3>How SANGAM Supports You</h3>
                        </div>
                        <ul class="role-list">
                            <li><i class="fas fa-check-circle"></i> Career development resources</li>
                            <li><i class="fas fa-check-circle"></i> Networking events and webinars</li>
                            <li><i class="fas fa-check-circle"></i> Access to the SANGAM member directory</li>
                            <li><i class="fas fa-check-circle"></i> Exclusive member benefits and discounts</li>
                            <li><i class="fas fa-check-circle"></i> Continuous learning opportunities</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section with Improved Look -->
        <section class="values-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Our Core Values</h2>
                    <div class="title-underline"></div>
                </div>

                <ul class="values-container" role="list">
                    <li class="value-box">
                        <div class="value-icon"><i class="fas fa-users" aria-hidden="true"></i></div>
                        <div class="value-content">
                            <h3>Community</h3>
                            <p>Fostering a strong, supportive network of Shoolini members</p>
                        </div>
                    </li>
                    <li class="value-box">
                        <div class="value-icon"><i class="fas fa-lightbulb" aria-hidden="true"></i></div>
                        <div class="value-content">
                            <h3>Growth</h3>
                            <p>Promoting personal and professional development</p>
                        </div>
                    </li>
                    <li class="value-box">
                        <div class="value-icon"><i class="fas fa-handshake" aria-hidden="true"></i></div>
                        <div class="value-content">
                            <h3>Collaboration</h3>
                            <p>Encouraging partnerships and knowledge sharing</p>
                        </div>
                    </li>
                    <li class="value-box">
                        <div class="value-icon"><i class="fas fa-chart-line" aria-hidden="true"></i></div>
                        <div class="value-content">
                            <h3>Innovation</h3>
                            <p>Driving progress through creative ideas and solutions</p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- CTA Section with Gradient Background -->
        <section id="join" class="cta-section">
            <div class="cta-container">
                <h2>Get Involved</h2>
                <p>Join SANGAM today and become part of a vibrant community dedicated to growth, association, and mentorship.</p>
                <button class="cta-button">Join SANGAM</button>
            </div>
        </section>
    </main>

    @include('partials.marketing-footer')

    <script>
            // Ensure shared UI utilities are available (toast, modal)
            (function injectUtils(){
                function needs(src){ return !document.querySelector('script[src*="'+src+'"]'). } 
                if(needs('/js/utils/toast.js')){ var s=document.createElement('script'); s.src='{{ asset('js/utils/toast.js') }}'; document.body.appendChild(s); }
                if(needs('/js/utils/modal.js')){ var s2=document.createElement('script'); s2.src='{{ asset('js/utils/modal.js') }}'; document.body.appendChild(s2); }
            })();

        // Optimize Scroll Effect
        window.addEventListener('scroll', () => {
            requestAnimationFrame(() => {
                const header = document.querySelector('.header');
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        });

        // Animation for stats counter
    const statItems = document.querySelectorAll('.stat-item');

        const animateStats = () => {
            statItems.forEach(item => {
                const numberEl = item.querySelector('.stat-number');
                if(!numberEl) return;
                const targetValue = parseInt(numberEl.textContent);
                let currentValue = 0;
                const duration = 2000; // 2 seconds
                const increment = Math.ceil(targetValue / (duration / 20));

                const counter = setInterval(() => {
                    currentValue += increment;
                    if (currentValue >= targetValue) {
                        numberEl.textContent = targetValue + '+';
                        item.setAttribute('aria-label', item.getAttribute('aria-label') || (targetValue + ' total'));
                        clearInterval(counter);
                    } else {
                        numberEl.textContent = currentValue + '+';
                    }
                }, 20);
            });
        };

        // Start animation when the element comes into view
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Dynamic year (header/footer)
        (function(){
            const y = new Date().getFullYear();
            const text = `Copyright ©${y} Shoolini Foundation of Life Sciences and Business Management`;
            const el1 = document.getElementById('copyrightYear');
            if(el1){ el1.textContent = text; }
            const el2 = document.getElementById('copyrightYearFooter');
            if(el2){ el2.textContent = text; }
        })();

        // Toggle menu function (enhanced for accessibility)
        (function(){
            const nav = document.getElementById('primaryNav');
            const btn = document.getElementById('navToggle');
            function toggleMenu(){
                if(!nav || !btn) return;
                const showing = nav.classList.toggle('show');
                btn.setAttribute('aria-expanded', showing ? 'true' : 'false');
            }
            if(btn){ btn.addEventListener('click', toggleMenu); }
            // Close nav when focus leaves and ESC pressed
            document.addEventListener('keyup', e=>{ if(e.key === 'Escape' && nav && nav.classList.contains('show')) toggleMenu(); });
        })();
    </script>
</body>
</html>

