/* Minimal, self-contained chat JS for the new three-panel layout */

const state = {
    users: [
        { id: 1, name: 'Aarav', avatar: 'https://randomuser.me/api/portraits/men/12.jpg', status: 'Online' },
        { id: 2, name: 'Priya', avatar: 'https://randomuser.me/api/portraits/women/65.jpg', status: 'Last seen 2h ago' },
        { id: 3, name: 'Kabir', avatar: 'https://randomuser.me/api/portraits/men/28.jpg', status: 'Typing…' }
    ],
    messages: {
        1: [{ sender: 'other', text: 'Hey! Did you check the assignment?', time: Date.now() - 3600_000 }, { sender: 'user', text: 'Yup, after lunch 👍', time: Date.now() - 3500_000 }],
        2: [{ sender: 'other', text: 'Left a couple of comments on the PR.', time: Date.now() - 7300_000 }],
        3: [{ sender: 'other', text: 'Morning! Any blockers?', time: Date.now() - 86400_000 }]
    },
    current: null,
    term: '',
    communities: [
        { id: 'c1', name: 'AI & ML Club', members: 124, avatar: 'https://api.dicebear.com/7.x/shapes/svg?seed=aiml' },
        { id: 'c2', name: 'Entrepreneurship Hub', members: 89, avatar: 'https://api.dicebear.com/7.x/shapes/svg?seed=startup' },
        { id: 'c3', name: 'Open Source Circle', members: 57, avatar: 'https://api.dicebear.com/7.x/shapes/svg?seed=oss' }
    ],
    clubChats: [
        { id: 'g1', name: 'Robotics Club', unread: 3, avatar: 'https://api.dicebear.com/7.x/bottts-neutral/svg?seed=robot' },
        { id: 'g2', name: 'Drama Society', unread: 0, avatar: 'https://api.dicebear.com/7.x/thumbs/svg?seed=drama' },
        { id: 'g3', name: 'Music Ensemble', unread: 5, avatar: 'https://api.dicebear.com/7.x/fun-emoji/svg?seed=music' }
    ],
    recommended: [
        { id: 11, name: 'Rohan', role: 'Designer', avatar: 'https://randomuser.me/api/portraits/men/41.jpg', following: false },
        { id: 12, name: 'Neha', role: 'Data Analyst', avatar: 'https://randomuser.me/api/portraits/women/21.jpg', following: false },
        { id: 13, name: 'Ananya', role: 'Research Intern', avatar: 'https://randomuser.me/api/portraits/women/47.jpg', following: false }
    ]
};

const el = {
    list: null,
    search: null,
    msgArea: null,
    composer: null,
    input: null,
    name: null,
    status: null,
    avatar: null,
    details: null
};

