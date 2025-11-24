<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Mentorship Platform</title>

    <!-- Shared social header styles -->
    <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mentorship.css') }}">

    <!-- Icons used by the shared header -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <!-- CSRF for any interactive features in header/search -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    {{-- Global site navbar (red theme) --}}
    @include('components.social.header')

    <div class="mentorship-page">

    <div class="container">
        <!-- Top in-page search -->
        <div class="hero-search hero-search-inline">
            <div class="search-input-wrap">
                <input id="mentor-search" class="search-input" type="search" placeholder="Search mentors, programs, or tags..." />
                <svg class="search-icon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="21" y2="21"/></svg>
            </div>
            @php $type = optional(Auth::user())->user_type; @endphp
            @if(in_array(strtolower((string)$type), ['faculty','alumni'], true))
                <button id="become-mentor" class="become-mentor">Become a Mentor</button>
            @endif
        </div>


        <div class="main-content">
            <aside class="sidebar">
                <h3>Filter Mentors</h3>

                <div class="filter-group">
                    <label for="faculty">Faculty</label>
                    <select id="faculty">
                        <option value="">All Faculties</option>
                        <option value="engineering">Engineering</option>
                        <option value="business">Business</option>
                        <option value="sciences">Sciences</option>
                        <option value="arts">Arts & Humanities</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="type">Mentor Type</label>
                    <select id="type">
                        <option value="">All Types</option>
                        <option value="faculty">Faculty</option>
                        <option value="alumni">Alumni</option>
                        <option value="industry">Industry Professional</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="topic">Topic</label>
                    <select id="topic">
                        <option value="">All Topics</option>
                        <option value="career">Career Guidance</option>
                        <option value="research">Research</option>
                        <option value="entrepreneurship">Entrepreneurship</option>
                        <option value="academic">Academic Writing</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="availability">Availability</label>
                    <select id="availability">
                        <option value="">Any Time</option>
                        <option value="immediate">Available Now</option>
                        <option value="week">Within a Week</option>
                        <option value="month">Within a Month</option>
                    </select>
                </div>
            </aside>

            <main>
                <div class="results-header">
                    <h2>Available Mentorship Programs</h2>
                    <p>24 mentors available • Filter to find your perfect match</p>
                </div>

                <div class="mentorship-grid">
                    <div class="mentor-card" data-faculty="engineering" data-type="faculty" data-topic="career" data-availability="immediate">
                        <div class="mentor-avatar">DR</div>
                        <div class="card-content">
                            <h3 class="program-title">Career Guidance in AI</h3>
                            <p class="mentor-name">Dr. Rachel Chen</p>
                            <div class="expertise-tags">
                                <span class="tag">Machine Learning</span>
                                <span class="tag">Career Planning</span>
                                <span class="tag">Industry Insights</span>
                            </div>
                            <p class="duration">8 weeks • 1 hour/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>

                    <div class="mentor-card" data-faculty="sciences" data-type="faculty" data-topic="research" data-availability="week">
                        <div class="mentor-avatar">MS</div>
                        <div class="card-content">
                            <h3 class="program-title">Research Paper Writing</h3>
                            <p class="mentor-name">Prof. Michael Stevens</p>
                            <div class="expertise-tags">
                                <span class="tag">Academic Writing</span>
                                <span class="tag">Publication</span>
                                <span class="tag">Research Methods</span>
                            </div>
                            <p class="duration">6 weeks • 90 min/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>

                    <div class="mentor-card" data-faculty="business" data-type="alumni" data-topic="entrepreneurship" data-availability="month">
                        <div class="mentor-avatar">SP</div>
                        <div class="card-content">
                            <h3 class="program-title">Entrepreneurship Basics</h3>
                            <p class="mentor-name">Sarah Patel (Alumni)</p>
                            <div class="expertise-tags">
                                <span class="tag">Startup Strategy</span>
                                <span class="tag">Business Plans</span>
                                <span class="tag">Funding</span>
                            </div>
                            <p class="duration">10 weeks • 2 hours/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>

                    <div class="mentor-card" data-faculty="engineering" data-type="faculty" data-topic="career" data-availability="immediate">
                        <div class="mentor-avatar">JL</div>
                        <div class="card-content">
                            <h3 class="program-title">Data Science Career Path</h3>
                            <p class="mentor-name">Dr. James Liu</p>
                            <div class="expertise-tags">
                                <span class="tag">Data Analytics</span>
                                <span class="tag">Python</span>
                                <span class="tag">Career Strategy</span>
                            </div>
                            <p class="duration">12 weeks • 1.5 hours/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>

                    <div class="mentor-card" data-faculty="sciences" data-type="faculty" data-topic="academic" data-availability="week">
                        <div class="mentor-avatar">AK</div>
                        <div class="card-content">
                            <h3 class="program-title">Graduate School Prep</h3>
                            <p class="mentor-name">Dr. Anna Kowalski</p>
                            <div class="expertise-tags">
                                <span class="tag">Applications</span>
                                <span class="tag">Test Prep</span>
                                <span class="tag">Essay Writing</span>
                            </div>
                            <p class="duration">8 weeks • 1 hour/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>

                    <div class="mentor-card" data-faculty="engineering" data-type="alumni" data-topic="career" data-availability="month">
                        <div class="mentor-avatar">TB</div>
                        <div class="card-content">
                            <h3 class="program-title">Software Engineering Career</h3>
                            <p class="mentor-name">Tom Bradley (Alumni)</p>
                            <div class="expertise-tags">
                                <span class="tag">Coding Interviews</span>
                                <span class="tag">Tech Industry</span>
                                <span class="tag">Project Management</span>
                            </div>
                            <p class="duration">6 weeks • 2 hours/week</p>
                            <button class="request-btn">Request Mentorship</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>


    <script src="{{ asset('js/mentorship.js') }}"></script>
    </div>
</body>
</html>
