// SAA Connect - College Social Platform JavaScript
// Instagram-style interactions with LinkedIn professionalism

class SAAConnect {
    constructor() {
        this.isInitialized = false;
        this.doubleTapTimer = null;
        this.animations = new Map();
        this.init();
    }

    // Simple HTML escape helper
    escapeHtml(str) {
        return String(str).replace(/[&<>"]|'/g, function (c) {
            return ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[c];
        });
    }

    init() {
        if (this.isInitialized) return;

        this.setupEventListeners();
        this.initializeAnimations();
        this.setupIntersectionObserver();
        this.isInitialized = true;

        console.log('SAA Connect initialized successfully');
    }

    setupEventListeners() {
        // Post interactions
        this.setupPostInteractions();

        // Search functionality
        this.setupSearch();

        // Navigation
        this.setupNavigation();

        // Profile interactions
        this.setupProfileInteractions();

        // Real-time updates
        this.setupRealtimeUpdates();

        // Story functionality
        this.setupStoryViewer();
        this.setupStoriesScroll();
    }

    setupPostInteractions() {
        document.addEventListener('click', (e) => {
            // Handle double-tap likes on post media
            // Disabled: server handles like UX; avoid conflict
            // if (e.target.closest('.post-media-container')) {
            //     this.handleDoubleTapLike(e);
            // }

            // Handle like button clicks (support both legacy .post-action and current .action-pill)
            if (e.target.closest('.post-action[data-action="like"], .action-pill[data-action="like"]')) {
                // If server-managed like button exists on this post, skip local handling
                const card = e.target.closest('.post-card');
                if (card && card.querySelector('.post-action.like-button[data-action="like-server"]')) {
                    return;
                }
                this.handleLikeAction(e);
            }

            // Handle comment button clicks
            if (e.target.closest('.post-action[data-action="comment"], .action-pill[data-action="comment"]')) {
                // If server-managed comment-focus exists, let it handle focusing
                const card = e.target.closest('.post-card');
                if (card && card.querySelector('.post-action[data-action="comment-focus"]')) {
                    return;
                }
                this.handleCommentAction(e);
            }

            // Handle share button clicks
            if (e.target.closest('.post-action[data-action="share"], .action-pill[data-action="share"]')) {
                this.handleShareAction(e);
            }

            // Handle connect button clicks
            if (e.target.closest('.connect-btn')) {
                this.handleConnectAction(e);
            }
        });

        // Setup double-tap detection for mobile
        let lastTap = 0;
        document.addEventListener('touchend', (e) => {
            const currentTime = new Date().getTime();
            const tapLength = currentTime - lastTap;

            if (tapLength < 500 && tapLength > 0) {
                // Disabled double-tap like to avoid conflicts with server UX
                // if (e.target.closest('.post-media-container')) {
                //     e.preventDefault();
                //     this.handleDoubleTapLike(e);
                // }
            }
            lastTap = currentTime;
        });
    }

    handleDoubleTapLike(e) {
        // Disabled by server-managed UX
        return;
        const postCard = e.target.closest('.post-card');
        const mediaContainer = e.target.closest('.post-media-container');

        if (!postCard || !mediaContainer) return;

        // Prevent default double-tap zoom
        e.preventDefault();

        // Get tap coordinates relative to media container
        const rect = mediaContainer.getBoundingClientRect();
        const x = (e.clientX || e.touches?.[0]?.clientX || rect.width / 2) - rect.left;
        const y = (e.clientY || e.touches?.[0]?.clientY || rect.height / 2) - rect.top;

        // Create heart animation
        this.createHeartAnimation(mediaContainer, x, y);

        // Create particle effect
        this.createParticleEffect(mediaContainer, x, y);

        // Update like state
        this.toggleLikeState(postCard, true);

        // Add ripple effect
        this.createRippleEffect(mediaContainer, x, y);

        // Haptic feedback on mobile
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }

