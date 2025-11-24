// Fixed reddish theme; theme switching removed

// Initialize functionality
document.addEventListener('DOMContentLoaded', function() {
	// Theme switching disabled — site uses fixed reddish palette

	// Header navigation
	const navLinks = document.querySelectorAll('.nav-link');
	navLinks.forEach(link => {
		link.addEventListener('click', function(e) {
			e.preventDefault();
			navLinks.forEach(nav => nav.classList.remove('active'));
			this.classList.add('active');
		});
	});

	// Tab switching (Posts / Reels / Tagged)
	const tabBtns = document.querySelectorAll('.tab-btn');
	const panels = document.querySelectorAll('.tab-panel');
	const tabOrder = ['posts','reels','tagged'];
	tabBtns.forEach((btn, idx) => {
		btn.dataset.tab = tabOrder[idx];
		btn.addEventListener('click', function() {
			const target = this.dataset.tab;
			tabBtns.forEach(t => t.classList.remove('active'));
			this.classList.add('active');
			panels.forEach(p => {
				p.style.display = p.dataset.tab === target ? (p.classList.contains('posts-grid') ? 'grid' : 'block') : 'none';
			});
			// Auto-play/pause reels videos
			if (target === 'reels') {
				document.querySelectorAll('.reels-panel video').forEach(v => v.play().catch(()=>{}));
			} else {
				document.querySelectorAll('.reels-panel video').forEach(v => v.pause());
			}
		});
	});

	// Profile avatar interaction
	const profileAvatar = document.querySelector('.profile-avatar');
	profileAvatar.addEventListener('click', function() {
		this.style.transform = 'scale(1.1) rotate(5deg)';
		setTimeout(() => {
			this.style.transform = '';
		}, 300);
	});

	// Stats hover effect
	const statItems = document.querySelectorAll('.stat-item');
	statItems.forEach(stat => {
		stat.addEventListener('mouseenter', function() {
			this.style.transform = 'scale(1.05)';
		});
		stat.addEventListener('mouseleave', function() {
			this.style.transform = '';
		});
	});

	// Search functionality
	const searchInput = document.querySelector('.search-input');
	searchInput.addEventListener('focus', function() {
		this.parentElement.style.transform = 'scale(1.02)';
		this.parentElement.style.boxShadow = '0 4px 20px rgba(99, 102, 241, 0.15)';
	});
    
	searchInput.addEventListener('blur', function() {
		this.parentElement.style.transform = '';
		this.parentElement.style.boxShadow = '';
	});

	// Connect button interactions
	const connectBtns = document.querySelectorAll('.connect-btn');
	connectBtns.forEach(btn => {
		btn.addEventListener('click', function() {
			this.textContent = 'Pending';
			this.style.background = 'var(--text-light)';
			this.style.cursor = 'not-allowed';
            
			// Simulate connection request
			setTimeout(() => {
				this.textContent = 'Connected';
				this.style.background = 'var(--success)';
				this.style.cursor = 'default';
			}, 2000);
		});
	});

	// Post grid interactions
	const postItems = document.querySelectorAll('.post-item');
	postItems.forEach((post, index) => {
		post.addEventListener('click', function() {
			// Simulate opening post modal
			alert(`Opening post ${index + 1}...`);
		});
	});

	// Button animations
	const buttons = document.querySelectorAll('.btn');
	buttons.forEach(btn => {
		btn.addEventListener('click', function() {
			this.style.transform = 'scale(0.95)';
			setTimeout(() => {
				this.style.transform = '';
			}, 150);
		});
	});

	// Animate progress bars on load
	setTimeout(() => {
		const progressBars = document.querySelectorAll('.progress-fill');
		progressBars.forEach(bar => {
			const width = bar.style.width;
			bar.style.width = '0%';
			setTimeout(() => {
				bar.style.width = width;
			}, 200);
		});
	}, 800);

	// Activity feed auto-refresh simulation
	setInterval(() => {
		const activityItems = document.querySelectorAll('.activity-time');
		activityItems.forEach(item => {
			// Simple time update simulation
			if (item.textContent.includes('hours ago')) {
				const hours = parseInt(item.textContent.match(/\d+/)[0]);
				if (Math.random() > 0.8) {
					item.textContent = `${hours + 1} hours ago`;
				}
			}
		});
	}, 30000);

	// Add scroll-triggered animations
	const observerOptions = {
		threshold: 0.1,
		rootMargin: '0px 0px -50px 0px'
	};

	const observer = new IntersectionObserver((entries) => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.style.opacity = '1';
				entry.target.style.transform = 'translateY(0)';
			}
		});
	}, observerOptions);

	// Observe sidebar cards
	document.querySelectorAll('.sidebar-card').forEach((card, index) => {
		card.style.opacity = '0';
		card.style.transform = 'translateY(20px)';
		card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
		observer.observe(card);
	});

	// ===== Edit Drawer logic =====
	const drawer = document.getElementById('editDrawer');
	const overlay = document.getElementById('drawerOverlay');
	const openBtn = document.querySelector('button[aria-label="Edit Profile"]');
	const closeBtn = document.getElementById('drawerCloseBtn');
	const cancelBtn = document.getElementById('cancelEditBtn');
	const saveBtn = document.getElementById('saveEditBtn');

	function openDrawer() {
		drawer.classList.add('open');
		overlay.classList.add('open');
		drawer.setAttribute('aria-hidden', 'false');
		overlay.setAttribute('aria-hidden', 'false');
		document.body.classList.add('drawer-open');
		// Prefill fields from current profile
		(document.getElementById('displayName')).value = document.querySelector('.profile-name')?.textContent?.trim() || '';
		const usernameText = document.querySelector('.profile-username')?.textContent || '';
		// Expect format "@username • Headline"
		const userMatch = usernameText.match(/@([^\s]+)\s*•\s*(.*)/);
		(document.getElementById('username')).value = userMatch ? userMatch[1] : '';
		(document.getElementById('headline')).value = userMatch ? userMatch[2] : '';
		(document.getElementById('bio')).value = document.querySelector('.profile-bio')?.textContent?.trim() || '';
		const chips = document.querySelectorAll('.profile-details .detail-chip');
		if (chips[0]) {
			const a = chips[0].querySelector('a');
			(document.getElementById('email')).value = a ? a.textContent.trim() : chips[0].textContent.trim();
		}
		if (chips[1]) (document.getElementById('phone')).value = chips[1].textContent.trim();
		if (chips[2]) (document.getElementById('dob')).value = chips[2].textContent.trim();
		if (chips[3]) (document.getElementById('studentId')).value = chips[3].textContent.trim();

		// Prefill avatar preview
		const avatar = document.querySelector('.profile-avatar');
		const preview = document.getElementById('avatarPreview').firstElementChild;
		if (avatar && preview) {
			const bg = getComputedStyle(avatar).backgroundImage;
			// If avatar is text initials, keep KC; if background-image set, show image
			preview.textContent = avatar.textContent.trim() || 'KC';
			preview.style.backgroundImage = bg !== 'none' ? bg : '';
			preview.style.backgroundSize = 'cover';
			preview.style.color = bg !== 'none' ? 'transparent' : 'var(--text-light)';
		}
	}

	function closeDrawer() {
		drawer.classList.remove('open');
		overlay.classList.remove('open');
		drawer.setAttribute('aria-hidden', 'true');
		overlay.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('drawer-open');
	}

	openBtn?.addEventListener('click', openDrawer);
	closeBtn?.addEventListener('click', closeDrawer);
	cancelBtn?.addEventListener('click', closeDrawer);
	overlay?.addEventListener('click', closeDrawer);
	window.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDrawer(); });

	// Save changes
	saveBtn?.addEventListener('click', () => {
		const name = (document.getElementById('displayName').value || '').trim();
		const uname = (document.getElementById('username').value || '').trim();
		const headline = (document.getElementById('headline').value || '').trim();
		const bio = (document.getElementById('bio').value || '').trim();
		const email = (document.getElementById('email').value || '').trim();
		const phone = (document.getElementById('phone').value || '').trim();
		const dob = (document.getElementById('dob').value || '').trim();
		const sid = (document.getElementById('studentId').value || '').trim();

		if (name) document.querySelector('.profile-name').textContent = name;
		const usernameEl = document.querySelector('.profile-username');
		if (usernameEl && (uname || headline)) {
			usernameEl.textContent = `${uname ? '@' + uname : ''}${uname && headline ? ' • ' : ''}${headline || ''}`;
		}
		if (bio) document.querySelector('.profile-bio').textContent = bio;

		const chips = document.querySelectorAll('.profile-details .detail-chip');
		if (chips[0]) {
			const a = chips[0].querySelector('a');
			if (a && email) {
				a.textContent = email;
				a.href = `mailto:${email}`;
			}
		}
		if (chips[1] && phone) chips[1].childNodes[chips[1].childNodes.length-1].textContent = ` ${phone}`;
		if (chips[2] && dob) chips[2].childNodes[chips[2].childNodes.length-1].textContent = ` ${dob}`;
		if (chips[3] && sid) chips[3].childNodes[chips[3].childNodes.length-1].textContent = ` ${sid}`;

		// Update avatar if provided
		const avatarUrl = (document.getElementById('avatarUrl').value || '').trim();
		const avatarFile = document.getElementById('avatarFile').files[0];
		const avatarEl = document.querySelector('.profile-avatar');
		if (avatarEl) {
			if (avatarUrl) {
				avatarEl.style.backgroundImage = `url('${avatarUrl}')`;
				avatarEl.style.backgroundSize = 'cover';
				avatarEl.textContent = '';
			} else if (avatarFile) {
				try {
					const blob = URL.createObjectURL(avatarFile);
					avatarEl.style.backgroundImage = `url('${blob}')`;
					avatarEl.style.backgroundSize = 'cover';
					avatarEl.textContent = '';
					setTimeout(() => { try { URL.revokeObjectURL(blob); } catch {} }, 5000);
				} catch {}
			}
		}

		closeDrawer();
	});

	// Add Post logic
	const addPostBtn = document.getElementById('addPostBtn');
	addPostBtn?.addEventListener('click', () => {
		const title = (document.getElementById('postTitle').value || '').trim();
		const subtitle = (document.getElementById('postSubtitle').value || '').trim();
		const icon = document.getElementById('postIcon').value || '🌟';
		const url = (document.getElementById('postImageUrl').value || '').trim();
		const file = document.getElementById('postFile').files[0];
		const credit = (document.getElementById('postCredit').value || '').trim();

		if (!title) { alert('Please enter a title'); return; }
		let src = url;
		if (!src && file) {
			try { src = URL.createObjectURL(file); } catch {}
		}
		if (!src) { alert('Please provide an image URL or choose a file'); return; }

		const grid = document.querySelector('.posts-grid');
		if (!grid) return;

		const item = document.createElement('div');
		item.className = 'post-item';
		item.innerHTML = `
			<img src="${src}" alt="${title} cover" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
			<div class="post-content">
				<div class="post-icon">${icon}</div>
				<div class="post-title">${title}</div>
				<div class="post-subtitle">${subtitle || ''}</div>
			</div>
			${credit ? `<div class=\"post-credit\">${credit}</div>` : ''}
			<div class="post-overlay">
				<div class="post-stat">❤️ ${Math.floor(Math.random()*200)+50}</div>
				<div class="post-stat">💬 ${Math.floor(Math.random()*80)+5}</div>
				<div class="post-stat">🔄 ${Math.floor(Math.random()*40)+3}</div>
			</div>
		`;
		item.addEventListener('click', function() {
			const idx = Array.from(document.querySelectorAll('.post-item')).indexOf(item) + 1;
			alert(`Opening post ${idx}...`);
		});
		grid.insertBefore(item, grid.firstChild);

		// If we used a blob URL from file, revoke after image loads
		if (file && item.querySelector('img') && item.querySelector('img').src.startsWith('blob:')) {
			item.querySelector('img').addEventListener('load', () => {
				try { URL.revokeObjectURL(item.querySelector('img').src); } catch {}
			}, { once: true });
		}

		// Ensure Posts tab is visible
		const firstTab = document.querySelectorAll('.tab-btn')[0];
		firstTab?.click();

		// Reset fields (keep icon selection)
		(document.getElementById('postTitle')).value = '';
		(document.getElementById('postSubtitle')).value = '';
		(document.getElementById('postImageUrl')).value = '';
		(document.getElementById('postFile')).value = '';
		(document.getElementById('postCredit')).value = '';
	});
});

// Add some fun Easter eggs
let clickCount = 0;
document.querySelector('.logo')?.addEventListener('click', function() {
	clickCount++;
	if (clickCount === 5) {
		document.body.style.transform = 'rotate(1turn)';
		document.body.style.transition = 'transform 2s ease';
		setTimeout(() => {
			document.body.style.transform = '';
			clickCount = 0;
		}, 2000);
	}
});

// Theme switching removed; keyboard shortcuts disabled
/* Lightweight theme switcher (optional). To enable: remove 'display:none' from .theme-toggle-bar above */
// Theme switcher removed; site locked to default red palette (theme-rose/root vars)