function fmtTime(t) {
    return new Date(t).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function renderList() {
    const ul = el.list; ul.innerHTML = '';
    const items = state.users.filter(u => u.name.toLowerCase().includes(state.term.toLowerCase()));
    items.forEach(u => {
        const li = document.createElement('li');
        li.className = 'chat-item' + (state.current === u.id ? ' selected' : '');
        li.innerHTML = `
      <img class="avatar" src="${u.avatar}" alt="${u.name}" onerror="this.onerror=null;this.src='${window.assetAvatar || '/images/avatar5.png'}'">
      <div class="info">
        <div class="name">${u.name}</div>
        <div class="preview">${(state.messages[u.id] || []).slice(-1)[0]?.text || ' '}</div>
      </div>
      <div class="meta">
        <div>${(state.messages[u.id] || []).length ? fmtTime((state.messages[u.id] || []).slice(-1)[0].time) : ''}</div>
        ${unreadCount(u.id) ? `<span class="badge">${unreadCount(u.id)}</span>` : ''}
      </div>`;
        li.addEventListener('click', () => selectChat(u.id));
        ul.appendChild(li);
    });
}

function unreadCount(id) {
    const arr = state.messages[id] || [];
    return arr.filter(m => m.sender === 'other' && !m.read).length;
}

function selectChat(id) {
    state.current = id;
    const u = state.users.find(x => x.id === id);
    el.name.textContent = u.name;
    el.status.textContent = u.status;
    el.avatar.src = u.avatar;
    (state.messages[id] || []).forEach(m => { if (m.sender === 'other') m.read = true; });
    renderList();
    renderMessages();
    // No per-user details panel now; leave right panel static (communities + recommendations)
    el.input.focus();
}

function renderMessages() {
    const area = el.msgArea; area.innerHTML = '';
    if (!state.current) {
        const ph = document.createElement('div');
        ph.className = 'details-card';
        ph.innerHTML = '<div class="label">Welcome</div><div>Select a chat from the left to start messaging.</div>';
        area.appendChild(ph);
        return;
    }
    (state.messages[state.current] || []).forEach(m => {
        const div = document.createElement('div');
        div.className = 'msg ' + (m.sender === 'user' ? 'out' : 'in');
        div.innerHTML = `<div>${m.text}</div><span class="time">${fmtTime(m.time)}</span>`;
        area.appendChild(div);
    });
    area.scrollTop = area.scrollHeight;
}

function renderCommunities() {
    const ul = document.getElementById('community-list');
    if (!ul) return; ul.innerHTML = '';
    state.communities.forEach(c => {
        const li = document.createElement('li');
        li.className = 'community-item';
        li.innerHTML = `
                    <img class="avatar" src="${c.avatar}" alt="${c.name}">
                    <div class="info">
                        <div class="name">${c.name}</div>
                        <div class="meta">${c.members} members</div>
                    </div>`;
        ul.appendChild(li);
    });
}

function renderRecommended() {
    const ul = document.getElementById('recommend-list');
    if (!ul) return; ul.innerHTML = '';
    state.recommended.forEach(u => {
        const li = document.createElement('li');
        li.className = 'recommend-item';
        li.innerHTML = `
                    <img class="avatar" src="${u.avatar}" alt="${u.name}">
                    <div class="info">
                        <div class="name">${u.name}</div>
                        <div class="meta">${u.role}</div>
                    </div>
                    <button class="follow-btn" data-id="${u.id}">${u.following ? 'Following' : 'Follow'}</button>`;
        ul.appendChild(li);
    });
    ul.addEventListener('click', (e) => {
        const btn = e.target.closest('button.follow-btn'); if (!btn) return;
        const id = Number(btn.dataset.id);
        const user = state.recommended.find(r => r.id === id); if (!user) return;
        user.following = !user.following;
        btn.textContent = user.following ? 'Following' : 'Follow';
    });
}

function renderRightPanel() {
    renderCommunities();
    renderClubChats();
    renderRecommended();
}

function renderClubChats() {
    const ul = document.getElementById('club-chats-list'); if (!ul) return; ul.innerHTML = '';
    state.clubChats.forEach(g => {
        const li = document.createElement('li');
        li.className = 'club-item';
        li.innerHTML = `
          <img class="avatar" src="${g.avatar}" alt="${g.name}">
          <div class="info">
             <div class="name">${g.name}</div>
             <div class="meta">${g.unread ? g.unread + ' new messages' : 'No new messages'}</div>
          </div>`;
        li.addEventListener('click', () => {
            // Placeholder: in real impl would open group chat
            alert('Open group chat: ' + g.name);
        });
        ul.appendChild(li);
    });
}

function onSend(e) {
    e.preventDefault();
    if (!state.current) return;
    const text = el.input.value.trim(); if (!text) return;
    state.messages[state.current] = state.messages[state.current] || [];
    state.messages[state.current].push({ sender: 'user', text, time: Date.now() });
    el.input.value = '';
    renderMessages();
    renderList();
    // Simulate reply
    setTimeout(() => {
        state.messages[state.current].push({ sender: 'other', text: 'Got it.', time: Date.now() });
        renderMessages();
        renderList();
    }, 500);
}

function init() {
    // Map elements
    el.list = document.getElementById('convo-list');
    el.search = document.getElementById('chatSearch');
    el.msgArea = document.getElementById('message-area');
    el.composer = document.getElementById('composer');
    el.input = document.getElementById('composer-input');
    el.name = document.getElementById('chat-name');
    el.status = document.getElementById('chat-status');
    el.avatar = document.getElementById('chat-avatar');
    el.details = document.getElementById('details-body');

    // Wire events
    el.search.addEventListener('input', (e) => { state.term = e.target.value || ''; renderList(); });
    el.composer.addEventListener('submit', onSend);

    renderList();
    renderMessages();
    renderRightPanel();
}

if (document.readyState !== 'loading') init();
else document.addEventListener('DOMContentLoaded', init);