        // Get post ID for potential backend integration
        const postId = postCard.dataset.postId;
        console.log('Double-tap like on post:', postId);
    }

    createHeartAnimation(container, x, y) {
        const heart = document.createElement('div');
        heart.className = 'double-tap-heart';
        heart.innerHTML = '❤️';
        heart.style.left = x + 'px';
        heart.style.top = y + 'px';
        heart.style.transform = 'translate(-50%, -50%)';

        // Random animation variant
        const variants = ['heart-animation-1', 'heart-animation-2', 'heart-animation-3'];
        heart.classList.add(variants[Math.floor(Math.random() * variants.length)]);

        container.appendChild(heart);

        // Remove after animation
        setTimeout(() => {
            heart.remove();
        }, 1600);
    }

    createParticleEffect(container, x, y) {
        const particleSystem = document.createElement('div');
        particleSystem.className = 'particle-system';
        particleSystem.style.left = x + 'px';
        particleSystem.style.top = y + 'px';

        // Create multiple particles
        const particleCount = 8;
        const colors = ['particle-red', 'particle-pink', 'particle-white'];

        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = `particle ${colors[Math.floor(Math.random() * colors.length)]}`;

            // Random direction and distance
            const angle = (360 / particleCount) * i + Math.random() * 45;
            const distance = 40 + Math.random() * 30;
            const dx = Math.cos(angle * Math.PI / 180) * distance;
            const dy = Math.sin(angle * Math.PI / 180) * distance;

            particle.style.setProperty('--dx', dx + 'px');
            particle.style.setProperty('--dy', dy + 'px');

            particleSystem.appendChild(particle);
        }

        container.appendChild(particleSystem);

        // Remove after animation
        setTimeout(() => {
            particleSystem.remove();
        }, 1000);
    }

    createRippleEffect(container, x, y) {
        const ripple = document.createElement('div');
        ripple.className = 'ripple-effect';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.transform = 'translate(-50%, -50%)';

        container.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    handleLikeAction(e) {
        e.preventDefault();
        const button = e.target.closest('.post-action, .action-pill, .like-button');
        const postCard = button.closest('.post-card');
        const postId = button.dataset.postId || postCard.dataset.postId;

        this.toggleLikeState(postCard);
        this.animateButton(button);

        // Log for backend integration
        console.log('Like button clicked for post:', postId);

        // Here you would make an API call to update the like status
        // Example: this.updateLikeStatus(postId, isLiked);
    } toggleLikeState(postCard, isDoubleTap = false) {
        const likeButton = postCard.querySelector('.post-action[data-action="like"]');
        const likeCount = postCard.querySelector('.like-count');
        const isLiked = likeButton.classList.contains('liked');

        if (!isLiked || isDoubleTap) {
            // Like the post
            likeButton.classList.add('liked');
            likeButton.querySelector('.lucide').innerHTML = `
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            `;

            if (likeCount) {
                // Respect server DOM shape: update only numeric span if present
                const num = likeCount.querySelector('.like-number');
                const currentCount = num ? parseInt(num.textContent) || 0 : parseInt(likeCount.textContent) || 0;
                const newVal = currentCount + 1;
                if (num) num.textContent = String(newVal); else likeCount.textContent = String(newVal);
            }

            // Create floating heart
            if (isDoubleTap) {
                this.createFloatingHeart(postCard);
            }

        } else {
            // Unlike the post
            likeButton.classList.remove('liked');
            likeButton.querySelector('.lucide').innerHTML = `
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            `;

            if (likeCount) {
                const num = likeCount.querySelector('.like-number');
                const currentCount = num ? parseInt(num.textContent) || 0 : parseInt(likeCount.textContent) || 0;
                const newVal = Math.max(0, currentCount - 1);
                if (num) num.textContent = String(newVal); else likeCount.textContent = String(newVal);
            }
        }
    }

    createFloatingHeart(postCard) {
        const floatingContainer = document.createElement('div');
        floatingContainer.className = 'floating-hearts';

        const heart = document.createElement('div');
        heart.className = 'floating-heart';
        heart.innerHTML = '❤️';
        heart.style.right = Math.random() * 20 + 'px';

        floatingContainer.appendChild(heart);
        postCard.appendChild(floatingContainer);

        setTimeout(() => {
            floatingContainer.remove();
        }, 3000);
    }

    handleCommentAction(e) {
        e.preventDefault();
        const button = e.target.closest('.post-action');
        this.animateButton(button);

        // Show comment input or focus existing one
        const postCard = button.closest('.post-card');
        this.showCommentInput(postCard);
    }

    handleShareAction(e) {
        e.preventDefault();
        const button = e.target.closest('.post-action, .action-pill');
        this.animateButton(button);

        // Show share options
        this.showShareOptions(button);
    }

    handleConnectAction(e) {
        e.preventDefault();
        const button = e.target;
        const userId = button.dataset.userId;

        // Animate button press
        button.classList.add('btn-press');
        setTimeout(() => button.classList.remove('btn-press'), 100);

        // Show loading state
        const originalText = button.textContent;
        button.innerHTML = '<div class="loading-spinner"></div>';
        button.disabled = true;

        // Log for backend integration
        console.log('Connect request for user:', userId);

        // Simulate API call - replace with actual backend call
        setTimeout(() => {
            button.innerHTML = '<div class="success-check"></div>';
            setTimeout(() => {
                button.textContent = 'Connected';
                button.style.background = 'var(--text-secondary)';
                button.disabled = true;
            }, 600);
        }, 1500);

        // Here you would make an API call to send connection request
        // Example: this.sendConnectionRequest(userId);
    } animateButton(button) {
        button.classList.add('btn-press');
        setTimeout(() => button.classList.remove('btn-press'), 100);
    }

    showCommentInput(postCard) {
        let commentSection = postCard.querySelector('.comment-section');

        if (!commentSection) {
            commentSection = document.createElement('div');
            commentSection.className = 'comment-section slide-in-up';
            const meAvatar = document.querySelector('.post-creator-avatar')?.src || '/images/avatar5.png';
            commentSection.innerHTML = `
                <div class="comment-input-container">
            <img src="${meAvatar}" alt="Your avatar" class="comment-avatar" onerror="this.onerror=null;this.src='/images/avatar5.png'">
                    <input type="text" class="comment-input" placeholder="Write a comment...">
                    <button class="comment-submit" type="button">
                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 2L11 13"/>
                            <path d="M22 2l-7 20-4-9-9-4 20-7z"/>
                        </svg>
                    </button>
                </div>
            `;

            postCard.appendChild(commentSection);
        }

        const input = commentSection.querySelector('.comment-input');
        input.focus();
    }

    showShareOptions(button) {
        // Create share modal
        const modal = document.createElement('div');
        modal.className = 'share-modal fade-in';
        const postId = button?.dataset?.postId || button?.closest('.post-card')?.dataset?.postId || '';
        let shareUrl = window.location.href;
        try {
            if (postId) shareUrl = `${window.location.origin}${window.location.pathname}#post-${postId}`;
        } catch (_) { /* noop */ }
        modal.innerHTML = `
            <div class="share-content">
                <h3>Share Post</h3>
                <div class="share-options">
                    <button class="share-option" data-platform="linkedin">
                        <svg class="lucide" width="20" height="20" viewBox="0 0 24 24">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                            <rect x="2" y="9" width="4" height="12"/>
                            <circle cx="4" cy="4" r="2"/>
                        </svg>
                        LinkedIn
                    </button>
                    <button class="share-option" data-platform="copy">
                        <svg class="lucide" width="20" height="20" viewBox="0 0 24 24">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                        Copy Link
                    </button>
                </div>
                <button class="close-modal">×</button>
            </div>
        `;

        document.body.appendChild(modal);

        // Close modal handlers
        modal.querySelector('.close-modal').onclick = () => modal.remove();
        modal.onclick = (e) => {
            if (e.target === modal) modal.remove();
        };

        // Share option handlers
        modal.querySelectorAll('.share-option').forEach(option => {
            option.onclick = () => {
                const platform = option.dataset.platform;
                this.executeShare(platform, postId, shareUrl);
                modal.remove();
            };
        });
    }

    executeShare(platform, postId, shareUrl) {
        const currentUrl = shareUrl || window.location.href;

        const recordShare = () => {
            try {
                if (!postId) return;
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                // Use session-auth friendly web route
                fetch(`/posts/${encodeURIComponent(postId)}/share`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                }).then(r => r.json().catch(() => null)).then((res) => {
                    if (res && res.success) {
                        // Optionally update shares count in UI if present
                        const card = document.querySelector(`.post-card[data-post-id="${postId}"]`);
                        const sharesEl = card?.querySelector('.shares-count, [data-role="shares-count"]');
                        if (sharesEl && typeof res.shares_count !== 'undefined') {
                            sharesEl.textContent = String(res.shares_count);
                            sharesEl.setAttribute('data-count', String(res.shares_count));
                        }
                        // Update ARIA label
                        const shareBtn = card?.querySelector('.post-actions-bar [data-action="share"]');
                        if (shareBtn && typeof res.shares_count !== 'undefined') {
                            const c = parseInt(res.shares_count, 10) || 0;
                            shareBtn.setAttribute('aria-label', `Share (${c})`);
                        }
                    }
                }).catch(() => {});
            } catch (_) { }
        };

        switch (platform) {
            case 'linkedin': {
                recordShare();
                window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`);
                break;
            }
            case 'copy': {
                recordShare();
                const doToast = (msg) => {
                    try { window.SangamUI?.toast?.success(msg); }
                    catch { try { this.showToast(msg); } catch { alert(msg); } }
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(currentUrl).then(() => doToast('Link copied to clipboard!')).catch(() => doToast('Copy failed. URL in address bar.'));
                } else {
                    doToast('Copy not supported. Use the address bar URL.');
                }
                break;
            }
            default: {
                // Fallback to Web Share API if available
                try {
                    if (navigator.share) {
                        recordShare();
                        navigator.share({ title: document.title, url: currentUrl }).catch(() => {});
                    }
                } catch (_) {}
            }
        }
    }

    showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'toast bounce-in';
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent-red);
            color: white;
            padding: 12px 24px;
            border-radius: var(--radius-lg);
            font-weight: 500;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'fadeOut 0.3s ease-out forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    setupSearch() {
        const searchInput = document.querySelector('.search-input');
        if (!searchInput) return;

        let searchTimeout;

        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();

            if (query.length > 2) {
                searchTimeout = setTimeout(() => {
                    this.performSearch(query);
                }, 300);
            } else {
                this.clearSearchResults();
            }
        });

        // Clear search on escape
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                searchInput.value = '';
                this.clearSearchResults();
                searchInput.blur();
            }
        });
    }

    performSearch(query) {
        console.log('Searching for:', query);
        // Implement actual search functionality here
        // This would typically make an API call
    }

    clearSearchResults() {
        const existingResults = document.querySelector('.search-results');
        if (existingResults) {
            existingResults.remove();
        }
    }

    setupNavigation() {
        // Handle navigation icon clicks
        document.querySelectorAll('.nav-icon[data-action]').forEach(icon => {
            icon.addEventListener('click', (e) => {
                const action = icon.dataset.action;
                const href = icon.getAttribute('href');

                // Allow native navigation when a valid href exists, except for notifications which is a dropdown
                const hasHref = !!href && href !== '#';
                if (hasHref && action !== 'notifications') {
                    return; // let the browser navigate
                }

                // Otherwise handle SPA behavior
                e.preventDefault();

                // Toggle active state for SPA-only icons
                document.querySelectorAll('.nav-icon[data-action]').forEach(i => i.classList.remove('active'));
                icon.classList.add('active');

                this.handleNavigation(action);
            });
        });
    }

    handleNavigation(action) {
        switch (action) {
            case 'home':
                this.loadFeed();
                break;
            case 'network':
                this.loadNetwork();
                break;
            case 'jobs':
                this.loadJobs();
                break;
            case 'messaging':
                this.loadMessages();
                break;
            case 'notifications':
                this.loadNotifications();
                break;
        }
    }

    setupProfileInteractions() {
        // Handle profile preview only on content avatars, not the header nav avatar
        document.querySelectorAll('.post-author-avatar, .profile-card-avatar').forEach(avatar => {
            avatar.addEventListener('click', (e) => {
                const userId = avatar.dataset.userId;
                if (userId) {
                    this.showProfilePreview(userId, e.target);
                }
            });
        });
    }

    showProfilePreview(userId, triggerElement) {
        // Create profile preview modal
        const modal = document.createElement('div');
        modal.className = 'profile-preview-modal fade-in';
        modal.innerHTML = `
            <div class="profile-preview-content">
                <div class="profile-preview-header">
                    <img src="/images/avatar5.png" alt="Profile" class="preview-avatar">
                    <div class="preview-info">
                        <h3 class="preview-name">Loading...</h3>
                        <p class="preview-title">Loading...</p>
                    </div>
                    <button class="preview-close">×</button>
                </div>
                <div class="preview-stats">
                    <div class="stat">
                        <strong>0</strong>
                        <span>Connections</span>
                    </div>
                    <div class="stat">
                        <strong>0</strong>
                        <span>Posts</span>
                    </div>
                </div>
                <div class="preview-actions">
                    <button class="connect-btn">Connect</button>
                    <button class="message-btn">Message</button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Position modal near trigger element
        const rect = triggerElement.getBoundingClientRect();
        const modalContent = modal.querySelector('.profile-preview-content');
        modalContent.style.top = (rect.bottom + 10) + 'px';
        modalContent.style.left = rect.left + 'px';

        // Close handlers
        modal.querySelector('.preview-close').onclick = () => modal.remove();
        modal.onclick = (e) => {
            if (e.target === modal) modal.remove();
        };

        // Load profile data
        this.loadProfileData(userId, modal);
    }

    // Utility methods for backend integration
    updateLikeStatus(postId, isLiked) {
        // This method would make an API call to update like status
        console.log(`Updating like status for post ${postId}: ${isLiked ? 'liked' : 'unliked'}`);

        // Example API call structure:
        // fetch(`/api/posts/${postId}/like`, {
        //     method: isLiked ? 'POST' : 'DELETE',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ post_id: postId })
        // });
    }

    sendConnectionRequest(userId) {
        // This method would make an API call to send connection request
        console.log(`Sending connection request to user ${userId}`);

        // Example API call structure:
        // fetch('/api/connections/request', {
        //     method: 'POST',
        //     headers: { 'Content-Type': 'application/json' },
        //     body: JSON.stringify({ user_id: userId })
        // });
    }

    loadProfileData(userId, modal) {
        // This method would fetch user profile data from API
        console.log(`Loading profile data for user ${userId}`);

        // Simulate API call - replace with actual backend call
        setTimeout(() => {
            const profileData = {
                name: 'Student Name',
                title: 'Computer Science Student',
                connections: 142,
                posts: 23,
                avatar: '/images/avatars/avatar-1.svg'
            };

            this.updateProfileModal(modal, profileData);
        }, 500);

        // Example API call structure:
        // fetch(`/api/users/${userId}/profile`)
        //     .then(response => response.json())
        //     .then(data => this.updateProfileModal(modal, data));
    }

    updateProfileModal(modal, profileData) {
        const nameEl = modal.querySelector('.preview-name');
        const titleEl = modal.querySelector('.preview-title');
        const avatarEl = modal.querySelector('.preview-avatar');
        const connectionsEl = modal.querySelector('.stat:first-child strong');
        const postsEl = modal.querySelector('.stat:last-child strong');

        if (nameEl) nameEl.textContent = profileData.name;
        if (titleEl) titleEl.textContent = profileData.title;
        if (avatarEl) avatarEl.src = profileData.avatar;
        if (connectionsEl) connectionsEl.textContent = profileData.connections;
        if (postsEl) postsEl.textContent = profileData.posts;
    }

    // Utility methods
    loadFeed() {
        console.log('Loading feed...');
        // This would fetch posts from API
        // fetch('/api/posts/feed').then(response => response.json()).then(data => this.renderPosts(data));
    }

    loadNetwork() {
        console.log('Loading network...');
        // This would fetch network data from API
        // fetch('/api/network').then(response => response.json()).then(data => this.renderNetwork(data));
    }

    loadJobs() {
        console.log('Loading jobs...');
        // This would fetch job listings from API
        // fetch('/api/jobs').then(response => response.json()).then(data => this.renderJobs(data));
    }

    loadMessages() {
        console.log('Loading messages...');
        // This would fetch messages from API
        // fetch('/api/messages').then(response => response.json()).then(data => this.renderMessages(data));
    }

    loadNotifications() {
        console.log('Loading notifications...');
        // This would fetch notifications from API
        // fetch('/api/notifications').then(response => response.json()).then(data => this.renderNotifications(data));
    }

    setupRealtimeUpdates() {
        // Simulate real-time updates
        setInterval(() => {
            this.updateNotificationBadges();
        }, 30000);
    }

    updateNotificationBadges() {
        const badges = document.querySelectorAll('.nav-badge');
        badges.forEach(badge => {
            const count = parseInt(badge.textContent) || 0;
            if (Math.random() > 0.8) { // 20% chance of new notification
                badge.textContent = count + 1;
                badge.classList.add('pulse-notification');
                setTimeout(() => badge.classList.remove('pulse-notification'), 1500);
            }
        });
    }

    initializeAnimations() {
        // Stagger animation for initial load
        document.querySelectorAll('.post-card, .suggestion-item, .nav-item').forEach((el, index) => {
            el.classList.add('stagger-item');
            el.style.animationDelay = (index * 0.1) + 's';
        });
    }

    setupIntersectionObserver() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });

        // Observe elements that should animate on scroll
        document.querySelectorAll('.post-card, .profile-card, .suggestions-card').forEach(el => {
            el.classList.add('reveal');
            observer.observe(el);
        });
    } setupRealtimeUpdates() {
        // Simulate real-time updates
        setInterval(() => {
            this.updateNotificationBadges();
        }, 30000);
    }

    updateNotificationBadges() {
        const badges = document.querySelectorAll('.nav-badge');
        badges.forEach(badge => {
            const count = parseInt(badge.textContent) || 0;
            if (Math.random() > 0.8) { // 20% chance of new notification
                badge.textContent = count + 1;
                badge.classList.add('pulse-notification');
                setTimeout(() => badge.classList.remove('pulse-notification'), 1500);
            }
        });
    }

    initializeAnimations() {
        // Stagger animation for initial load
        document.querySelectorAll('.post-card, .suggestion-item, .nav-item').forEach((el, index) => {
            el.classList.add('stagger-item');
            el.style.animationDelay = (index * 0.1) + 's';
        });
    }

    setupIntersectionObserver() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });

        // Observe elements that should animate on scroll
        document.querySelectorAll('.post-card, .profile-card, .suggestions-card').forEach(el => {
            el.classList.add('reveal');
            observer.observe(el);
        });
    }

    // Utility methods
    loadFeed() { console.log('Loading feed...'); }
    loadNetwork() { console.log('Loading network...'); }
    loadJobs() { console.log('Loading jobs...'); }
    loadMessages() { console.log('Loading messages...'); }
    loadNotifications() { console.log('Loading notifications...'); }

    // Story functionality
    setupStoryViewer() {
        // Add click handlers for story cards
        const storyCards = document.querySelectorAll('.story-card');

        // Initialize viewed state from localStorage (by id), migrate old map by names
        const viewedKey = 'saa.story.viewed';
        let viewedMap = {};
        try { viewedMap = JSON.parse(localStorage.getItem(viewedKey) || '{}') || {}; } catch (_) { viewedMap = {}; }

        // Migrate old storage keyed by names if detected: move flags to id when name/id pair matches
        try {
            const keys = Object.keys(viewedMap || {});
            if (keys.some(k => isNaN(Number(k)) && typeof k === 'string')) {
                storyCards.forEach(card => {
                    const id = card.getAttribute('data-story-id');
                    const name = (card.querySelector('.story-text')?.textContent || '').trim();
                    if (id && name && viewedMap[name] && !viewedMap[id]) viewedMap[id] = true;
                });
                // Clean non-id keys
                Object.keys(viewedMap).forEach(k => { if (isNaN(Number(k)) && !/^d-/.test(k)) delete viewedMap[k]; });
                localStorage.setItem(viewedKey, JSON.stringify(viewedMap));
            }
        } catch (_) { }

        // Apply viewed ring based on id when available; fallback to name for safety
        storyCards.forEach(card => {
            const id = card.getAttribute('data-story-id');
            const name = (card.querySelector('.story-text')?.textContent || '').trim();
            const ring = card.querySelector('.story-profile-pic');
            const viewed = (id && viewedMap[id]) || (!id && name && viewedMap[name]);
            if (ring && viewed) { ring.classList.remove('unviewed'); ring.classList.add('viewed'); }
        });

        // Click to open and persist viewed
        storyCards.forEach((card, idx) => {
            card.addEventListener('click', (e) => {
                e.preventDefault();
                this.openStoryViewer(card, idx);
                const id = card.getAttribute('data-story-id');
                const name = (card.querySelector('.story-text')?.textContent || '').trim();
                const ring = card.querySelector('.story-profile-pic');
                if (ring) { ring.classList.remove('unviewed'); ring.classList.add('viewed'); }
                try {
                    if (id) viewedMap[id] = true; else if (name) viewedMap[name] = true;
                    localStorage.setItem(viewedKey, JSON.stringify(viewedMap));
                } catch (_) { }
            });
            // Keyboard open support
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); card.click(); }
            });
        });

        // Create buttons functionality (replaces add-story-card)
        const createStoryBtn = document.querySelector('.btn-create-story');
        if (createStoryBtn) {
            createStoryBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.openStoryCreator();
            });
        }
        // Delegated fallback in case direct binding misses due to late DOM changes
        document.addEventListener('click', (e) => {
            const btn = e.target && e.target.closest && e.target.closest('.btn-create-story');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();
            try { this.openStoryCreator(); } catch(_) {}
        });
        const createPostBtn = document.querySelector('.btn-create-post');
        if (createPostBtn) {
            createPostBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.openPostCreator();
            });
        }

        // Tap-to-flip for create card on mobile/touch: toggle flipped class on .flip-inner
        const createCard = document.querySelector('.story-create-card .flip-inner');
        if (createCard) {
            const toggleFlip = (ev) => {
                // Ignore clicks coming from buttons on the back face
                if (ev.target.closest && ev.target.closest('.story-create-btn')) return;
                createCard.classList.toggle('flipped');
            };
            const host = document.querySelector('.story-create-card');
            if (host) {
                host.addEventListener('click', toggleFlip);
                host.addEventListener('keyup', (ev) => { if (ev.key === 'Enter' || ev.key === ' ') { toggleFlip(ev); } });
                host.setAttribute('tabindex', '0');
                host.setAttribute('role', 'button');
                host.setAttribute('aria-label', 'Create');
            }
        }
    }

    openPostCreator() {
        // Build modal DOM
        const overlay = document.createElement('div');
        overlay.className = 'post-creator-overlay';
        const modal = document.createElement('div');
        modal.className = 'post-creator-modal';

        // Modal Inner HTML
        modal.innerHTML = `
            <div class="pcm-header">
                <div class="pcm-title">Create post</div>
                <div class="pcm-actions">
                    <button class="pcm-drafts-btn" type="button">Drafts</button>
                    <button class="pcm-close" type="button" aria-label="Close">×</button>
                </div>
            </div>
            <div class="pcm-body">
                <div class="pcm-row">
                    <label class="pcm-label">Visibility</label>
                    <div class="pcm-visibility">
                        <label><input type="radio" name="pcm-visibility" value="public" checked> Public</label>
                        <label><input type="radio" name="pcm-visibility" value="followers"> Followers</label>
                        <label><input type="radio" name="pcm-visibility" value="private"> Private</label>
                    </div>
                </div>

                <div class="pcm-tabs" role="tablist">
                    <button class="pcm-tab active" data-tab="text" role="tab">Text</button>
                    <button class="pcm-tab" data-tab="media" role="tab">Images & Video</button>
                </div>

                <form id="modal-create-post-form" class="pcm-form" enctype="multipart/form-data">
                    <div class="pcm-row">
                        <div class="pcm-title-wrap">
                            <input id="pcm-title" class="pcm-title-input" maxlength="300" placeholder="Title*" required />
                            <span class="pcm-counter" id="pcm-title-count">0/300</span>
                        </div>
                    </div>

                    <div class="pcm-row">
                        <div class="pcm-tags" id="pcm-tags"></div>
                        <input id="pcm-tag-input" class="pcm-tag-input" placeholder="Add tags" />
                    </div>

                    <div class="pcm-toolbar">
                        <button type="button" data-cmd="bold"><b>B</b></button>
                        <button type="button" data-cmd="italic"><i>I</i></button>
                        <button type="button" data-cmd="strikeThrough"><s>S</s></button>
                        <span class="pcm-sep"></span>
                        <button type="button" data-cmd="insertUnorderedList">• List</button>
                        <button type="button" data-cmd="insertOrderedList">1. List</button>
                        <div class="pcm-flex"></div>
                    </div>

                    <div class="pcm-editor-wrap" data-tab="text">
                        <div id="pcm-editor" class="pcm-editor" contenteditable="true" placeholder="Body text (optional)"></div>
                    </div>

                    <div class="pcm-media-wrap" data-tab="media" style="display:none">
                        <input type="file" id="pcm-file" accept="image/*,video/*" style="display:none" />
                        <div class="pcm-media-drop" id="pcm-media-drop">
                            <p>Click or drag-and-drop to add an image or video</p>
                            <button type="button" id="pcm-pick-file" class="pcm-pick">Choose file</button>
                        </div>
                        <div id="pcm-media-preview" class="pcm-media-preview" style="display:none"></div>
                    </div>


                    <div class="pcm-footer">
                        <button type="button" class="pcm-secondary" id="pcm-save-draft">Save Draft</button>
                        <div class="pcm-flex"></div>
                        <button type="submit" class="pcm-primary" id="pcm-submit">Post</button>
                    </div>
                </form>
            </div>
        `;

        const container = document.createElement('div');
        container.className = 'post-creator-container';
        container.appendChild(modal);

        // Close helpers
        const closeModal = () => { try { container.remove(); } catch { } try { overlay.remove(); } catch { } document.body.style.overflow = ''; };
        // Close handlers
        overlay.addEventListener('click', closeModal);
        modal.querySelector('.pcm-close').addEventListener('click', closeModal);

        const onKey = (e) => { if (e.key === 'Escape') { closeModal(); window.removeEventListener('keydown', onKey); } };
        window.addEventListener('keydown', onKey);

        document.body.appendChild(overlay);
        document.body.appendChild(container);
        document.body.style.overflow = 'hidden';

        // Initialize interactions inside modal
        const titleInput = modal.querySelector('#pcm-title');
        const titleCount = modal.querySelector('#pcm-title-count');
        const tagInput = modal.querySelector('#pcm-tag-input');
        const tagsDiv = modal.querySelector('#pcm-tags');
        const tabs = Array.from(modal.querySelectorAll('.pcm-tab'));
        const editor = modal.querySelector('#pcm-editor');
        const pickFile = modal.querySelector('#pcm-pick-file');
        const fileInput = modal.querySelector('#pcm-file');
        const mediaDrop = modal.querySelector('#pcm-media-drop');
        const mediaPreview = modal.querySelector('#pcm-media-preview');
        const form = modal.querySelector('#modal-create-post-form');

        // Counters
        const updateTitleCount = () => { titleCount.textContent = `${titleInput.value.length}/300`; };
        titleInput.addEventListener('input', updateTitleCount); updateTitleCount();

        // Tags
        const tags = [];
        const renderTags = () => {
            tagsDiv.innerHTML = '';
            tags.forEach((t, i) => {
                const chip = document.createElement('span');
                chip.className = 'pcm-tag';
                chip.textContent = t;
                const x = document.createElement('button');
                x.type = 'button'; x.className = 'pcm-tag-x'; x.textContent = '×';
                x.onclick = () => { tags.splice(i, 1); renderTags(); };
                chip.appendChild(x); tagsDiv.appendChild(chip);
            });
        };
        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                const v = tagInput.value.trim().replace(/,$/, '');
                if (v) { tags.push(v); renderTags(); tagInput.value = ''; }
            }
        });

        // Tabs
        const showTab = (name) => {
            tabs.forEach(btn => btn.classList.toggle('active', btn.dataset.tab === name));
            modal.querySelector('.pcm-editor-wrap').style.display = (name === 'text') ? '' : 'none';
            modal.querySelector('.pcm-media-wrap').style.display = (name === 'media') ? '' : 'none';
        };
        tabs.forEach(btn => !btn.disabled && btn.addEventListener('click', () => showTab(btn.dataset.tab)));

        // Toolbar with active state highlight
        const toolbarButtons = Array.from(modal.querySelectorAll('.pcm-toolbar [data-cmd]'));
        const updateToolbarState = () => {
            toolbarButtons.forEach(btn => {
                const cmd = btn.getAttribute('data-cmd');
                let active = false;
                try { active = document.queryCommandState(cmd); } catch { active = false; }
                btn.classList.toggle('active', !!active);
            });
        };
        toolbarButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const cmd = btn.getAttribute('data-cmd');
                editor.focus(); document.execCommand(cmd, false, null);
                updateToolbarState();
            });
        });
        // Keep state updated while typing/selection changes inside editor
        ['keyup', 'mouseup', 'input', 'focus'].forEach(ev => editor.addEventListener(ev, updateToolbarState));
        // Initialize state
        setTimeout(updateToolbarState, 0);
        document.addEventListener('selectionchange', () => {
            // Only update if selection is inside our editor
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0) return;
            const anchor = sel.anchorNode;
            if (anchor && modal.contains(anchor)) updateToolbarState();
        });

        // Media picking/preview (media tab retained)
        const showPreview = (file) => {
            mediaPreview.innerHTML = '';
            let el;
            if (file.type.startsWith('image/')) { el = document.createElement('img'); el.className = 'pcm-media-img'; }
            else { el = document.createElement('video'); el.className = 'pcm-media-video'; el.controls = true; }
            el.src = URL.createObjectURL(file);
            mediaPreview.appendChild(el); mediaPreview.style.display = '';
        };
        pickFile.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => { const f = fileInput.files && fileInput.files[0]; if (f) showPreview(f); });
        ;['dragover', 'drop'].forEach(ev => mediaDrop.addEventListener(ev, (e) => { e.preventDefault(); }));
        mediaDrop.addEventListener('drop', (e) => { const f = e.dataTransfer.files && e.dataTransfer.files[0]; if (f) { fileInput.files = e.dataTransfer.files; showPreview(f); } });

        // Drafts
        const draftsKey = 'saa_post_drafts';
        const saveDraftBtn = modal.querySelector('#pcm-save-draft');
        const draftsBtn = modal.querySelector('.pcm-drafts-btn');
        const loadDrafts = () => { try { return JSON.parse(localStorage.getItem(draftsKey) || '[]'); } catch { return []; } };
        const saveDrafts = (arr) => { try { localStorage.setItem(draftsKey, JSON.stringify(arr)); } catch { } };
        saveDraftBtn.addEventListener('click', () => {
            const draft = {
                id: 'd' + Date.now(),
                title: titleInput.value.trim(),
                content: editor.innerHTML,
                tags: [...tags],
                visibility: modal.querySelector('input[name="pcm-visibility"]:checked')?.value || 'public',
                link: ''
            };
            const arr = loadDrafts(); arr.unshift(draft); saveDrafts(arr);
            try { window.SangamUI?.toast?.success('Draft saved'); }
            catch { try { this.showToast('Draft saved'); } catch { alert('Draft saved'); } }
        });
        draftsBtn.addEventListener('click', () => {
            const arr = loadDrafts();
            const list = document.createElement('div'); list.className = 'pcm-drafts-list';
            list.innerHTML = `<div class="pcm-drafts-head"><strong>Drafts</strong><button type="button" class="pcm-drafts-close">×</button></div>`;
            const body = document.createElement('div'); body.className = 'pcm-drafts-body';
            if (arr.length === 0) { body.innerHTML = '<p>No drafts found.</p>'; }
            arr.forEach(d => {
                const item = document.createElement('div'); item.className = 'pcm-draft-item';
                item.innerHTML = `<div class="pcm-draft-title">${(d.title || '(untitled)').slice(0, 60)}</div><div class="pcm-draft-meta">${d.visibility} · ${d.tags.join(', ')}</div>`;
                item.addEventListener('click', () => {
                    titleInput.value = d.title || ''; updateTitleCount();
                    editor.innerHTML = d.content || '';
                    tags.splice(0, tags.length, ...d.tags || []); renderTags();
                    modal.querySelector(`input[name="pcm-visibility"][value="${d.visibility || 'public'}"]`)?.click();
                    // link field removed
                    list.remove();
                });
                body.appendChild(item);
            });
            list.appendChild(body);
            modal.appendChild(list);
            list.querySelector('.pcm-drafts-close').addEventListener('click', () => list.remove());
        });

        // Submit - integrate with server and feed
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!titleInput.value.trim()) { alert('Title is required'); return; }

            // Determine content from rich editor only
            const bodyContent = editor.innerHTML.trim();

            // Build request
            const requestData = new FormData();
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            requestData.append('_token', csrfToken);
            // Send title separately; body as content
            requestData.append('title', titleInput.value.trim());
            requestData.append('content', bodyContent);
            requestData.append('visibility', modal.querySelector('input[name="pcm-visibility"]:checked')?.value || 'public');
            // Backend expects 'friends' not 'followers'
            const visEl = modal.querySelector('input[name="pcm-visibility"]:checked');
            if (visEl) {
                const raw = visEl.value;
                requestData.set('visibility', raw === 'followers' ? 'friends' : raw);
            }
            const file = fileInput.files && fileInput.files[0];
            if (file) requestData.append('media', file);

            // Find endpoint from existing form if present
            const existingForm = document.getElementById('create-post-form');
            const actionUrl = existingForm?.getAttribute('action') || '/posts';

            const submitBtn = modal.querySelector('#pcm-submit');
            const originalText = submitBtn.textContent; submitBtn.textContent = 'Posting...'; submitBtn.disabled = true;

            const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            const xhr = new XMLHttpRequest();
            xhr.addEventListener('load', () => {
                submitBtn.textContent = originalText; submitBtn.disabled = false;
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data.success) {
                            const post = data.post;
                            const feed = document.querySelector('.center-feed');
                            const postEl = document.createElement('article');
                            postEl.className = 'post-card hover-lift';
                            postEl.dataset.postId = post.id; postEl.id = `post-${post.id}`;
                            postEl.innerHTML = `
                                <header class="post-header" style="position: relative;">
            <img src="${post.user.profile_picture_url || post.user.avatar || '/images/avatar5.png'}" alt="${post.user.name}" class="post-author-avatar" data-user-id="${post.user.id}" onerror="this.onerror=null;this.src='${window.location.origin}/images/avatar5.png'">
                                    <div class="post-author-info">
                                        <div class="post-author-line">
                                            <a href="#" class="post-author-name">${this.escapeHtml(post.user.name)}</a>
                                            ${post.user.user_type ? '<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">' + this.escapeHtml(post.user.user_type) + '</span>' : ''}
                                            ${post.user.department ? '<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">' + this.escapeHtml(post.user.department) + '</span>' : ''}
                                        </div>
                                    </div>
                                    <span class="post-timestamp">just now</span>
                                    <button class="post-menu" aria-haspopup="true" aria-expanded="false">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="1"/>
                                            <circle cx="19" cy="12" r="1"/>
                                            <circle cx="5" cy="12" r="1"/>
                                        </svg>
                                    </button>
                                    <div class="post-menu-dropdown" data-menu-for="${post.id}" style="display:none; position:absolute; right:8px; top:36px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1),0 4px 6px -4px rgba(0,0,0,0.1); z-index:50; min-width:160px;">
                                        <button class="post-delete-action" data-post-id="${post.id}" style="display:block; width:100%; text-align:left; padding:10px 12px; background:#fff; border:none; cursor:pointer; color:#b91c1c;">Delete Post</button>
                                    </div>
                                </header>
                                <div class="post-content" data-post-id="${post.id}" style="position: relative;">
                                    ${post.title ? `<h3 class=\"post-title\">${this.escapeHtml(post.title)}</h3>` : ''}
                                    ${post.content ? `<div class=\"post-text\"></div>` : ''}
                                    ${post.image ? `
                                    <div class="post-media">
                                        <div class="post-media-container zoomable-image">
                                            <img src="${post.image}" alt="Post image" class="post-image">
                                        </div>
                                    </div>` : ''}
                                </div>
                                <div class="post-actions-bar">
                                    <button class="action-pill like-button" data-action="like-server" data-liked="false" data-post-id="${post.id}" aria-label="Like (0)" aria-pressed="false">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                        <span class="like-count" data-count="0"><span class="like-number">0</span></span>
                                    </button>
                                    <button class="action-pill" data-action="comment-focus" data-post-id="${post.id}" aria-label="Comments (0)">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        <span class="comment-count" data-count="0">0</span>
                                    </button>
                                    <button class="action-pill" data-action="share" data-post-id="${post.id}" aria-label="Share (0)">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16,6 12,2 8,6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                                        <span class="pill-text">Share</span>
                                        <span class="shares-count" data-count="0">0</span>
                                    </button>
                                </div>
                                <div class="comments-section" data-post-id="${post.id}" style="margin: 8px 16px 12px;">
                                    <div class="comments-list"></div>
                                    <div class="comment-input-row" style="display:none; gap:8px; align-items:center; margin-top:8px;">
                                        <input type="text" class="comment-input" placeholder="Write a comment..." style="flex:1; padding:8px 10px; border:1px solid #e5e7eb; border-radius:20px;">
                                        <button class="comment-send" data-post-id="${post.id}" style="background: var(--accent-red); color:#fff; border:none; border-radius:16px; padding:6px 10px; cursor:pointer;">Send</button>
                                    </div>
                                </div>`;

                            // If the post is under review, add a visible pill so the author knows (legacy path)
                            try {
                                if (post.moderation_status && String(post.moderation_status) === 'needs_review') {
                                    const contentWrap = postEl.querySelector('.post-content');
                                    if (contentWrap) {
                                        const pill = document.createElement('div');
                                        pill.textContent = 'Under Review';
                                        pill.setAttribute('aria-label', 'Post under review');
                                        pill.style.cssText = 'position:absolute; top:8px; right:8px; background:#fde68a; color:#92400e; border:1px solid #f59e0b; font-size:12px; padding:2px 6px; border-radius:12px;';
                                        contentWrap.appendChild(pill);
                                    }
                                }
                            } catch(_) {}

                            // If the post is under review, add a visible pill so the author knows
                            try {
                                if (post.moderation_status && String(post.moderation_status) === 'needs_review') {
                                    const contentWrap = postEl.querySelector('.post-content');
                                    if (contentWrap) {
                                        const pill = document.createElement('div');
                                        pill.textContent = 'Under Review';
                                        pill.setAttribute('aria-label', 'Post under review');
                                        pill.style.cssText = 'position:absolute; top:8px; right:8px; background:#fde68a; color:#92400e; border:1px solid #f59e0b; font-size:12px; padding:2px 6px; border-radius:12px;';
                                        contentWrap.appendChild(pill);
                                    }
                                }
                            } catch(_) {}

                            // Insert new post BELOW the stories block using anchor
                            const anchor = document.getElementById('posts-anchor');
                            if (anchor && anchor.parentNode) {
                                anchor.parentNode.insertBefore(postEl, anchor.nextSibling);
                            } else if (feed) {
                                feed.appendChild(postEl);
                            }

                            const noPosts = document.getElementById('no-posts-card');
                            if (noPosts) noPosts.style.display = 'none';

                            if (post.content) {
                                const textP = postEl.querySelector('.post-text');
                                if (textP) {
                                    const bodyHtml = String(post.content || '');
                                    textP.innerHTML = bodyHtml;
                                    // Check length using textContent of a temp element
                                    const tmp = document.createElement('div'); tmp.innerHTML = bodyHtml; const plainLen = (tmp.textContent || '').trim().length;
                                    if (plainLen > 220) {
                                        textP.classList.add('clamped');
                                        const btn = document.createElement('button');
                                        btn.className = 'post-readmore'; btn.textContent = 'Show more'; btn.setAttribute('data-action', 'expand');
                                        textP.after(btn);
                                    }
                                }
                            }

                            closeModal();
                        } else { throw new Error(data.message || 'Failed to create post'); }
                    } catch (e) {
                        console.error('Parse error:', e);
                        try { window.SangamUI?.toast?.error('Invalid response from server.'); } catch(_) { alert('Invalid response from server.'); }
                    }
                } else {
                    let errorMessage = 'Failed to create post. Please try again.';
                    if (xhr.status === 429) errorMessage = 'Too many requests. Please slow down and try again in a moment.';
                    else if (xhr.status === 413) errorMessage = 'The media is too large. Please upload an image up to 5MB.';
                    else if (xhr.status === 422) {
                        try { const er = JSON.parse(xhr.responseText); if (er.errors) errorMessage = Object.values(er.errors).flat().join(' '); else if (er.message) errorMessage = er.message; } catch (e) { }
                    } else { try { const er = JSON.parse(xhr.responseText); if (er.message) errorMessage = er.message; } catch (e) { } }
                    console.error('Server error:', xhr.status, xhr.statusText);
                    // Inline error area in the modal (non-intrusive)
                    try {
                        let err = modal.querySelector('.pcm-error');
                        if (!err) {
                            err = document.createElement('div');
                            err.className = 'pcm-error';
                            err.style.cssText = 'margin:8px 0 0 0; color:#b91c1c; background:#fee2e2; border:1px solid #fecaca; padding:8px 10px; border-radius:6px;';
                            const body = modal.querySelector('.pcm-body');
                            if (body) body.insertBefore(err, body.firstChild);
                            else modal.insertBefore(err, modal.firstChild);
                        }
                        err.textContent = errorMessage;
                    } catch(_) {
                        try { window.SangamUI?.toast?.error(errorMessage); } catch { alert(errorMessage); }
                    }
                }
            });
            xhr.addEventListener('error', function () { submitBtn.textContent = originalText; submitBtn.disabled = false; try { window.SangamUI?.toast?.error('Network error. Please try again.'); } catch(_) { alert('Network error. Please try again.'); } });
            xhr.open('POST', actionUrl, true);
            for (const [k, v] of Object.entries(headers)) xhr.setRequestHeader(k, v);
            xhr.send(requestData);
        });
    }

    setupStoriesScroll() {
        const scroller = document.querySelector('.stories-scroll');
        if (!scroller) return;

        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        const start = (pageX) => {
            isDown = true;
            scroller.classList.add('is-grabbing');
            startX = pageX - scroller.offsetLeft;
            scrollLeft = scroller.scrollLeft;
        };
        const move = (pageX) => {
            if (!isDown) return;
            const x = pageX - scroller.offsetLeft;
            const walk = (x - startX) * 1; // scroll-fast factor
            scroller.scrollLeft = scrollLeft - walk;
        };
        const end = () => {
            isDown = false;
            scroller.classList.remove('is-grabbing');
        };

        // Mouse events
        scroller.addEventListener('mousedown', (e) => start(e.pageX));
        window.addEventListener('mouseup', end);
        window.addEventListener('mousemove', (e) => move(e.pageX));

        // Touch events
        scroller.addEventListener('touchstart', (e) => start(e.touches[0].pageX), { passive: true });
        window.addEventListener('touchend', end, { passive: true });
        window.addEventListener('touchmove', (e) => move(e.touches[0].pageX), { passive: true });

        // Nav buttons scroll by visible width
        const container = document.querySelector('.stories-container');
        const prevBtn = document.querySelector('.stories-nav.prev');
        const nextBtn = document.querySelector('.stories-nav.next');
        const scrollByWidth = () => Math.max(scroller.clientWidth * 0.9, 200);

        const smoothScroll = (delta) => {
            scroller.scrollTo({ left: scroller.scrollLeft + delta, behavior: 'smooth' });
        };
        prevBtn && prevBtn.addEventListener('click', () => smoothScroll(-scrollByWidth()));
        nextBtn && nextBtn.addEventListener('click', () => smoothScroll(scrollByWidth()));

        // Hide/show buttons at edges
        const updateNav = () => {
            const atStart = scroller.scrollLeft <= 0;
            const atEnd = scroller.scrollLeft + scroller.clientWidth >= scroller.scrollWidth - 1;
            if (prevBtn) prevBtn.style.opacity = atStart ? '0.4' : '1';
            if (prevBtn) prevBtn.style.pointerEvents = atStart ? 'none' : 'auto';
            if (nextBtn) nextBtn.style.opacity = atEnd ? '0.4' : '1';
            if (nextBtn) nextBtn.style.pointerEvents = atEnd ? 'none' : 'auto';
        };
        scroller.addEventListener('scroll', updateNav, { passive: true });
        window.addEventListener('resize', updateNav);
        setTimeout(updateNav, 0);
    }

    openStoryViewer(storyCard, initialIndex = null) {
        // Get story data
        const authorName = storyCard.querySelector('.story-text')?.textContent || 'Unknown';
    const storyImage = storyCard.getAttribute('data-media-src') || storyCard.querySelector('.story-bg-image')?.src || '';
        const allCards = Array.from(document.querySelectorAll('.story-card'));
        let currentIndex = (initialIndex != null) ? initialIndex : Math.max(0, allCards.indexOf(storyCard));

        // Create story viewer modal
        const modal = document.createElement('div');
        modal.className = 'story-viewer-modal';
        modal.innerHTML = `
            <div class="story-viewer-overlay" onclick="this.parentElement.remove()"></div>
            <div class="story-viewer-container">
                <div class="story-viewer-header">
                    <div class="story-author-info">
                        <img src="${storyCard.querySelector('.story-profile-avatar')?.src || ''}"
                             class="story-author-avatar" alt="${authorName}">
                        <span class="story-author-name">${authorName}</span>
                        <span class="story-time">2h</span>
                    </div>
                    <button class="story-close-btn" onclick="this.closest('.story-viewer-modal').remove()">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="story-content">
                    <img src="${storyImage}" alt="${authorName}'s story" class="story-viewer-image">
                    <video class="story-viewer-video" style="display:none" controls playsinline></video>
                    <button class="story-viewer-nav prev" aria-label="Previous story">&#10094;</button>
                    <button class="story-viewer-nav next" aria-label="Next story">&#10095;</button>
                </div>
                <div class="story-viewer-actions">
                    <input type="text" placeholder="Reply to ${authorName}..." class="story-reply-input">
                    <button class="story-reply-btn">Send</button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        // Mark story as viewed (local ring + server call if id)
        const profilePic = storyCard.querySelector('.story-profile-pic');
        if (profilePic) {
            profilePic.classList.remove('unviewed');
            profilePic.classList.add('viewed');
        }
        // Server-side mark viewed
        const markServerViewed = (card) => {
            try {
                const id = card && card.getAttribute('data-story-id');
                if (id && /^\d+$/.test(String(id))) {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    fetch(`/stories/${id}/view`, { method:'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' }, credentials:'same-origin' }).catch(()=>{});
                }
            } catch(_) {}
        };
        markServerViewed(storyCard);

        // Helper to render current image and header on index change
        const updateViewer = () => {
            const card = allCards[currentIndex];
            if (!card) return;
            const name = card.querySelector('.story-text')?.textContent || 'Unknown';
            const img = card.getAttribute('data-media-src') || card.querySelector('.story-bg-image')?.src || '';
            const avatar = card.querySelector('.story-profile-avatar')?.src || '';
            const mediaType = (card.getAttribute('data-media-type') || 'image').toLowerCase();
            const authorId = card.getAttribute('data-author-id') || '';
            const headerName = modal.querySelector('.story-author-name');
            const headerAvatar = modal.querySelector('.story-author-avatar');
            const viewerImg = modal.querySelector('.story-viewer-image');
            const viewerVideo = modal.querySelector('.story-viewer-video');
            if (headerName) headerName.textContent = name;
            if (headerAvatar) headerAvatar.src = avatar;
            if (viewerImg && viewerVideo) {
                if (mediaType === 'video') {
                    // Switch to video element
                    viewerImg.style.display = 'none';
                    viewerVideo.style.display = '';
                    try { viewerVideo.pause(); } catch(_){}
                    viewerVideo.src = img; // media_url stored in img src on card
                    // Autoplay muted for inline experience
                    viewerVideo.muted = true;
                    viewerVideo.playsInline = true;
                    try { viewerVideo.play().catch(()=>{}); } catch(_){}
                } else {
                    // Show image element
                    viewerVideo.style.display = 'none';
                    try { viewerVideo.pause(); } catch(_){}
                    viewerImg.style.display = '';
                    viewerImg.src = img;
                }
            }
            // Persist viewed ring for this card too
            const ring = card.querySelector('.story-profile-pic');
            if (ring) { ring.classList.remove('unviewed'); ring.classList.add('viewed'); }
            try {
                const viewedKey = 'saa.story.viewed';
                const id = card.getAttribute('data-story-id');
                const nameKey = name.trim();
                let map = {};
                try { map = JSON.parse(localStorage.getItem(viewedKey) || '{}') || {}; } catch { map = {}; }
                if (id) map[id] = true; else if (nameKey) map[nameKey] = true;
                localStorage.setItem(viewedKey, JSON.stringify(map));
            } catch { }
            // Server mark for the newly shown card
            markServerViewed(card);

            // Bind reply handlers to send DM to authorId
            const input = modal.querySelector('.story-reply-input');
            const sendBtn = modal.querySelector('.story-reply-btn');
            const getCurrentAuthorId = () => {
                const c = allCards[currentIndex];
                return c ? (c.getAttribute('data-author-id') || '') : '';
            };
            const send = async () => {
                const currentAuthorId = getCurrentAuthorId();
                if (!currentAuthorId) { alert('Cannot reply: no recipient'); return; }
                const text = (input?.value || '').trim();
                if (!text) return;
                if (sendBtn.dataset.busy === 'true') return;
                sendBtn.dataset.busy = 'true';
                const orig = sendBtn.textContent; sendBtn.textContent = 'Sending...'; sendBtn.disabled = true;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const resp = await fetch(`/api/chats/${encodeURIComponent(currentAuthorId)}/messages`, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ message: text })
                    });
                    if (resp.status === 401) { alert('Please log in to send messages.'); }
                    else if (resp.status === 403) { alert('You can only message people you are connected with.'); }
                    else if (!resp.ok) {
                        let msg = 'Failed to send message.';
                        try { const j = await resp.json(); if (j && j.message) msg = j.message; } catch {}
                        alert(msg);
                    } else {
                        // Success: clear input and give a tiny confirmation
                        if (input) input.value = '';
                        sendBtn.textContent = 'Sent';
                        setTimeout(() => { sendBtn.textContent = orig; }, 800);
                    }
                } catch (e) {
                    alert('Network error while sending message.');
                } finally {
                    sendBtn.dataset.busy = 'false';
                    sendBtn.disabled = false;
                }
            };
            // Rebind safely each update
            if (sendBtn && !sendBtn._storyReplyBound) {
                sendBtn.addEventListener('click', (ev) => { ev.preventDefault(); send(); });
                sendBtn._storyReplyBound = true;
            }
            if (input && !input._storyReplyBound) {
                input.addEventListener('keydown', (ev) => { if (ev.key === 'Enter' && !ev.shiftKey) { ev.preventDefault(); send(); } });
                input._storyReplyBound = true;
            }
        };

        // Nav handlers
        const prevBtn = modal.querySelector('.story-viewer-nav.prev');
        const nextBtn = modal.querySelector('.story-viewer-nav.next');
        const hasPrev = () => currentIndex > 0;
        const hasNext = () => currentIndex < allCards.length - 1;
        const goPrev = () => { if (hasPrev()) { currentIndex -= 1; updateViewer(); } };
        const goNext = () => { if (hasNext()) { currentIndex += 1; updateViewer(); } };
        prevBtn && prevBtn.addEventListener('click', goPrev);
        nextBtn && nextBtn.addEventListener('click', goNext);

        // Keyboard navigation within modal
        const keyHandler = (ev) => {
            if (ev.key === 'ArrowLeft') { ev.preventDefault(); goPrev(); }
            else if (ev.key === 'ArrowRight') { ev.preventDefault(); goNext(); }
            else if (ev.key === 'Escape') { ev.preventDefault(); try { modal.remove(); } catch { } cleanup(); }
        };
        window.addEventListener('keydown', keyHandler);
        const cleanup = () => { window.removeEventListener('keydown', keyHandler); };
        modal.querySelector('.story-viewer-overlay')?.addEventListener('click', cleanup, { once: true });
        modal.querySelector('.story-close-btn')?.addEventListener('click', cleanup, { once: true });

        // Initial viewer render to normalize state
        updateViewer();
    }

    openStoryCreator() {
        // Prevent duplicate modals
        if (document.querySelector('.story-viewer-modal .story-viewer-container[data-kind="creator"]')) return;

        const overlay = document.createElement('div');
        overlay.className = 'story-viewer-overlay';
        const modal = document.createElement('div');
        modal.className = 'story-viewer-container';
        modal.innerHTML = `
            <div class="story-viewer-header">
                <span class="story-author-name">Create Story</span>
                <button class="story-close-btn" aria-label="Close">\u00D7</button>
            </div>
            <form class="story-create-form" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:12px; padding:16px;">
                <input type="file" name="media" accept="image/*,video/*" required />
                <input type="text" name="caption" maxlength="200" placeholder="Say something (optional)" />
                <div style="display:flex; gap:8px; justify-content:flex-end;">
                    <button type="button" class="btn-cancel" style="background:#e5e7eb; border:none; padding:8px 12px; border-radius:6px;">Cancel</button>
                    <button type="submit" class="btn-primary" style="background:var(--accent-red); color:#fff; border:none; padding:8px 12px; border-radius:6px;">Post</button>
                </div>
            </form>
        `;
        modal.setAttribute('data-kind', 'creator');
        const shell = document.createElement('div');
        // Use the existing viewer modal wrapper class so CSS applies
        shell.className = 'story-viewer-modal';
        shell.appendChild(overlay);
        shell.appendChild(modal);
        document.body.appendChild(shell);

        const close = () => { try { shell.remove(); } catch {} };
        overlay.addEventListener('click', close);
        modal.querySelector('.story-close-btn')?.addEventListener('click', close);
        modal.querySelector('.btn-cancel')?.addEventListener('click', close);

        const form = modal.querySelector('.story-create-form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const btn = form.querySelector('.btn-primary');
            const original = btn.textContent; btn.textContent = 'Uploading...'; btn.disabled = true;
            fetch('/stories', { method:'POST', body: fd, headers:{ 'X-CSRF-TOKEN': token, 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' }, credentials:'same-origin' })
              .then(r => r.json().catch(()=>({success:false}))).then(data => {
                btn.textContent = original; btn.disabled = false;
                if (data && data.success && data.story) {
                    // Prepend new story card into strip
                    const strip = document.querySelector('.stories-scroll');
                    if (strip) {
                        const name = data.story.user?.name || 'You';
                        const avatar = data.story.user?.profile_picture_url || '/images/avatar5.png';
                        const url = data.story.media_url;
                        const id = data.story.id;
                        const card = document.createElement('div');
                        card.className = 'story-card';
                        card.setAttribute('data-story-id', String(id));
                        const mediaType = (data.story.media_type || 'image').toLowerCase();
                        card.setAttribute('data-media-type', mediaType);
                        if (data.story.user && data.story.user.id) {
                            card.setAttribute('data-author-id', String(data.story.user.id));
                        }
                        card.setAttribute('data-media-src', url);
                        card.setAttribute('role', 'button');
                        card.setAttribute('tabindex', '0');
                        card.setAttribute('aria-label', 'View story by ' + name);
                        card.innerHTML = `
                            <div class="story-background">
                                ${mediaType === 'video' ? `
                                    <img src='/images/avatar5.png' alt='Video story' class='story-bg-image' loading='lazy' onerror="this.onerror=null;this.src='/images/avatar5.png'">
                                    <span class="story-video-indicator" aria-hidden="true" style="position:absolute;right:6px;bottom:6px;background:rgba(0,0,0,0.5);color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;font-size:12px;">▶</span>
                                ` : `
                                    <img src="${url}" alt="Story image" class="story-bg-image" loading="lazy" onerror="this.onerror=null;this.src='/images/avatar5.png'">
                                `}
                            </div>
                            <div class="story-profile-pic unviewed">
                                <img src="${avatar}" alt="${this.escapeHtml(name)}" class="story-profile-avatar" loading="lazy" onerror="this.onerror=null;this.src='/images/avatar5.png'">
                            </div>
                            <div class="story-text">${this.escapeHtml(name)}</div>`;
                        // Insert after create card (first child)
                        const first = strip.querySelector('.story-create-card');
                        if (first && first.parentElement === strip) {
                            strip.insertBefore(card, first.nextSibling);
                        } else {
                            strip.insertBefore(card, strip.firstChild);
                        }
                        // Bind click/keyboard like others
                        card.addEventListener('click', () => this.openStoryViewer(card));
                        card.addEventListener('keydown', (ev) => { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); card.click(); } });
                    }
                    close();
                } else {
                    alert((data && data.message) || 'Failed to create story');
                }
              })
              .catch(() => { btn.textContent = original; btn.disabled = false; alert('Network error.'); });
        });
    }
}

