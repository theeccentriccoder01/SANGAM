// JS extracted from components/social/header.blade.php
(function () {
    // Keep references to notification dropdown listeners for proper cleanup
    let notifKeyHandler = null;
    let notifOutsideClick = null;
    function toggleProfileMenu(event) {
        if (event) event.preventDefault();
        const dd = document.getElementById('profileDropdown');
        if (!dd) return;
        const opening = (dd.style.display === 'none' || dd.style.display === '');
        dd.style.display = opening ? 'block' : 'none';
        if (dd.style.display === 'block') {
            const close = (e) => {
                const trigger = e.target.closest && e.target.closest('.profile-nav');
                if (!trigger || !trigger.contains(dd)) { dd.style.display = 'none'; document.removeEventListener('click', close); }
            };
            setTimeout(() => document.addEventListener('click', close), 0);
        }
    }
    window.toggleProfileMenu = toggleProfileMenu;

    function toggleNotifications(event) {
        if (event) event.preventDefault();
        const dd = document.getElementById('notificationDropdown');
        if (!dd) return;
        const trigger = document.querySelector('.nav-icon[data-action="notifications"]');
    const opening = (dd.style.display === 'none' || dd.style.display === '');
        dd.style.display = opening ? 'block' : 'none';
        if (trigger) { try { trigger.setAttribute('aria-expanded', opening ? 'true' : 'false'); } catch(e){} }
        if (opening) {
            // Show skeletons while loading
            const content = dd.querySelector('.notification-content');
            if (content) content.setAttribute('aria-busy','true');
            if (content) {
                content.innerHTML = '';
                for (let i = 0; i < 5; i++) {
                    const sk = document.createElement('div');
                    sk.className = 'notification-skeleton';
                    sk.innerHTML = `
                        <div class="ns-avatar"></div>
                        <div class="ns-lines">
                            <div class="ns-line ns-w-80"></div>
                            <div class="ns-line ns-w-40"></div>
                        </div>`;
                    content.appendChild(sk);
                }
            }
            // Load latest notifications
            fetch('/notifications', { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : Promise.reject())
                .then(json => {
                    if (!json || !json.success) return;
                    const content = dd.querySelector('.notification-content');
                    const badge = document.querySelector('.nav-icon[data-action="notifications"] .nav-badge');
                    if (badge && typeof json.unread_count === 'number') {
                        badge.textContent = json.unread_count;
                        badge.style.display = json.unread_count > 0 ? 'inline-block' : 'none';
                        const announcer = document.getElementById('unread-announcer');
                        if (announcer) { announcer.textContent = `You have ${json.unread_count} unread notifications`; }
                    }
                    if (content) {
                        content.innerHTML = '';
                        if (json.data && json.data.length > 0) {
                            json.data.forEach(n => {
                                const item = document.createElement('div');
                                item.className = 'activity-item';
                                if (!n.read_at) item.classList.add('unread');
                                item.setAttribute('role','listitem');
                                item.setAttribute('tabindex','0');
                                item.innerHTML = `
                                    <div class="activity-dot${n.read_at ? ' read' : ''}"></div>
                                    <div class="activity-content">
                                        <p class="activity-text">
                                            <strong>${escapeHtml(n.title || 'Notification')}</strong>
                                            ${n.message ? ` - ${escapeHtml(n.message)}` : ''}
                                        </p>
                                        <span class="activity-time">${new Date(n.created_at).toLocaleString()}</span>
                                    </div>`;
                                const activate = () => {
                                    // Mark as read then optionally navigate
                                    fetch(`/notifications/${n.id}/read`, { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Accept': 'application/json' } })
                                        .finally(() => {
                                            // Decrement badge if it was unread
                                            if (!n.read_at) {
                                                const badge = document.querySelector('.nav-icon[data-action="notifications"] .nav-badge');
                                                if (badge) {
                                                    const val = parseInt(badge.textContent || '0', 10) || 0;
                                                    const next = Math.max(0, val - 1);
                                                    badge.textContent = next > 0 ? next : '';
                                                    badge.style.display = next > 0 ? 'inline-block' : 'none';
                                                }
                                                item.classList.remove('unread');
                                                const dot = item.querySelector('.activity-dot'); if (dot) dot.classList.add('read');
                                                n.read_at = new Date().toISOString();
                                            }
                                            if (n.action_url) {
                                                window.location.href = n.action_url;
                                            }
                                        });
                                };
                                item.addEventListener('click', activate);
                                item.addEventListener('keydown', (ev) => { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); activate(); } });
                                content.appendChild(item);
                            });
                            // Focus the first item for accessibility
                            const first = content.querySelector('[role="listitem"]');
                            if (first) { try { first.focus(); } catch(e){} }
                        } else {
                            content.innerHTML = '<div style="padding:12px; color: var(--text-secondary);">No notifications</div>';
                        }
                        content.setAttribute('aria-busy','false');
                    }
                })
                .catch(() => { });
            // Focus management: move initial focus inside dialog
            const closeBtn = dd.querySelector('.notification-close');
            setTimeout(()=>{ try{ (closeBtn || dd).focus(); }catch(e){} }, 0);
            // Simple focus trap + Escape to close while open
            const keyHandler = (ev) => {
                if (ev.key === 'Escape') { ev.preventDefault(); closeDropdown(); }
                if (ev.key !== 'Tab') return;
                const focusables = dd.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (ev.shiftKey && document.activeElement === first) { ev.preventDefault(); last.focus(); }
                else if (!ev.shiftKey && document.activeElement === last) { ev.preventDefault(); first.focus(); }
            };
            const outsideClick = (e) => {
                if (!dd.contains(e.target) && (!trigger || !trigger.contains(e.target))) { closeDropdown(); }
            };
            function closeDropdown(){
                dd.style.display = 'none';
                if (trigger) { try{ trigger.setAttribute('aria-expanded','false'); trigger.focus(); }catch(e){} }
                document.removeEventListener('keydown', keyHandler);
                document.removeEventListener('click', outsideClick);
                notifKeyHandler = null;
                notifOutsideClick = null;
            }
            setTimeout(() => {
                document.addEventListener('keydown', keyHandler);
                document.addEventListener('click', outsideClick);
                notifKeyHandler = keyHandler;
                notifOutsideClick = outsideClick;
            }, 0);
        } else {
            // If closing via trigger click, ensure listeners are cleaned up
            if (notifKeyHandler) { document.removeEventListener('keydown', notifKeyHandler); notifKeyHandler = null; }
            if (notifOutsideClick) { document.removeEventListener('click', notifOutsideClick); notifOutsideClick = null; }
        }
    }
    window.toggleNotifications = toggleNotifications;

    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        try { window.lucide.createIcons(); } catch (e) { }
    }

    // Initialize badge from SSR and refresh on visibility change
    (function initUnreadBadge(){
        const badge = document.querySelector('.nav-icon[data-action="notifications"] .nav-badge');
        if (badge) {
            const initial = parseInt(badge.getAttribute('data-unread-initial') || '0', 10) || 0;
            if (initial > 0) { badge.style.display = 'inline-block'; badge.textContent = initial; }
        }
        // Initial fetch for messages badge as well
        try { updateMessagesBadge(); } catch(e){}
        document.addEventListener('visibilitychange', function(){
            if (document.visibilityState === 'visible') {
                fetch('/notifications', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : Promise.reject())
                    .then(json => {
                        if (!json || typeof json.unread_count !== 'number') return;
                        const badge = document.querySelector('.nav-icon[data-action="notifications"] .nav-badge');
                        if (!badge) return;
                        badge.textContent = json.unread_count || '';
                        badge.style.display = json.unread_count > 0 ? 'inline-block' : 'none';
                        const announcer = document.getElementById('unread-announcer');
                        if (announcer) { announcer.textContent = `You have ${json.unread_count} unread notifications`; }
                    }).catch(()=>{});
                // Also refresh messages badge
                try { updateMessagesBadge(); } catch(e){}
            }
        });
    })();

    function getCsrf() {
        const m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }
    function escapeHtml(s) {
        return String(s).replace(/[&<>"]+/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    }

    // Local helper to access community lastSeen map consistently
    function getCommunityLastSeenMap(){ try{ return JSON.parse(localStorage.getItem('chat.community.lastSeen')||'{}'); }catch(_){ return {}; } }

    // Compute and update unread messages badge by summing per-contact unread counts
    // and adding joined communities that have new messages since last seen
    function updateMessagesBadge(){
        const msgBadge = document.querySelector('.nav-icon[data-action="messaging"] .nav-badge');
        if (!msgBadge) return;
        // Fetch DMs first
        fetch('/api/chats', { headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(json => {
                if (!json || !Array.isArray(json.data)) return { dmTotal: 0 };
                const dmTotal = json.data.reduce((sum, c) => sum + (Number(c && c.unread_count || 0) || 0), 0);
                return { dmTotal };
            })
            .catch(() => ({ dmTotal: 0 }))
            .then(({ dmTotal }) => {
                // Fetch communities to compute unread from joined groups
                return fetch('/api/communities', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : Promise.reject())
                    .then(j => {
                        const list = Array.isArray(j && j.data) ? j.data : [];
                        const lastSeenMap = getCommunityLastSeenMap();
                        const commUnread = list.reduce((acc, item) => {
                            try{
                                if(!item || !item.joined) return acc;
                                if(!item.last_message_at) return acc;
                                const lastAt = new Date(item.last_message_at);
                                const seenIso = lastSeenMap[item.slug];
                                const seenAt = seenIso ? new Date(seenIso) : null;
                                const hasNew = lastAt && (!seenAt || lastAt > seenAt);
                                return acc + (hasNew ? 1 : 0);
                            }catch(_){ return acc; }
                        }, 0);
                        const total = dmTotal + commUnread;
                        msgBadge.textContent = total > 0 ? String(total) : '';
                        msgBadge.style.display = total > 0 ? 'inline-block' : 'none';
                        const announcer = document.getElementById('unread-announcer');
                        if (announcer) { announcer.textContent = `You have ${total} unread messages`; }
                    })
                    .catch(() => {
                        // If communities fetch fails, fallback to DM-only
                        const total = dmTotal;
                        msgBadge.textContent = total > 0 ? String(total) : '';
                        msgBadge.style.display = total > 0 ? 'inline-block' : 'none';
                        const announcer = document.getElementById('unread-announcer');
                        if (announcer) { announcer.textContent = `You have ${total} unread messages`; }
                    });
            });
    }

    // Expose for other scripts (e.g., chat UI) to trigger immediate refresh after reads
    try { window.updateMessagesBadge = updateMessagesBadge; } catch(e){}
})();
