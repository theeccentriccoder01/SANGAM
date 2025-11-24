<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Profile Dashboard</title>
    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    {{-- If you use a Blade layout, replace the boilerplate with @extends/@section as needed --}}

    <!-- LinkedIn-style Header -->
    <header class="header">
        <div class="header-container">
            <div class="nav-pill">
                <div class="logo" title="Sangam" aria-label="Sangam">
                    <span>SANGAM</span>
                </div>

                <div class="header-search">
                    <input type="text" class="search-input" placeholder="Search students, courses, professors...">
                    <div class="search-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg></div>
                </div>

                <nav class="header-nav">
                    <a href="#" class="nav-link active" aria-label="Home">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg>
                        </div>
                        <div class="nav-text">Home</div>
                    </a>
                    <a href="#" class="nav-link" aria-label="Network">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="7" cy="8" r="3"/><circle cx="17" cy="8" r="3"/><path d="M2 20c0-3 2.5-5.5 5.5-5.5h1C12.5 14.5 15 17 15 20"/><path d="M22 20c0-3-2.5-5.5-5.5-5.5H15"/></svg>
                        </div>
                        <div class="nav-text">Network</div>
                        <div class="notification-dot"></div>
                    </a>
                    <a href="#" class="nav-link" aria-label="Learning">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 6.5 12 3l8 3.5-8 3.5L4 6.5Z"/><path d="M6 8v6.5c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5V8"/><path d="M18 10.5c0 1.4-2.7 2.5-6 2.5s-6-1.1-6-2.5"/></svg>
                        </div>
                        <div class="nav-text">Learning</div>
                    </a>
                    <a href="#" class="nav-link" aria-label="Jobs">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M3 7h18v12H3z"/><path d="M8 7V5h8v2"/><path d="M3 12h18"/></svg>
                        </div>
                        <div class="nav-text">Jobs</div>
                    </a>
                    <a href="#" class="nav-link" aria-label="Messaging">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M4 5h16v11H7l-3 3V5Z"/></svg>
                        </div>
                        <div class="nav-text">Messaging</div>
                        <div class="notification-dot"></div>
                    </a>
                    <a href="#" class="nav-link" aria-label="Notifications">
                        <div class="nav-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M6 17h12l-1.5-2V11a4.5 4.5 0 0 0-9 0v4L6 17Z"/><path d="M10 17v1a2 2 0 0 0 4 0v-1"/></svg>
                        </div>
                        <div class="nav-text">Notifications</div>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <div class="main-container">
        <main>
            <!-- Instagram-style Profile Section -->
            <section class="profile-section">
                <div class="profile-header">
                    <div class="profile-avatar-container">
                        <div class="profile-avatar">KC</div>
                        <div class="avatar-badge">✓</div>
                    </div>
                    
                    <div class="profile-info">
                        <h1 class="profile-name">Keshav Chauhan</h1>
                        <p class="profile-username">@keshav_chauhan • Computer Science Student</p>
                        
                        <div class="profile-stats">
                            <div class="stat-item">
                                <span class="stat-number">247</span>
                                <span class="stat-label">posts</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">1,284</span>
                                <span class="stat-label">followers</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">856</span>
                                <span class="stat-label">following</span>
                            </div>
                        </div>
                        
                        <div class="profile-bio">
                            6th semester CS at Shoolini. Full stack + AI projects. Hackathon experience. Based in Himachal Pradesh.
                        </div>
                        
                        <div class="profile-details">
                            <div class="detail-chip">
                                <span class="chip-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="M4 7.5 12 13l8-5.5"/></svg></span>
                                <a href="mailto:keshav@shooliniuniversity.com" class="email-link" title="Send email to Keshav">keshav@shooliniuniversity.com</a>
                            </div>
                            <div class="detail-chip">
                                <span class="chip-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.13 2h3a2 2 0 0 1 2 1.72c.12.81.37 1.6.72 2.34a2 2 0 0 1-.45 2.11L8.09 9.48a16 16 0 0 0 6 6l1.31-1.31a2 2 0 0 1 2.11-.45c.74.35 1.53.6 2.34.72A2 2 0 0 1 22 16.92Z"/></svg></span>
                                +91 98765 43210
                            </div>
                            <div class="detail-chip">
                                <span class="chip-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                                June 15, 2003
                            </div>
                            <div class="detail-chip">
                                <span class="chip-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h6"/></svg></span>
                                SU2021CS045
                            </div>
                        </div>
                        
                        <div class="profile-actions">
                            <button class="btn btn-primary" aria-label="Edit Profile">
                                <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg></span>
                                <span>Edit Profile</span>
                            </button>
                            <button class="btn btn-outline" aria-label="Share Profile">
                                <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M16 6 12 2 8 6"/><path d="M12 2v13"/></svg></span>
                                <span>Share Profile</span>
                            </button>
                            <button class="btn btn-outline" aria-label="Message">
                                <span class="btn-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg></span>
                                <span>Message</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Instagram-style Posts Section -->
            <section class="posts-section">
                <div class="posts-header">
                    <h2 class="posts-title">Posts & Projects</h2>
                    <div class="posts-tabs">
                        <button class="tab-btn active" aria-label="Posts">
                            <span class="tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg></span>
                            <span>Posts</span>
                        </button>
                        <button class="tab-btn" aria-label="Reels">
                            <span class="tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2" ry="2"/><path d="m10 9 5 3-5 3V9Z"/></svg></span>
                            <span>Reels</span>
                        </button>
                        <button class="tab-btn" aria-label="Tagged">
                            <span class="tab-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11.5V3h8.5L21 12.5l-8.5 8.5L3 11.5Z"/><path d="M9 7h.01"/></svg></span>
                            <span>Tagged</span>
                        </button>
                    </div>
                </div>
                
                <div class="tab-panels">
                    <div class="posts-grid tab-panel" data-tab="posts" style="display:grid;">
                        {{-- Update image paths to public/images (example below) --}}
                        <div class="post-item project-post">
                            <img src="{{ asset('images/silhouette-deer-with-horns-orange-sunset.jpg') }}" alt="ML Project Demo cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">💻</div>
                                <div class="post-title">ML Project Demo</div>
                                <div class="post-subtitle">Image Classification</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 142</div>
                                <div class="post-stat">💬 28</div>
                                <div class="post-stat">🔄 15</div>
                            </div>
                        </div>
                        
                        <div class="post-item achievement-post">
                            <img src="{{ asset('images/colleagues-working-together-project.jpg') }}" alt="Hackathon Winner cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">🏆</div>
                                <div class="post-title">Hackathon Winner</div>
                                <div class="post-subtitle">TechFest 2024</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 289</div>
                                <div class="post-stat">💬 67</div>
                                <div class="post-stat">🔄 34</div>
                            </div>
                        </div>
                        
                        <div class="post-item code-post">
                            <img src="{{ asset('images/man-with-tablet-learning-make-robot-close-up.jpg') }}" alt="React Component cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">⚡</div>
                                <div class="post-title">React Component</div>
                                <div class="post-subtitle">Open Source</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 95</div>
                                <div class="post-stat">💬 23</div>
                                <div class="post-stat">🔄 18</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/Screenshot-2025-09-02-070812.png') }}" alt="Study Session cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">📚</div>
                                <div class="post-title">Study Session</div>
                                <div class="post-subtitle">Database Design</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 67</div>
                                <div class="post-stat">💬 12</div>
                                <div class="post-stat">🔄 8</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/Screenshot-2025-08-19-012915.png') }}" alt="Graduation Prep cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">🎓</div>
                                <div class="post-title">Graduation Prep</div>
                                <div class="post-subtitle">Final Semester</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 198</div>
                                <div class="post-stat">💬 45</div>
                                <div class="post-stat">🔄 22</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/silhouette-deer-with-horns-orange-sunset.jpg') }}" alt="Campus Life cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">🌟</div>
                                <div class="post-title">Campus Life</div>
                                <div class="post-subtitle">Beautiful Day</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 156</div>
                                <div class="post-stat">💬 31</div>
                                <div class="post-stat">🔄 19</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/Screenshot-2025-08-19-012915.png') }}" alt="Research Work cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">🔬</div>
                                <div class="post-title">Research Work</div>
                                <div class="post-subtitle">AI Ethics Paper</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 234</div>
                                <div class="post-stat">💬 56</div>
                                <div class="post-stat">🔄 28</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/Screenshot-2025-08-15-163123.png') }}" alt="Team Project cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">👥</div>
                                <div class="post-title">Team Project</div>
                                <div class="post-subtitle">Web Development</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 127</div>
                                <div class="post-stat">💬 34</div>
                                <div class="post-stat">🔄 16</div>
                            </div>
                        </div>
                        
                        <div class="post-item">
                            <img src="{{ asset('images/Screenshot-2025-08-19-012847.png') }}" alt="Goals 2024 cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <div class="post-content">
                                <div class="post-icon">🎯</div>
                                <div class="post-title">Goals 2024</div>
                                <div class="post-subtitle">Career Plans</div>
                            </div>
                            <div class="post-overlay">
                                <div class="post-stat">❤️ 89</div>
                                <div class="post-stat">💬 18</div>
                                <div class="post-stat">🔄 12</div>
                            </div>
                        </div>
                    </div>
                    <!-- Reels Panel -->
                    <div class="tab-panel reels-panel" data-tab="reels" style="display:none;">
                        <div class="reels-grid">
                            <div class="reel-item">
                                <video src="https://www.w3schools.com/html/mov_bbb.mp4" muted loop preload="metadata"></video>
                                <div class="reel-overlay">Intro to My Lab Setup</div>
                            </div>
                            <div class="reel-item">
                                <video src="https://www.w3schools.com/html/movie.mp4" muted loop preload="metadata"></video>
                                <div class="reel-overlay">Campus Tour Clip</div>
                            </div>
                            <div class="reel-item">
                                <video src="https://www.w3schools.com/html/mov_bbb.mp4" muted loop preload="metadata"></video>
                                <div class="reel-overlay">Code Time-lapse</div>
                            </div>
                        </div>
                    </div>
                    <!-- Tagged Panel -->
                    <div class="tab-panel tagged-panel" data-tab="tagged" style="display:none;">
                        <div class="tagged-grid">
                            <div class="tagged-item">📌 Collaborative Hackathon</div>
                            <div class="tagged-item">📌 Group Study Meetup</div>
                            <div class="tagged-item">📌 AI Ethics Workshop</div>
                            <div class="tagged-item">📌 Open Source Sprint</div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- LinkedIn-style Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-header">
                    <div class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><path d="M12 7v5l3 2"/></svg></div>
                    <div class="sidebar-title">Skills & Endorsements</div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">JavaScript</span>
                        <span class="progress-value">24 endorsements</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 90%"></div>
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">React</span>
                        <span class="progress-value">18 endorsements</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 85%"></div>
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">Python</span>
                        <span class="progress-value">31 endorsements</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 95%"></div>
                    </div>
                </div>
                
                <div class="progress-item">
                    <div class="progress-header">
                        <span class="progress-label">Machine Learning</span>
                        <span class="progress-value">12 endorsements</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 70%"></div>
                    </div>
                </div>
            </div>

            <div class="sidebar-card">
                <div class="sidebar-header">
                    <div class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/></svg></div>
                    <div class="sidebar-title">Recent Activity</div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-avatar" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 4h11v6h6v10H4z"/><path d="M15 4v6h6"/><path d="M8 12h8"/><path d="M8 16h5"/></svg></div>
                    <div class="activity-content">
                        <div class="activity-title">Posted ML Project Update</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-avatar" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><path d="M12 7v5l3 2"/></svg></div>
                    <div class="activity-content">
                        <div class="activity-title">Completed Web Dev Quiz</div>
                        <div class="activity-time">1 day ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-avatar" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="8" cy="10" r="3"/><circle cx="17" cy="10" r="3"/><path d="M2 20c0-3.5 3-6.5 6.5-6.5h.75"/><path d="M22 20c0-3.5-3-6.5-6.5-6.5h-.75"/></svg></div>
                    <div class="activity-content">
                        <div class="activity-title">Joined Study Group</div>
                        <div class="activity-time">3 days ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-avatar" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 4h8v2a4 4 0 0 0 4 4h0l-1 5a6 6 0 0 1-6 5v0a6 6 0 0 1-6-5L4 10h0a4 4 0 0 0 4-4V4Z"/><path d="M12 18v4"/><path d="M9 22h6"/></svg></div>
                    <div class="activity-content">
                        <div class="activity-title">Won Hackathon</div>
                        <div class="activity-time">1 week ago</div>
                    </div>
                </div>
            </div>

            <div class="sidebar-card">
                <div class="sidebar-header">
                    <div class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="8" cy="10" r="3"/><circle cx="17" cy="10" r="3"/><path d="M2 20c0-3.5 3-6.5 6.5-6.5h.75"/><path d="M22 20c0-3.5-3-6.5-6.5-6.5h-.75"/></svg></div>
                    <div class="sidebar-title">People You May Know</div>
                </div>
                
                <ul class="suggested-connections">
                    <li class="connection-item">
                        <div class="connection-avatar">PK</div>
                        <div class="connection-info">
                            <div class="connection-name">Priya Kapoor</div>
                            <div class="connection-role">Web Developer • Alumni</div>
                        </div>
                        <button class="connect-btn">Connect</button>
                    </li>
                    
                    <li class="connection-item">
                        <div class="connection-avatar">RG</div>
                        <div class="connection-info">
                            <div class="connection-name">Rahul Gupta</div>
                            <div class="connection-role">AI Researcher • 7th Sem</div>
                        </div>
                        <button class="connect-btn">Connect</button>
                    </li>
                    
                    <li class="connection-item">
                        <div class="connection-avatar">SM</div>
                        <div class="connection-info">
                            <div class="connection-name">Sarah Miller</div>
                            <div class="connection-role">Data Scientist • Faculty</div>
                        </div>
                        <button class="connect-btn">Connect</button>
                    </li>
                </ul>

            </div>
        </aside>
    </div>

    <!-- Right-side Edit Drawer -->
    <div class="drawer-overlay" id="drawerOverlay" aria-hidden="true"></div>
    <aside class="edit-drawer" id="editDrawer" aria-hidden="true" aria-labelledby="editDrawerTitle" role="dialog">
        <div class="drawer-header">
            <h3 id="editDrawerTitle">Edit Profile</h3>
            <button class="drawer-close" id="drawerCloseBtn" aria-label="Close editor">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="drawer-body">
            <section class="form-section">
                <h4 class="section-title">Profile Info</h4>
                <div class="form-group">
                    <label for="displayName">Display name</label>
                    <input type="text" id="displayName" placeholder="Your name">
                </div>
                <div class="form-two-col">
                    <div class="form-group">
                        <label for="avatarUrl">Profile picture URL</label>
                        <input type="url" id="avatarUrl" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label for="avatarFile">Or upload image</label>
                        <input type="file" id="avatarFile" accept="image/*">
                    </div>
                </div>
                <div class="form-group">
                    <label>Preview</label>
                    <div id="avatarPreview" style="display:flex;align-items:center;gap:10px;">
                        <div style="width:56px;height:56px;border-radius:50%;overflow:hidden;background:var(--secondary);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-light);font-weight:700;">KC</div>
                        <small style="color:var(--text-light)">This is how it will appear.</small>
                    </div>
                </div>
                <div class="form-two-col">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" placeholder="keshav_chauhan">
                    </div>
                    <div class="form-group">
                        <label for="headline">Headline</label>
                        <input type="text" id="headline" placeholder="Computer Science Student">
                    </div>
                </div>
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" rows="4" placeholder="Write a short bio..."></textarea>
                </div>
            </section>

            <section class="form-section">
                <h4 class="section-title">Contact & Details</h4>
                <div class="form-two-col">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" placeholder="name@example.com">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" placeholder="+91 98765 43210">
                    </div>
                </div>
                <div class="form-two-col">
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="text" id="dob" placeholder="June 15, 2003">
                    </div>
                    <div class="form-group">
                        <label for="studentId">Student ID</label>
                        <input type="text" id="studentId" placeholder="SU2021CS045">
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h4 class="section-title">Add Post</h4>
                <div class="form-group">
                    <label for="postTitle">Title</label>
                    <input type="text" id="postTitle" placeholder="Post title">
                </div>
                <div class="form-group">
                    <label for="postSubtitle">Subtitle</label>
                    <input type="text" id="postSubtitle" placeholder="Short description">
                </div>
                <div class="form-two-col">
                    <div class="form-group">
                        <label for="postIcon">Icon</label>
                        <select id="postIcon">
                            <option>💻</option>
                            <option>🏆</option>
                            <option>⚡</option>
                            <option>📚</option>
                            <option>🎓</option>
                            <option>🌟</option>
                            <option>🔬</option>
                            <option>👥</option>
                            <option>🎯</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="postImageUrl">Image URL</label>
                        <input type="url" id="postImageUrl" placeholder="https://...">
                    </div>
                </div>
                <div class="form-group">
                    <label for="postCredit">Image Credit (optional)</label>
                    <input type="text" id="postCredit" placeholder="Photographer / Source URL">
                </div>
                <div class="form-group">
                    <label for="postFile">Or upload image</label>
                    <input type="file" id="postFile" accept="image/*">
                </div>
                <div class="form-actions-inline">
                    <button class="btn btn-primary" id="addPostBtn" type="button">Add to Posts</button>
                </div>
            </section>
        </div>
        <div class="drawer-footer">
            <button class="btn btn-outline" id="cancelEditBtn" type="button">Cancel</button>
            <button class="btn btn-primary" id="saveEditBtn" type="button">Save Changes</button>
        </div>
    </aside>

    {{-- Scripts --}}
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