// Lightweight helpers extracted from Blade inline scripts
(function attachDashboardHelpers() {
    // Initialize lucide icons once DOM is ready
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        try { window.lucide.createIcons(); } catch (e) { }
    }

    // Expose small helpers used by inline onclick attributes in the Blade
    // openProfileSection placeholder removed; name links now go directly to /profile

    window.dismissSuggestions = function () {
        const suggestionsCard = document.getElementById('suggestionsCard');
        if (suggestionsCard) {
            suggestionsCard.style.animation = 'fadeOut 0.3s ease-out forwards';
            setTimeout(() => suggestionsCard.remove(), 300);
        }
    };

    // Create Post interactions (server-backed)
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('create-post-form');

        const content = form ? document.getElementById('post-content') : null;
        const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
        const feed = document.querySelector('.center-feed');
        const mediaInput = form ? document.getElementById('post-media') : null;
        const pickImageBtn = form ? document.getElementById('pick-image-btn') : null;
        const previewWrap = form ? document.getElementById('post-media-preview') : null;
        const previewImg = form ? document.getElementById('post-media-preview-img') : null;
        const removeMediaBtn = form ? document.getElementById('remove-media-btn') : null;

        function updateSubmitState() {
            const contentElement = document.getElementById('post-content') || document.querySelector('textarea[name="content"]');
            const hasText = contentElement ? contentElement.value.trim().length > 0 : false;
            const hasImage = mediaInput && mediaInput.files && mediaInput.files.length > 0;
            if (submitBtn) submitBtn.disabled = !(hasText || hasImage);
        }

        content && content.addEventListener('input', updateSubmitState);
        const contentAlt = document.querySelector('textarea[name="content"]');
        if (contentAlt && contentAlt !== content) contentAlt.addEventListener('input', updateSubmitState);

        pickImageBtn && pickImageBtn.addEventListener('click', () => mediaInput && mediaInput.click());
        let previewObjectUrl = null;
        function clearPreview() {
            if (previewWrap) previewWrap.style.display = 'none';
            if (previewImg) previewImg.removeAttribute('src');
            if (previewObjectUrl) { try { URL.revokeObjectURL(previewObjectUrl); } catch { } previewObjectUrl = null; }
        }
        function tryFileReaderFallback(file) {
            const reader = new FileReader();
            reader.onload = (e) => { if (previewImg) previewImg.src = String(e.target?.result || ''); if (previewWrap) previewWrap.style.display = ''; };
            reader.onerror = () => clearPreview();
            try { reader.readAsDataURL(file); } catch { clearPreview(); }
        }
        function showPreviewWithObjectURL(file) {
            try {
                if (previewObjectUrl) { try { URL.revokeObjectURL(previewObjectUrl); } catch { } previewObjectUrl = null; }
                previewObjectUrl = URL.createObjectURL(file);
                if (previewImg) {
                    previewImg.onload = () => { try { URL.revokeObjectURL(previewObjectUrl); } catch { } previewObjectUrl = null; };
                    previewImg.onerror = () => tryFileReaderFallback(file);
                    previewImg.src = previewObjectUrl;
                }
                if (previewWrap) previewWrap.style.display = '';
            } catch (e) { tryFileReaderFallback(file); }
        }
        mediaInput && mediaInput.addEventListener('change', () => {
            const file = mediaInput.files && mediaInput.files[0];
            if (file) {
                if (!file.type || !file.type.startsWith('image/')) {
                    try { window.SangamUI?.toast?.error('Please select a valid image file.'); } catch(_) { alert('Please select a valid image file.'); }
                    mediaInput.value = '';
                    clearPreview();
                } else {
                    showPreviewWithObjectURL(file);
                }
            } else { clearPreview(); }
            updateSubmitState();
        });
        removeMediaBtn && removeMediaBtn.addEventListener('click', () => { if (mediaInput) mediaInput.value = ''; clearPreview(); updateSubmitState(); });
        if (form) updateSubmitState();

        form && form.addEventListener('submit', (e) => {
            e.preventDefault();
            updateSubmitState();
            if (submitBtn.disabled) return;

            const contentElement = document.getElementById('post-content') || document.querySelector('textarea[name="content"]');
            const contentValue = contentElement ? contentElement.value.trim() : '';
            const requestData = new FormData();
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            requestData.append('_token', csrfToken);
            // No title for legacy form
            requestData.append('content', contentValue);
            requestData.append('visibility', 'public');
            if (mediaInput && mediaInput.files && mediaInput.files[0]) requestData.append('media', mediaInput.files[0]);

            const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
            const originalText = submitBtn.textContent; submitBtn.textContent = 'Posting...'; submitBtn.disabled = true;

            const xhr = new XMLHttpRequest();
            xhr.addEventListener('load', function () {
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data.success) {
                            const post = data.post;
                            const postEl = document.createElement('article');
                            postEl.className = 'post-card hover-lift';
                            postEl.dataset.postId = post.id;
                            postEl.id = `post-${post.id}`;
                            postEl.innerHTML = `
                                <header class="post-header" style="position: relative;">
            <img src="${post.user.profile_picture_url || post.user.avatar || '/images/avatar5.png'}" alt="${post.user.name}" class="post-author-avatar" data-user-id="${post.user.id}" onerror="this.onerror=null;this.src='${window.location.origin}/images/avatar5.png'">
                                    <div class="post-author-info">
                                        <div class="post-author-line">
                                            <a href="#" class="post-author-name">${this.escapeHtml ? this.escapeHtml(post.user.name) : post.user.name}</a>
                                            ${post.user.user_type ? '<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">' + (this.escapeHtml ? this.escapeHtml(post.user.user_type) : post.user.user_type) + '</span>' : ''}
                                            ${post.user.department ? '<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">' + (this.escapeHtml ? this.escapeHtml(post.user.department) : post.user.department) + '</span>' : ''}
                                        </div>
                                    </div>
                                    <span class="post-timestamp">just now</span>
                                    <button class="post-menu" aria-haspopup="true" aria-expanded="false">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="1"/>
                                            <circle cx="19" cy="12" r="1"/>
                                            <circle cx="5" cy="12" r="1"/>
                                        </svg>
                                    </button>
                                    <div class="post-menu-dropdown" data-menu-for="${post.id}" style="display:none; position:absolute; right:8px; top:36px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1),0 4px 6px -4px rgba(0,0,0,0.1); z-index:50; min-width:160px;">
                                        <button class="post-delete-action" data-post-id="${post.id}" style="display:block; width:100%; text-align:left; padding:10px 12px; background:#fff; border:none; cursor:pointer; color:#b91c1c;">Delete Post</button>
                                    </div>
                                </header>
                                <div class="post-content" data-post-id="${post.id}" style="position: relative;">
                                    ${post.title ? `<h3 class=\"post-title\">${this.escapeHtml ? this.escapeHtml(post.title) : post.title}</h3>` : ''}
                                    ${post.content ? `<div class=\"post-text\"></div>` : ''}
                                    ${post.image ? `
                                    <div class="post-media">
                                        <div class="post-media-container zoomable-image">
                                            <img src="${post.image}" alt="Post image" class="post-image">
                                        </div>
                                    </div>` : ''}
                                </div>
                                <div class="post-actions-bar">
                                    <button class="action-pill like-button" data-action="like-server" data-liked="false" data-post-id="${post.id}" aria-label="Like (0)" aria-pressed="false">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                        <span class="like-count" data-count="0"><span class="like-number">0</span></span>
                                    </button>
                                    <button class="action-pill" data-action="comment-focus" data-post-id="${post.id}" aria-label="Comments (0)">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        <span class="comment-count" data-count="0">0</span>
                                    </button>
                                    <button class="action-pill" data-action="share" data-post-id="${post.id}" aria-label="Share (0)">
                                        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16,6 12,2 8,6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                                        <span class="pill-text">Share</span>
                                        <span class="shares-count" data-count="0">0</span>
                                    </button>
                                </div>
                                <div class="comments-section" data-post-id="${post.id}" style="margin: 8px 16px 12px;">
                                    <div class="comments-list"></div>
                                    <div class="comment-input-row" style="display:none; gap:8px; align-items:center; margin-top:8px;">
                                        <input type="text" class="comment-input" placeholder="Write a comment..." style="flex:1; padding:8px 10px; border:1px solid #e5e7eb; border-radius:20px;">
                                        <button class="comment-send" data-post-id="${post.id}" style="background: var(--accent-red); color:#fff; border:none; border-radius:16px; padding:6px 10px; cursor:pointer;">Send</button>
                                    </div>
                                </div>`;

                            // Insert new post BELOW the stories block using anchor
                            const anchor = document.getElementById('posts-anchor');
                            if (anchor && anchor.parentNode) {
                                anchor.parentNode.insertBefore(postEl, anchor.nextSibling);
                            } else if (feed) {
                                feed.appendChild(postEl);
                            }

                            const noPosts = document.getElementById('no-posts-card');
                            if (noPosts) noPosts.style.display = 'none';

                            if (post.content) {
                                const textP = postEl.querySelector('.post-text');
                                if (textP) {
                                    const body = String(post.content || '');
                                    if (body.length > 220) {
                                        textP.classList.add('clamped');
                                        textP.setAttribute('data-full', body);
                                        textP.textContent = body.slice(0, 217) + '...';
                                        const btn = document.createElement('button');
                                        btn.className = 'post-readmore'; btn.textContent = 'Show more'; btn.setAttribute('data-action', 'expand');
                                        textP.after(btn);
                                    } else {
                                        textP.textContent = body;
                                    }
                                }
                            }

                            if (form) {
                                contentElement.value = '';
                                if (mediaInput) mediaInput.value = '';
                                clearPreview();
                                submitBtn.textContent = originalText;
                                updateSubmitState();
                            }
                        } else { throw new Error(data.message || 'Failed to create post'); }
                    } catch (e) {
                        console.error('Parse error:', e);
                        try { window.SangamUI?.toast?.error('Invalid response from server.'); }
                        catch { alert('Invalid response from server.'); }
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                        updateSubmitState();
                    }
                } else {
                    let errorMessage = 'Failed to create post. Please try again.';
                    if (xhr.status === 429) errorMessage = 'Too many requests. Please slow down and try again in a moment.';
                    else if (xhr.status === 413) errorMessage = 'The media is too large. Please upload an image up to 5MB.';
                    else if (xhr.status === 422) {
                        try { const er = JSON.parse(xhr.responseText); if (er.errors) errorMessage = Object.values(er.errors).flat().join(' '); else if (er.message) errorMessage = er.message; } catch (e) { }
                    } else { try { const er = JSON.parse(xhr.responseText); if (er.message) errorMessage = er.message; } catch (e) { } }
                    console.error('Server error:', xhr.status, xhr.statusText);
                    try { window.SangamUI?.toast?.error(errorMessage); } catch { alert(errorMessage); }
                    submitBtn.textContent = originalText; submitBtn.disabled = false; updateSubmitState();
                }
            });
            xhr.addEventListener('error', function () { submitBtn.textContent = originalText; submitBtn.disabled = false; try { window.SangamUI?.toast?.error('Network error. Please try again.'); } catch { alert('Network error. Please try again.'); } });
            xhr.open('POST', form.action, true);
            for (const [k, v] of Object.entries(headers)) xhr.setRequestHeader(k, v);
            xhr.send(requestData);
        });

        // Delegate post menu, delete, like, comment send, and comment toggle
        document.addEventListener('click', (ev) => {
            const btn = ev.target.closest && ev.target.closest('.post-menu');
            if (btn) {
                ev.preventDefault();
                const header = btn.closest('.post-header');
                const postId = header?.parentElement?.dataset?.postId;
                const dropdown = header?.querySelector(`.post-menu-dropdown${postId ? `[data-menu-for="${postId}"]` : ''}`) || header?.querySelector('.post-menu-dropdown');
                if (!dropdown) return;
                const isOpen = dropdown.style.display === 'block';
                dropdown.style.display = isOpen ? 'none' : 'block';
                btn.setAttribute('aria-expanded', (!isOpen).toString());
                return;
            }

            const readMore = ev.target.closest && ev.target.closest('.post-readmore');
            if (readMore) {
                ev.preventDefault();
                const content = readMore.closest('.post-content');
                const p = content?.querySelector('.post-text');
                if (!p) return;
                const action = readMore.getAttribute('data-action') || 'expand';
                if (action === 'expand') {
                    p.classList.remove('clamped');
                    readMore.textContent = 'Show less';
                    readMore.setAttribute('data-action', 'collapse');
                } else {
                    p.classList.add('clamped');
                    readMore.textContent = 'Show more';
                    readMore.setAttribute('data-action', 'expand');
                }
                return;
            }

            const del = ev.target.closest && ev.target.closest('.post-delete-action');
            if (del) {
                ev.preventDefault();
                const postId = del.getAttribute('data-post-id');
                if (!postId) return;
                if (!confirm('Delete this post permanently?')) return;
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const xhr = new XMLHttpRequest();
                xhr.open('DELETE', `/posts/${postId}`, true);
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        const card = document.querySelector(`.post-card[data-post-id="${postId}"]`);
                        if (card) card.remove();
                        const remaining = document.querySelectorAll('.center-feed .post-card[data-post-id]').length;
                        if (remaining === 0) { const noPosts = document.getElementById('no-posts-card'); if (noPosts) noPosts.style.display = ''; }
                    } else if (xhr.status === 403) { alert('You are not authorized to delete this post.'); }
                    else { alert('Failed to delete post. Please try again.'); }
                };
                xhr.onerror = function () { alert('Network error while deleting post.'); };
                xhr.send();
                return;
            }

            const likeBtn = ev.target.closest && ev.target.closest('.like-button');
            if (likeBtn) {
                ev.preventDefault();
                const postId = likeBtn.getAttribute('data-post-id');
                if (!postId) return;
                if (likeBtn.dataset.busy === 'true') return;
                likeBtn.dataset.busy = 'true';
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const xhr = new XMLHttpRequest();
                xhr.open('POST', `/posts/${postId}/like`, true);
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.onload = function () {
                    likeBtn.dataset.busy = 'false';
                    if (xhr.status === 200) {
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.success) {
                                const card = likeBtn.closest('.post-card');
                                const likeCountEl = card?.querySelector('.like-count');
                                if (likeCountEl) {
                                    let newCount;
                                    if (typeof res.likes_count !== 'undefined') {
                                        newCount = parseInt(res.likes_count, 10) || 0;
                                    } else {
                                        const current = parseInt(likeCountEl.dataset.count || '0', 10) || 0;
                                        newCount = res.is_liked ? current + 1 : Math.max(0, current - 1);
                                    }
                                    likeCountEl.dataset.count = String(newCount);
                                    const num = likeCountEl.querySelector('.like-number');
                                    if (num) num.textContent = String(newCount);
                                    // Update ARIA label
                                    likeBtn.setAttribute('aria-label', `Like (${newCount})`);
                                }
                                likeBtn.classList.toggle('active', !!res.is_liked);
                                likeBtn.setAttribute('data-liked', (!!res.is_liked).toString());
                                likeBtn.setAttribute('aria-pressed', (!!res.is_liked).toString());
                            }
                        } catch { }
                    }
                };
                xhr.onerror = function () { likeBtn.dataset.busy = 'false'; };
                xhr.send();
                return;
            }

            const sendBtn = ev.target.closest && ev.target.closest('.comment-send');
            if (sendBtn) {
                ev.preventDefault();
                const postId = sendBtn.getAttribute('data-post-id');
                const section = sendBtn.closest('.comments-section');
                const input = section?.querySelector('.comment-input');
                const list = section?.querySelector('.comments-list');
                if (!postId || !input || !list) return;
                const text = input.value.trim(); if (!text) return;
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                const fd = new FormData(); fd.append('content', text); fd.append('_token', csrfToken);
                const xhr = new XMLHttpRequest();
                xhr.open('POST', `/posts/${postId}/comment`, true);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.onload = function () {
                    if (xhr.status === 200) {
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.success && res.comment) {
                                const card = sendBtn.closest('.post-card');
                                const cEl = card?.querySelector('.comment-count');
                                if (cEl) {
                                    const newCount = (parseInt(cEl.dataset.count || '0', 10) || 0) + 1;
                                    cEl.dataset.count = String(newCount);
                                    cEl.textContent = String(newCount);
                                    const cta = card?.querySelector('[data-action="comment-focus"]');
                                    if (cta) cta.setAttribute('aria-label', `Comments (${newCount})`);
                                }
                                const currentVisible = list.querySelectorAll('.comment-item:not(.extra)').length;
                                const wrapper = document.createElement('div');
                                wrapper.className = 'comment-item';
                                wrapper.style.cssText = 'display:flex; gap:8px; margin:6px 0;';
                                wrapper.innerHTML = `<strong>${res.comment.user.name}:</strong> <span></span>`;
                                wrapper.querySelector('span').textContent = res.comment.content;
                                const toggleBtn = section.querySelector('.comments-toggle');
                                if (currentVisible < 3 || (toggleBtn && toggleBtn.getAttribute('data-state') === 'expanded')) {
                                    list.appendChild(wrapper);
                                } else {
                                    wrapper.classList.add('extra'); wrapper.style.display = 'none'; list.appendChild(wrapper);
                                    if (!toggleBtn) {
                                        const btn = document.createElement('button');
                                        btn.className = 'comments-toggle';
                                        btn.setAttribute('data-state', 'collapsed');
                                        btn.style.cssText = 'background:none; border:none; color:#2563eb; cursor:pointer; padding:0; margin-top:6px;';
                                        btn.textContent = 'See all comments';
                                        section.insertBefore(btn, section.querySelector('.comment-input-row'));
                                    }
                                }
                                input.value = '';
                                try { window.SangamUI?.toast?.success('Comment added'); } catch { /* silent */ }
                            }
                        } catch { }
                    }
                };
                xhr.onerror = function () { };
                xhr.send(fd);
                return;
            }

            const toggle = ev.target.closest && ev.target.closest('.comments-toggle');
            if (toggle) {
                ev.preventDefault();
                const section = toggle.closest('.comments-section');
                const extras = section?.querySelectorAll('.comment-item.extra') || [];
                const state = toggle.getAttribute('data-state');
                const expanding = state !== 'expanded';
                extras.forEach(el => { el.style.display = expanding ? 'flex' : 'none'; });
                toggle.setAttribute('data-state', expanding ? 'expanded' : 'collapsed');
                const baseLabel = expanding ? 'Hide comments' : 'See all comments';
                const moreCount = parseInt(toggle.getAttribute('data-more-count') || String(extras.length) || '0', 10) || 0;
                toggle.textContent = expanding ? baseLabel : `${baseLabel} (${moreCount})`;
            }
        });

        // Focus comment input when clicking the Comment action
        document.addEventListener('click', (e) => {
            const cta = e.target.closest && e.target.closest('[data-action="comment-focus"]');
            if (!cta) return;
            e.preventDefault(); e.stopPropagation();
            const card = cta.closest('.post-card');
            const section = card?.querySelector('.comments-section');
            const row = section?.querySelector('.comment-input-row');
            if (row && row.style.display === 'none') { row.style.display = 'flex'; }
            const input = card?.querySelector('.comment-input');
            if (input) input.focus();
        });

        // Enter to send in comment input
        document.addEventListener('keydown', (e) => {
            const input = e.target.classList && e.target.classList.contains('comment-input') ? e.target : null;
            if (!input) return;
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                const section = input.closest('.comments-section');
                const sendBtn = section?.querySelector('.comment-send');
                if (sendBtn) sendBtn.click();
            }
        });

        // Close any open post menu dropdown when clicking outside
        document.addEventListener('click', (e) => {
            document.querySelectorAll('.post-menu-dropdown').forEach(menu => {
                const isInside = menu.contains(e.target) || (menu.previousElementSibling && menu.previousElementSibling.contains && menu.previousElementSibling.contains(e.target));
                if (!isInside) {
                    menu.style.display = 'none';
                    const btn = menu.parentElement?.querySelector('.post-menu');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                }
            });
        });
    });

    // Performance log
    window.addEventListener('load', () => {
        const perfData = performance.getEntriesByType('navigation')[0];
        if (perfData) console.log('Page load time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
    });

    // Lazy load images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target; img.src = img.dataset.src || img.src; img.classList.remove('image-loading'); observer.unobserve(img);
                }
            });
        });
        document.querySelectorAll('img[data-src]').forEach(img => { img.classList.add('image-loading'); imageObserver.observe(img); });
    }
})();

// Initialize the application when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.saaConnect = new SAAConnect();
    // Fallback: ensure comments toggle exists when more than 3 comments are present
    try {
        document.querySelectorAll('.comments-section').forEach((section) => {
            const list = section.querySelector('.comments-list');
            if (!list) return;
            const items = list.querySelectorAll('.comment-item');
            const extras = list.querySelectorAll('.comment-item.extra');
            const hasToggle = !!section.querySelector('.comments-toggle');
            if (items.length > 3 && !hasToggle) {
                const moreCount = Math.max(0, items.length - 3);
                const btn = document.createElement('button');
                btn.className = 'comments-toggle';
                btn.setAttribute('data-state', 'collapsed');
                btn.setAttribute('data-more-count', String(moreCount));
                btn.style.cssText = 'background:none; border:none; color:#2563eb; cursor:pointer; padding:0; margin-top:6px;';
                btn.textContent = `See all comments (${moreCount})`;
                const inputRow = section.querySelector('.comment-input-row');
                if (inputRow) section.insertBefore(btn, inputRow); else section.appendChild(btn);
                // Ensure extra items are hidden initially
                extras.forEach(el => { el.style.display = 'none'; });
            }
        });
    } catch {}
});

// Additional CSS for modals and overlays
const additionalStyles = `
.share-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.share-content {
    background: var(--primary-bg);
    border-radius: var(--radius-lg);
    padding: var(--space-6);
    max-width: 400px;
    width: 90%;
    position: relative;
}

.share-content h3 {
    margin-bottom: var(--space-4);
    text-align: center;
    color: var(--text-primary);
}

.share-options {
    display: flex;
    gap: var(--space-4);
    justify-content: center;
}

.share-option {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-4);
    background: var(--secondary-bg);
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: all var(--transition-fast);
    min-width: 100px;
}

.share-option:hover {
    background: var(--red-50);
    color: var(--accent-red);
}

.close-modal {
    position: absolute;
    top: var(--space-4);
    right: var(--space-4);
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: var(--text-secondary);
}

.profile-preview-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.1);
    z-index: 999;
}

.profile-preview-content {
    position: absolute;
    background: var(--primary-bg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    padding: var(--space-6);
    width: 300px;
    border: 1px solid var(--border-light);
}

.profile-preview-header {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    margin-bottom: var(--space-4);
}

.preview-avatar {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-full);
    object-fit: cover;
}

.preview-info {
    flex: 1;
}

.preview-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.preview-title {
    font-size: var(--font-size-sm);
    color: var(--text-secondary);
}

.preview-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: var(--text-secondary);
}

.preview-stats {
    display: flex;
    justify-content: space-around;
    margin-bottom: var(--space-4);
    padding: var(--space-4) 0;
    border-top: 1px solid var(--border-light);
    border-bottom: 1px solid var(--border-light);
}

.stat {
    text-align: center;
}

.stat strong {
    display: block;
    font-size: var(--font-size-lg);
    color: var(--accent-red);
    font-weight: 600;
}

.stat span {
    font-size: var(--font-size-sm);
    color: var(--text-secondary);
}

.preview-actions {
    display: flex;
    gap: var(--space-3);
}

.message-btn {
    flex: 1;
    padding: var(--space-2) var(--space-4);
    background: var(--secondary-bg);
    color: var(--text-primary);
    border: 1px solid var(--border-light);
    border-radius: var(--radius-sm);
    font-weight: 500;
    cursor: pointer;
    transition: all var(--transition-fast);
}

.message-btn:hover {
    background: var(--red-50);
    border-color: var(--accent-red);
    color: var(--accent-red);
}

.comment-section {
    padding: var(--space-4);
    border-top: 1px solid var(--border-light);
}

.comment-input-container {
    display: flex;
    align-items: center;
    gap: var(--space-3);
}

.comment-avatar {
    width: 32px;
    height: 32px;
    border-radius: var(--radius-full);
    object-fit: cover;
}

.comment-input {
    flex: 1;
    border: 1px solid var(--border-light);
    border-radius: var(--radius-full);
    padding: var(--space-2) var(--space-4);
    font-size: var(--font-size-sm);
    transition: border-color var(--transition-fast);
}

.comment-input:focus {
    outline: none;
    border-color: var(--accent-red);
    box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.1);
}

.comment-submit {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--accent-red);
    color: var(--primary-bg);
    border: none;
    border-radius: var(--radius-full);
    cursor: pointer;
    transition: background var(--transition-fast);
}

.comment-submit:hover {
    background: var(--accent-red-hover);
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateX(-50%) translateY(-10px);
    }
}
/* Tap-to-flip support for create card */
.story-create-card .flip-inner.flipped { transform: rotateY(180deg); }
/* Viewer nav buttons */
.story-viewer-nav{ position:absolute; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.2); color:#fff; border:1px solid rgba(255,255,255,0.4); width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; }
.story-viewer-nav:hover{ background:rgba(255,255,255,0.35); }
.story-viewer-nav.prev{ left:8px; }
.story-viewer-nav.next{ right:8px; }
`;

// Inject additional styles
const styleSheet = document.createElement('style');
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);
