// Minimal chat UI client focused on People suggestions and Follow/Connect flows.

(function(){
  // mobile viewport CSS variable
  function setDynamicVH(){ document.documentElement.style.setProperty('--vh', (window.innerHeight*0.01)+'px'); }
  setDynamicVH(); window.addEventListener('resize', setDynamicVH);

  // small toast helper
  function showToast(text, timeout=3000){ try{ let t = document.getElementById('chatUiToast'); if(!t){ t = document.createElement('div'); t.id='chatUiToast'; t.style.position='fixed'; t.style.right='16px'; t.style.bottom='16px'; t.style.padding='8px 12px'; t.style.background='rgba(0,0,0,0.8)'; t.style.color='#fff'; t.style.borderRadius='6px'; t.style.zIndex='9999'; document.body.appendChild(t); } t.textContent = text; t.style.opacity='1'; setTimeout(()=>{ try{ t.style.transition='opacity .3s'; t.style.opacity='0'; }catch(_){ } }, timeout); }catch(e){ console.debug('toast',e); } }

  // Demo fallback people (used if API not available or unauthenticated)
  let peopleYouMightKnow = [
    { id: 101, name: 'Rohan', photo: '/images/person5.jpg', subtitle: '' },
    { id: 102, name: 'Neha', photo: '/images/person6.jpg', subtitle: '' },
    { id: 103, name: 'Ananya', photo: '/images/avatar5.png', subtitle: '' }
  ];
  // Pagination state for suggestions
  let peoplePage = 1;
  let peopleHasMore = false;
  const seenPeople = new Set();
  let isLoadingPeople = false;
  let hideConnected = (localStorage.getItem('chat.hideConnected') === '1');

  const connectionState = {}; // id -> boolean
  const pendingState = {}; // id -> 'pending' for follow requests
  let contacts = []; // array of contact objects from server
  let currentConversationId = null;
  let currentCommunitySlug = null; // if set, composer sends to community chat
  // per-community last seen timestamps (ISO strings) stored in localStorage
  const communitySeenKey = 'chat.community.lastSeen';
  function getCommunityLastSeenMap(){ try{ return JSON.parse(localStorage.getItem(communitySeenKey)||'{}'); }catch(_){ return {}; } }
  function setCommunityLastSeen(slug, iso){ try{ const map = getCommunityLastSeenMap(); if(slug){ map[slug] = iso || new Date().toISOString(); localStorage.setItem(communitySeenKey, JSON.stringify(map)); } }catch(_){ } }
  function getCommunityLastSeen(slug){ const m = getCommunityLastSeenMap(); return m && slug ? m[slug] || null : null; }
  // Cross-tab/channel sync for follow/connect changes
  let bc = null;
  try {
    bc = new BroadcastChannel('social-connect');
    bc.onmessage = (e)=>{
      try{
        const d = e && e.data ? e.data : {};
        if(d && d.type === 'follow-updated' && d.userId){
          const uid = Number(d.userId);
          if(d.status === 'accepted'){
            connectionState[uid] = true; try{ delete pendingState[uid]; }catch(_){ }
          } else if(d.status === 'pending'){
            try{ delete connectionState[uid]; }catch(_){ }
            pendingState[uid] = 'pending';
          } else if(d.status === 'withdrawn' || d.status === 'unfollowed'){
            try{ delete pendingState[uid]; delete connectionState[uid]; }catch(_){ }
          }
          try{ renderPeopleList(); }catch(_){ }
          try{ loadContacts(); }catch(_){ }
        }
      }catch(_){ }
    };
  } catch(_){ /* ignore if BroadcastChannel unsupported */ }

  const peopleList = document.getElementById('peopleList');
  const messageList = document.getElementById('messageList');
  const chatHeaderName = document.getElementById('chatHeaderName');
  const chatHeaderAvatar = document.getElementById('chatHeaderAvatar');
  const chatList = document.getElementById('chatList');
  const peopleFooter = document.getElementById('peopleFooter');
  const hideConnectedToggle = document.getElementById('hideConnectedToggle');

  function safeSrc(src){ return src || '/images/avatar5.png'; }
  function csrf(){ return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
  function responseLooksLikeHtml(resp){ try{ const ct = resp.headers.get('content-type') || ''; return ct.indexOf('text/html') !== -1; }catch(e){ return false; } }

  // Keep latest messages visible
  function scrollMessagesToBottom(opts){
    try{
      const el = document.getElementById('messageList');
      if(!el) return;
      const behavior = (opts && opts.instant) ? 'auto' : 'smooth';
      requestAnimationFrame(()=>{ try{ el.scrollTo({ top: el.scrollHeight, behavior }); }catch(_){ el.scrollTop = el.scrollHeight; } });
    }catch(_){ }
  }

  // Helper: format a timestamp-ish value to a short time string
  function formatTime(t){
    try{
      const d = (typeof t === 'string' || typeof t === 'number') ? new Date(t) : (t instanceof Date ? t : null);
      if(!d || isNaN(d.getTime())) return '';
      const now = new Date();
      if(d.toDateString() === now.toDateString()){
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      }
      return d.toLocaleDateString();
    }catch(e){ return ''; }
  }

  // Render a small status span for sent messages. Message object may include
  // properties like `seen` (boolean) or `status` ('sent'|'seen').
  function renderStatusSpan(m){
    try{
      const st = (m && (m.seen || m.status === 'seen')) ? 'seen' : 'sent';
      return `<span class="msg-status ${st}"></span>`;
    }catch(e){ return `<span class="msg-status sent"></span>`; }
  }

  // Update a message DOM node's status class based on server message object
  function updateMessageStatusInDOM(msg){
    try{
      if(!msg || !msg.id) return;
      const node = document.querySelector(`.chat-message[data-msg-id='${msg.id}']`);
      if(!node) return;
      const span = node.querySelector('.msg-status');
      const isSeen = !!(msg.seen || msg.status === 'seen' || msg.read === true || msg.is_read === true);
      if(span){ span.classList.remove('sent','seen'); span.classList.add(isSeen ? 'seen' : 'sent'); }
      else if(node.classList.contains('sent')){ node.insertAdjacentHTML('beforeend', renderStatusSpan(msg)); }
    }catch(e){ console.debug('updateMessageStatusInDOM', e); }
  }

  // Convenience: mark a message as seen locally (and update DOM). Server should
  // also send events or next fetch should reflect actual seen state.
  function markMessageSeen(msgId){
    try{
      const node = document.querySelector(`.chat-message[data-msg-id='${msgId}']`);
      if(!node) return;
      const span = node.querySelector('.msg-status');
      if(span){ span.classList.remove('sent'); span.classList.add('seen'); }
    }catch(e){ console.debug('markMessageSeen', e); }
  }

  // Helper: truncate long display names to a maximum length and append ellipsis
  function truncateName(name, maxLen = 12){
    if(!name) return '';
    const s = String(name).trim();
    if(s.length <= maxLen) return s;
    return s.slice(0, maxLen).trim() + '...';
  }

  function renderPeopleSkeleton(count = 4){
    if(!peopleList) return;
    peopleList.setAttribute('aria-busy','true');
    peopleList.innerHTML = '';
    for(let i=0;i<count;i++){
      const row = document.createElement('div');
      row.className = 'skeleton-row';
      row.innerHTML = `
        <div class="skeleton-avatar skeleton-shimmer"></div>
        <div class="flex-1">
          <div class="skeleton-line long skeleton-shimmer"></div>
          <div class="skeleton-line short skeleton-shimmer"></div>
        </div>
      `;
      peopleList.appendChild(row);
    }
  }

  function renderPeopleList(){
    if(!peopleList) return;
    peopleList.setAttribute('aria-busy', isLoadingPeople ? 'true' : 'false');
    peopleList.innerHTML = '';
    // Apply client-side filter
    const items = hideConnected ? peopleYouMightKnow.filter(p => !connectionState[p.id]) : peopleYouMightKnow.slice();

    if(items.length === 0 && !isLoadingPeople){
      const empty = document.createElement('div');
      empty.className = 'muted text-sm';
      empty.innerHTML = '<div class="flex items-center gap-2 text-textMuted"><span aria-hidden="true">🔍</span><span>No suggestions right now. Try following more people or check back later.</span></div>';
      peopleList.appendChild(empty);
    }

    items.forEach(person => {
      const wrapper = document.createElement('div');
      wrapper.className = 'person-row';
      wrapper.setAttribute('data-person-id', String(person.id));
      const connected = !!connectionState[person.id];
      const pending = pendingState[person.id];
      const subtitle = person.subtitle || person.title || person.bio || '';
      wrapper.innerHTML = `
  <img class="avatar" src="${safeSrc(person.photo)}" alt="${escapeHtml(person.name)}" onerror="this.onerror=null;this.src='/images/avatar5.png'" />
        <div class="person-info"><span class="name">${escapeHtml(truncateName(person.name, connected ? 8 : 12))}</span>${ subtitle ? `<div class="sub">${escapeHtml(truncateName(subtitle, 30))}</div>` : '' }</div>
      `;
      const action = document.createElement('div'); action.className = 'person-action';
      if(!connected){
        if(pending){
          const withdrawBtn = document.createElement('button');
          withdrawBtn.type='button'; withdrawBtn.className='withdraw-btn';
          withdrawBtn.setAttribute('data-withdraw-id', String(person.id));
          withdrawBtn.setAttribute('aria-label', `Withdraw request for ${person.name}`);
          withdrawBtn.textContent = 'Withdraw';
          action.appendChild(withdrawBtn);
        } else {
          const followBtn = document.createElement('button'); followBtn.type='button'; followBtn.className='follow-btn'; followBtn.setAttribute('data-follow-id', String(person.id));
          followBtn.setAttribute('aria-label', `Follow ${person.name}`);
          followBtn.textContent='Follow';
          action.appendChild(followBtn);
        }
      } else {
        const badge = document.createElement('span'); badge.className='connected-badge'; badge.setAttribute('aria-label', `Connected with ${person.name}`); badge.title = 'Connected'; badge.textContent='Connected'; action.appendChild(badge);
      }
      wrapper.appendChild(action);
      peopleList.appendChild(wrapper);
    });

    // Render or update a Show more button below the list when more pages available
    try {
      const footer = peopleFooter || document.querySelector('.people-footer') || document.getElementById('followRequestsContainer')?.parentElement;
      if(footer){
        let btn = document.getElementById('peopleShowMore');
        if(peopleHasMore){
          if(!btn){
            btn = document.createElement('button');
            btn.id = 'peopleShowMore';
            btn.textContent = 'Show more';
            btn.style.marginTop = '8px';
            btn.style.width = '100%';
            btn.style.border = '0';
            btn.style.padding = '.5rem .75rem';
            btn.style.borderRadius = '.5rem';
            btn.style.cursor = 'pointer';
            btn.style.background = 'var(--primary-light, #edf2fc)';
            btn.addEventListener('click', function(){
              btn.disabled = true; btn.style.opacity = '.6';
              (async()=>{ try{ await loadPeopleSuggestions({ append:true }); } finally { btn.disabled = false; btn.style.opacity = '1'; } })();
            });
            footer.appendChild(btn);
          } else {
            btn.style.display = '';
          }
        } else if(btn){
          btn.style.display = 'none';
        }
      }
    } catch(e){ /* ignore */ }
  }

  async function loadPeopleSuggestions(opts){
    const options = opts || {};
    if(!peopleList){ return renderPeopleList(); }
    try{
      isLoadingPeople = true;
      if(!options.append){ renderPeopleSkeleton(4); }
      // Build query with pagination; if appending, request next page else reset to first page
      if(options.append){ peoplePage = peoplePage + 1; } else { peoplePage = 1; seenPeople.clear(); }
      const url = `/api/people/suggestions?per_page=50&page=${peoplePage}`;
      const resp = await fetch(url, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(!resp.ok || responseLooksLikeHtml(resp)){
        // Fall back to demo data if unauthenticated or server-side rendered HTML returned
        peopleHasMore = false;
        return renderPeopleList();
      }
      const payload = await resp.json();
      if(payload && Array.isArray(payload.data)){
        const mapped = payload.data.map(u=>{
          const mc = (typeof u.mutual_count === 'number') ? u.mutual_count : 0;
          const dept = u.department || '';
          const mLabel = mc > 0 ? `${mc} mutual` : '';
          const subtitle = (mLabel && dept) ? `${mLabel} · ${dept}` : (mLabel || dept || '');
          return { id:u.id, name:u.name, photo:u.photo||'/images/avatar5.png', subtitle };
        });
        if(options.append){
          // Append unique items only
          mapped.forEach(item=>{ if(!seenPeople.has(String(item.id))){ seenPeople.add(String(item.id)); peopleYouMightKnow.push(item); } });
        } else {
          peopleYouMightKnow = [];
          mapped.forEach(item=>{ if(!seenPeople.has(String(item.id))){ seenPeople.add(String(item.id)); peopleYouMightKnow.push(item); } });
        }
      }
      // Pagination info
      try{ peopleHasMore = !!(payload && payload.pagination && payload.pagination.has_more); }catch(_){ peopleHasMore = false; }
    }catch(err){ console.debug('loadPeopleSuggestions', err); }
    finally { isLoadingPeople = false; }
    renderPeopleList();
  }

  // Initialize pendingState from Sent follow requests so UI can render Withdraw state
  async function loadPendingSentMap(){
    try{
      const rs = await fetch('/api/follow-requests/sent', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(rs.ok && !responseLooksLikeHtml(rs)){
        const p2 = await rs.json(); const sent = (p2 && Array.isArray(p2.data)) ? p2.data : [];
        // Reset and repopulate pending state based on server
        Object.keys(pendingState).forEach(k=>{ delete pendingState[k]; });
        sent.forEach(s=>{ if(s && s.id){ pendingState[Number(s.id)] = 'pending'; } });
        try{ renderPeopleList(); }catch(_){ }
      }
    }catch(_){ /* ignore */ }
  }

  // Load contacts (users the current user follows and can chat with)
  async function loadContacts(){
    try{
      const resp = await fetch('/api/chats', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(!resp.ok || responseLooksLikeHtml(resp)) return; // unauthenticated or error -> keep local state
      const payload = await resp.json();
      if(payload && Array.isArray(payload.data)){
  // reset connectionState and set returned contacts as connected
        Object.keys(connectionState).forEach(k=>{ delete connectionState[k]; });
        // clear pending flags for contacts that are now accepted
        Object.keys(pendingState).forEach(k=>{ if(payload.data.find(c=>String(c.id)===String(k))){ delete pendingState[k]; } });
        contacts = payload.data.slice();
  // Keep people suggestions intact (do not remove accepted contacts) so the
  // "People you may know" list includes all non-banned users. This allows
  // re-discovery of existing contacts from the suggestions UI.
        contacts.forEach(c => { if(c && c.id) connectionState[c.id] = true; });
        renderChatList();
      }
    }catch(err){ console.debug('loadContacts', err); }
  }

  // Follow request APIs: load and render incoming follow requests
  // We'll support two request tabs: Received (incoming) and Sent (outgoing)
  async function loadFollowRequests(){
    const container = document.getElementById('followRequestsList');
    const countBadge = document.getElementById('requestsCount');
    if(!container) return;
    container.innerHTML = '<div class="loading">Loading...</div>';
    try{
      // fetch incoming
      const resp = await fetch('/api/follow-requests', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(!resp.ok || responseLooksLikeHtml(resp)){
        container.innerHTML = '<div class="muted">Unable to load requests</div>';
        if(countBadge) countBadge.textContent = '0';
        return;
      }
      const payload = await resp.json(); const rows = (payload && Array.isArray(payload.data)) ? payload.data : [];
      if(countBadge){
        if(rows.length > 0){
          countBadge.textContent = String(rows.length);
          countBadge.style.display = 'inline-block';
        } else {
          countBadge.textContent = '';
          countBadge.style.display = 'none';
        }
      }

      // Also fetch sent requests
      let sent = [];
      try{
        const rs = await fetch('/api/follow-requests/sent', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
        if(rs.ok && !responseLooksLikeHtml(rs)){
          const p2 = await rs.json(); sent = (p2 && Array.isArray(p2.data)) ? p2.data : [];
        }
      }catch(e){ /* ignore sent fetch errors */ }

      // Render tabs
      container.innerHTML = `<div class="fr-tabs"><button id="frTabReceived" class="active">Received (${rows.length})</button><button id="frTabSent">Sent (${sent.length})</button></div><div id="frTabContent" class="fr-tab-content"></div>`;
      const tabContent = document.getElementById('frTabContent');
      const tabR = document.getElementById('frTabReceived');
      const tabS = document.getElementById('frTabSent');

      function renderReceived(){
        tabContent.innerHTML = '';
        if(rows.length === 0) { tabContent.innerHTML = '<div class="muted">No requests</div>'; return; }
        rows.forEach(r=>{
          const el = document.createElement('div'); el.className='follow-request-row'; el.setAttribute('data-id', String(r.id));
          el.innerHTML = `<div class="fr-left"><img src="${safeSrc(r.photo)}" class="avatar" style="width:32px;height:32px;border-radius:50%;margin-right:8px;vertical-align:middle;"/> <span class="fr-name">${escapeHtml(r.name)}</span></div><div class="fr-actions" style="float:right"><button class="fr-accept" data-id="${r.id}"><span class="fr-accept-label">Accept</span></button> <button class="fr-reject" data-id="${r.id}"><span class="fr-reject-label">Decline</span></button></div><div style="clear:both"></div>`;
          tabContent.appendChild(el);
        });
      }

      function renderSent(){
        tabContent.innerHTML = '';
        if(sent.length === 0) { tabContent.innerHTML = '<div class="muted">No sent requests</div>'; return; }
        sent.forEach(s=>{
          const el = document.createElement('div'); el.className='follow-request-row sent-row'; el.setAttribute('data-id', String(s.id));
          el.innerHTML = `<div class="fr-left"><img src="${safeSrc(s.photo)}" class="avatar" style="width:32px;height:32px;border-radius:50%;margin-right:8px;vertical-align:middle;"/> <span class="fr-name">${escapeHtml(s.name)}</span></div><div class="fr-actions" style="float:right"><button class="fr-withdraw" data-id="${s.id}"><span class="fr-withdraw-label">Withdraw</span></button></div><div style="clear:both"></div>`;
          tabContent.appendChild(el);
        });
      }

      // initial render
      renderReceived();
      tabR.addEventListener('click', ()=>{ tabR.classList.add('active'); tabS.classList.remove('active'); renderReceived(); });
      tabS.addEventListener('click', ()=>{ tabS.classList.add('active'); tabR.classList.remove('active'); renderSent(); });

    }catch(err){ console.debug('loadFollowRequests', err); container.innerHTML = '<div class="muted">Failed to load</div>'; }
  }

  async function acceptRequest(id){
    const btn = document.querySelector(`.fr-accept[data-id='${id}']`);
    if(btn){ btn.disabled = true; const inner = btn.innerHTML; btn.innerHTML = '<span class="fr-spinner"></span>'; }
    try{
      const resp = await fetch(`/api/follow-requests/${id}/accept`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
      if(!resp.ok){ showToast('Failed to accept'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
      showToast('Request accepted');
      // refresh both lists
      await loadFollowRequests();
      await loadContacts();
      return true;
    }catch(err){ console.error('acceptRequest', err); showToast('Failed'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
  }

  async function rejectRequest(id){
    const btn = document.querySelector(`.fr-reject[data-id='${id}']`);
    if(btn){ btn.disabled = true; const inner = btn.innerHTML; btn.innerHTML = '<span class="fr-spinner" style="border-top-color:var(--text-muted);width:12px;height:12px;border:2px solid rgba(0,0,0,0.06);border-top-color:var(--text-muted);"></span>'; }
    try{
      const resp = await fetch(`/api/follow-requests/${id}/reject`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
      if(!resp.ok){ showToast('Failed to reject'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
      showToast('Request rejected');
      await loadFollowRequests();
      return true;
    }catch(err){ console.error('rejectRequest', err); showToast('Failed'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
  }

  // Withdraw a sent follow request
  async function withdrawRequest(id){
    const btn = document.querySelector(`.fr-withdraw[data-id='${id}']`) || document.querySelector(`[data-withdraw-id='${id}']`);
    if(btn){ btn.disabled = true; const inner = btn.innerHTML; btn.innerHTML = '<span class="fr-spinner"></span>'; }
    try{
      const resp = await fetch(`/api/follow-requests/${id}/withdraw`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
      if(!resp.ok){ showToast('Failed to withdraw'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
      showToast('Request withdrawn');
  // locally clear pending flag so the People list updates immediately
  try{ delete pendingState[id]; }catch(_){ }
  try{ renderPeopleList(); }catch(_){ }
  await loadFollowRequests();
  try{ await loadPeopleSuggestions(); }catch(_){ }
      try{ if(bc) bc.postMessage({ type:'follow-updated', userId: Number(id), status: 'withdrawn' }); }catch(_){ }
      return true;
    }catch(err){ console.error('withdrawRequest', err); showToast('Failed'); if(btn){ btn.disabled=false; btn.innerHTML = inner; } return false; }
  }

  function renderChatList(){
    if(!chatList) return;
    chatList.innerHTML = '';
    contacts.forEach(c=>{
      const li = document.createElement('li');
      li.className = 'chat-item';
      li.setAttribute('data-user-id', String(c.id));
      const timeLabel = c.last_time ? formatTime(c.last_time) : '';
      const unreadBadge = c.unread_count ? (`<div class="ci-unread"><span class="badge">${c.unread_count}</span></div>`) : '';
      li.innerHTML = `
  <div class="avatar-wrap"><img src="${safeSrc(c.photo)}" class="avatar" onerror="this.onerror=null;this.src='/images/avatar5.png'"/></div>
        <div class="ci-main">
          <div class="ci-name">${escapeHtml(c.name||'')}</div>
          <div class="ci-last">${escapeHtml(c.last_message||'')}</div>
        </div>
        <div class="ci-meta">
          ${timeLabel ? `<div class="ci-time">${escapeHtml(timeLabel)}</div>` : ''}
          ${unreadBadge}
        </div>
      `;
      chatList.appendChild(li);
    });
  }

  async function followUser(fid){
    const resp = await fetch(`/users/${fid}/follow`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
    return resp;
  }

  function onPeopleListClick(e){
    const withdrawBtn = e.target.closest('[data-withdraw-id]');
    if(withdrawBtn){
      e.preventDefault(); e.stopPropagation();
      const wid = Number(withdrawBtn.getAttribute('data-withdraw-id')) || 0; if(!wid) return;
      withdrawBtn.dataset.orig = withdrawBtn.textContent;
      withdrawBtn.disabled = true; withdrawBtn.style.opacity = '.6'; withdrawBtn.textContent = 'Withdrawing...';
      (async()=>{
        try{ await withdrawRequest(wid); }
        finally{ try{ withdrawBtn.disabled=false; withdrawBtn.style.opacity='1'; withdrawBtn.textContent = withdrawBtn.dataset.orig || 'Withdraw'; }catch(_){ } }
      })();
      return;
    }
    const followBtn = e.target.closest('[data-follow-id]');
    if(followBtn){
      e.preventDefault(); e.stopPropagation();
      const fid = Number(followBtn.getAttribute('data-follow-id')) || 0; if(!fid) return;
      // show immediate UI feedback
      followBtn.dataset.orig = followBtn.textContent;
      followBtn.disabled = true; followBtn.style.opacity = '.6'; followBtn.textContent = 'Following...';
      (async ()=>{
        try{
          const resp = await followUser(fid);
          if(responseLooksLikeHtml(resp)){
            const footer = document.querySelector('.people-footer'); if(footer && !footer.querySelector('.people-auth-hint')){ const hint = document.createElement('div'); hint.className='people-auth-hint'; hint.innerHTML='<a href="/login">Sign in</a> to follow'; footer.appendChild(hint); }
            return;
          }
          if(!resp.ok){ console.warn('follow failed', resp.status); return; }
          // parse JSON response (controller returns status & target when Accept: application/json)
          let j = {};
          try{ j = await resp.json(); }catch(_){ }
          // If server reports accepted, mark connected. If pending, leave as not fully connected.
          if(j.status === 'accepted' || j.message === 'You are now following' || j.message === 'Now following'){
            connectionState[fid] = true;
            try{ delete pendingState[fid]; }catch(_){ }
            showToast('Connected');
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: fid, status: 'accepted' }); }catch(_){ }
          } else if(j.status === 'pending' || j.message === 'Follow request sent'){
            // mark as requested
            pendingState[fid] = 'pending';
            showToast('Follow request sent');
            // refresh requests so the Sent tab shows the new pending request immediately
            try{ await loadFollowRequests(); }catch(_){ }
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: fid, status: 'pending' }); }catch(_){ }
          } else if(j.message === 'Unfollowed'){
            // server deleted follow row
            try{ delete connectionState[fid]; delete pendingState[fid]; }catch(_){}
            showToast('Unfollowed');
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: fid, status: 'unfollowed' }); }catch(_){ }
          }
          // Re-render and refresh contacts so chat list reflects new follow
          renderPeopleList();
          try{ await loadContacts(); }catch(_){ }
        }catch(err){ console.error('follow error', err); }
        finally{ try{ followBtn.disabled=false; followBtn.style.opacity='1'; }catch(_){ } }
      })();
      return;
    }

    const personRow = e.target.closest('[data-person-id]'); if(!personRow) return;
    const pid = Number(personRow.getAttribute('data-person-id')) || 0; const person = peopleYouMightKnow.find(p=>p.id===pid); if(!person) return;
    if(chatHeaderName) chatHeaderName.textContent = person.name; if(chatHeaderAvatar) chatHeaderAvatar.src = safeSrc(person.photo);
    const connected = !!connectionState[pid];
  if(!connected){
      if(messageList) messageList.innerHTML = `<div class="connect-prompt"><p>Follow to start a conversation with ${person.name}.</p><button id="connectNowBtn">Follow & Connect</button></div>`;
      const btn = document.getElementById('connectNowBtn');
      if(btn) btn.addEventListener('click', async ()=>{
        try{
          btn.dataset.orig = btn.textContent;
          btn.disabled = true; btn.style.opacity = '.6'; btn.textContent = 'Connecting...';
          const resp = await followUser(pid);
          if(responseLooksLikeHtml(resp)){
            const footer = document.querySelector('.people-footer');
            if(footer && !footer.querySelector('.people-auth-hint')){
              const hint = document.createElement('div'); hint.className='people-auth-hint'; hint.innerHTML='<a href="/login">Sign in</a> to follow'; footer.appendChild(hint);
            }
            return;
          }
          if(!resp.ok){ console.warn('connect follow failed', resp.status); return; }
          let j = {};
          try{ j = await resp.json(); }catch(_){ }
          if(j.status === 'accepted' || j.message === 'You are now following' || j.message === 'Now following'){
            connectionState[pid] = true;
            try{ delete pendingState[pid]; }catch(_){ }
            showToast('Connected');
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: pid, status: 'accepted' }); }catch(_){ }
          } else if(j.status === 'pending' || j.message === 'Follow request sent'){
            pendingState[pid] = 'pending';
            showToast('Follow request sent');
            // refresh requests so Sent tab updates without manual refresh
            try{ await loadFollowRequests(); }catch(_){ }
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: pid, status: 'pending' }); }catch(_){ }
          } else if(j.message === 'Unfollowed'){
            try{ delete connectionState[pid]; delete pendingState[pid]; }catch(_){}
            showToast('Unfollowed');
            try{ if(bc) bc.postMessage({ type:'follow-updated', userId: pid, status: 'unfollowed' }); }catch(_){ }
          }
          renderPeopleList();
          try{ await loadContacts(); }catch(_){ }
          if(messageList) messageList.innerHTML = `<div class="system">You are now connected to ${person.name}. Start the conversation!</div>`;
        }catch(err){ console.error('connect follow error', err); }
        finally{ try{ btn.disabled=false; btn.style.opacity='1'; btn.textContent = btn.dataset.orig || 'Follow'; }catch(_){ } }
      });
    }
    else {
      // Load conversation messages and show composer
      loadConversation(pid);
    }
  }

  // Load conversation messages for a connected contact
  async function loadConversation(otherId){
    // switching to direct chat cancels community mode
    currentCommunitySlug = null;
    try{ stopStatusPolling(); }catch(_){ }
    if(!messageList) return;
    messageList.innerHTML = '<div class="loading">Loading conversation...</div>';
    try{
      const resp = await fetch(`/api/chats/${otherId}/messages`, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(responseLooksLikeHtml(resp)){
        messageList.innerHTML = '<div class="system">Please <a href="/login">sign in</a> to view messages.</div>';
        return;
      }
      if(!resp.ok){ messageList.innerHTML = '<div class="system">Unable to load messages.</div>'; return; }
      const payload = await resp.json(); const msgs = (payload && Array.isArray(payload.data)) ? payload.data : [];
      // render messages
      const html = msgs.map(m=>{
        const me = (m.sender_id === (window.APP_USER_ID || null));
        const ts = formatTime(m.time || m.created_at || m.timestamp || '');
        const shortCls = (m.text && String(m.text).trim().length < 28) ? ' short' : '';
        // include data-msg-id so we can update status later; include status span for sent messages
        const idAttr = m.id ? ` data-msg-id="${m.id}"` : '';
        const statusHtml = me ? renderStatusSpan(m) : '';
        return `<div class="chat-message ${me? 'sent':'recv'}${shortCls}"${idAttr}><div class="text">${escapeHtml(m.text)}</div><div class="time">${escapeHtml(ts)}</div>${statusHtml}</div>`;
      }).join('');
      // render messages container (we keep bottom form intact)
  messageList.innerHTML = `<div class="messages">${html}</div>`;
  // Reflect any seen/read flags in the rendered messages immediately
  try{ if(Array.isArray(msgs)){ msgs.forEach(m=>{ try{ updateMessageStatusInDOM(m); }catch(_){ } }); } }catch(_){ }
      // set current conversation id so bottom form can send
      currentConversationId = otherId;
  // show fixed composer (if present) and remove any inline composer
  try{ const fixed = document.getElementById('messageForm'); if(fixed) fixed.style.display = ''; const inline = document.querySelector('.composer-inline'); if(inline) inline.remove(); }catch(_){ }
      // focus input and scroll to bottom
      try{ document.getElementById('messageInput')?.focus(); }catch(_){ }
      scrollMessagesToBottom({ instant: true });
      // attach inline composer only when the page does NOT already have the fixed bottom #messageForm
      if(!document.getElementById('messageForm')){
        const sendContainer = document.createElement('div'); sendContainer.className='composer-inline';
        sendContainer.innerHTML = `<textarea id="composerText" placeholder="Type a message..."></textarea><button id="sendMsgBtn">Send</button>`;
        messageList.appendChild(sendContainer);
        const sendBtn = document.getElementById('sendMsgBtn'); const ta = document.getElementById('composerText');
        if(sendBtn && ta){
          sendBtn.addEventListener('click', async ()=>{
            const text = ta.value.trim(); if(!text) return; sendBtn.disabled=true; sendBtn.style.opacity='.6';
            try{
              const created = await sendMessage(otherId, text);
              if(created){ // append message
                const ms = document.querySelector('.messages'); const now = formatTime(created.time || created.created_at || new Date().toISOString()); const shortCls = (created && created.text && String(created.text).trim().length < 28) ? ' short' : '';
                const item = document.createElement('div'); item.className = 'chat-message sent'+shortCls; if(created.id) item.setAttribute('data-msg-id', created.id);
                item.innerHTML = `<div class="text">${escapeHtml(created.text || text)}</div><div class="time">${escapeHtml(now)}</div>` + renderStatusSpan(created);
                if(ms) ms.appendChild(item); ta.value='';
                // also update chat list last message
                const chatRow = document.querySelector(`#chatList [data-user-id='${otherId}'] .ci-last`);
                if(chatRow) chatRow.textContent = created.text || text;
                scrollMessagesToBottom();
                announceLive('Message sent');
              }
            }catch(err){ console.error('send msg err', err); }
            finally{ sendBtn.disabled=false; sendBtn.style.opacity='1'; }
          });
        }
      } else {
        // when #messageForm exists we use the fixed bottom composer — avoid duplicate inline composer
      }
  // After loading messages, refresh contacts so unread counts are cleared (server marks messages read)
  try{ await loadContacts(); }catch(_){ }
  // Ask server to mark conversation as read and update any message statuses it returns
  try{ await markConversationRead(otherId); }catch(_){ }
  // Immediately refresh the header Messages badge to reflect reads
  try{ if(window.updateMessagesBadge) window.updateMessagesBadge(); }catch(_){ }
  // Begin lightweight status polling for this DM
  try{ startStatusPolling(); }catch(_){ }
    }catch(err){ console.error('loadConversation', err); messageList.innerHTML = '<div class="system">Failed to load conversation.</div>'; }
  }

  // Load community (group) chat messages for a joined community
  async function loadCommunityChat(slug, displayName){
    if(!messageList) return;
    messageList.innerHTML = '<div class="loading">Loading community chat...</div>';
    try{
      const resp = await fetch(`/api/communities/${encodeURIComponent(slug)}/messages`, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(responseLooksLikeHtml(resp)){
        messageList.innerHTML = '<div class="system">Please <a href="/login">sign in</a> to view messages.</div>';
        return;
      }
      if(resp.status === 403){ messageList.innerHTML = '<div class="system">Join this community to view messages.</div>'; return; }
      if(!resp.ok){ messageList.innerHTML = '<div class="system">Unable to load community messages.</div>'; return; }
      const payload = await resp.json(); const msgs = (payload && Array.isArray(payload.data)) ? payload.data : [];
      const html = msgs.map(m=>{
        const me = (m.sender_id === (window.APP_USER_ID || null));
        const ts = formatTime(m.created_at || m.time || m.timestamp || '');
        const shortCls = (m.text && String(m.text).trim().length < 28) ? ' short' : '';
        return `<div class="chat-message ${me? 'sent':'recv'}${shortCls}"><div class="text">${escapeHtml(m.text)}</div><div class="time">${escapeHtml(ts)}</div></div>`;
      }).join('');
      messageList.innerHTML = `<div class="messages">${html}</div>`;
      // enter community mode for composer
      currentConversationId = null;
      currentCommunitySlug = slug;
      try{ stopStatusPolling(); }catch(_){ }
  // mark this community as seen now to clear unread badge
      try{
        setCommunityLastSeen(slug, new Date().toISOString());
        const card = document.querySelector(`.community-card[data-community='${CSS.escape(slug)}']`);
        if(card){ const nb = card.querySelector('.new-badge'); if(nb) nb.remove(); }
        try{ if(window.updateMessagesBadge) window.updateMessagesBadge(); }catch(_){ }
      }catch(_){ }
      // show fixed composer
      try{ const fixed = document.getElementById('messageForm'); if(fixed) fixed.style.display = ''; }catch(_){ }
      // focus input and scroll to bottom
      try{ document.getElementById('messageInput')?.focus(); }catch(_){ }
      scrollMessagesToBottom({ instant: true });
      // update header title/avatar with community visual if available
      try{
        if(chatHeaderName) chatHeaderName.textContent = displayName || (slug.charAt(0).toUpperCase()+slug.slice(1));
        if(chatHeaderAvatar) chatHeaderAvatar.src = 'Shoolini Social/images/photo1.png';
      }catch(_){ }
    }catch(err){ console.error('loadCommunityChat', err); messageList.innerHTML = '<div class="system">Failed to load community chat.</div>'; }
  }

  // Send message to other user (returns true on success)
  async function sendMessage(otherId, text){
    try{
      const resp = await fetch(`/api/chats/${otherId}/messages`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json', 'Content-Type':'application/json' }, body: JSON.stringify({ message: text }) });
      if(responseLooksLikeHtml(resp)){
        // not authenticated
        const footer = document.querySelector('.people-footer'); if(footer && !footer.querySelector('.people-auth-hint')){ const hint = document.createElement('div'); hint.className='people-auth-hint'; hint.innerHTML='<a href="/login">Sign in</a> to chat'; footer.appendChild(hint); }
        return false;
      }
      if(resp.status === 403){ const j = await resp.json().catch(()=>({})); const msg = j.message || 'You are not connected to this user'; const ms = document.querySelector('.messages'); if(ms) ms.insertAdjacentHTML('beforeend', `<div class="system">${escapeHtml(msg)}</div>`); return false; }
      if(!resp.ok){ console.warn('sendMessage failed', resp.status); return false; }
      const payload = await resp.json().catch(()=>null);
      // return the created message data when available
      return payload && payload.data ? payload.data : true;
    }catch(err){ console.error('sendMessage error', err); return false; }
  }

  // Send message to a community (returns created object or true)
  async function sendCommunityMessage(slug, text){
    try{
      const resp = await fetch(`/api/communities/${encodeURIComponent(slug)}/messages`, {
        method:'POST',
        credentials:'same-origin',
        headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json', 'Content-Type':'application/json' },
        body: JSON.stringify({ message: text })
      });
      if(responseLooksLikeHtml(resp)){
        const panel = document.getElementById('rightProfilePanel');
        if(panel && !panel.querySelector('.people-auth-hint')){
          const hint = document.createElement('div'); hint.className='people-auth-hint'; hint.innerHTML='<a href="/login">Sign in</a> to chat'; panel.appendChild(hint);
        }
        return false;
      }
      if(resp.status === 403){
        const j = await resp.json().catch(()=>({}));
        const msg = j.message || 'Join this community to send messages';
        const ms = document.querySelector('.messages'); if(ms) ms.insertAdjacentHTML('beforeend', `<div class="system">${escapeHtml(msg)}</div>`);
        return false;
      }
      if(!resp.ok){ console.warn('sendCommunityMessage failed', resp.status); return false; }
      const payload = await resp.json().catch(()=>null);
      return payload && payload.data ? payload.data : true;
    }catch(err){ console.error('sendCommunityMessage error', err); return false; }
  }

  // Mark conversation as read on the server (best-effort). Server may return
  // updated message objects indicating they are now seen/read.
  async function markConversationRead(otherId){
    try{
      const resp = await fetch(`/api/chats/${otherId}/read`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
      if(!resp.ok) return;
      const payload = await resp.json().catch(()=>null);
      // If server returns list of updated messages, update their status in DOM
      const updated = (payload && (Array.isArray(payload.updated) ? payload.updated : (Array.isArray(payload.data) ? payload.data : null)));
      if(Array.isArray(updated)){
        updated.forEach(m=>{ try{ updateMessageStatusInDOM(m); }catch(_){ } });
      }
    }catch(e){ /* ignore errors */ }
  }

  // Wire bottom form (#messageForm) to send messages for the current conversation
  (function wireBottomForm(){
    try{
      const form = document.getElementById('messageForm'); const input = document.getElementById('messageInput');
      if(!form || !input) return;
    form.style.display = 'none'; // hide composer by default
    form.addEventListener('submit', async function(ev){
      ev.preventDefault();
      const text = input.value.trim(); if(!text) return;
      const btn = form.querySelector('button[type=submit]');
      try{
        btn.disabled=true; btn.style.opacity='.6';
        let res = null;
        if(currentCommunitySlug){
          res = await sendCommunityMessage(currentCommunitySlug, text);
        } else if(currentConversationId){
          res = await sendMessage(currentConversationId, text);
        } else {
          showToast('Select a contact to message');
          return;
        }
        if(res){
          const ms = document.querySelector('.messages');
          const now = formatTime((res && (res.time || res.created_at)) || new Date().toISOString());
          const item = document.createElement('div'); item.className='chat-message sent'; if(res && res.id) item.setAttribute('data-msg-id', res.id);
          const statusHtml = currentCommunitySlug ? '' : renderStatusSpan(res);
          item.innerHTML = `<div class="text">${escapeHtml((res && res.text) || text)}</div><div class="time">${escapeHtml(now)}</div>` + statusHtml;
          if(ms) ms.appendChild(item);
          // Update chat list last message for DMs only
          if(!currentCommunitySlug){
            const chatRow = document.querySelector(`#chatList [data-user-id='${currentConversationId}'] .ci-last`);
            if(chatRow) chatRow.textContent = (res && res.text) || text;
          }
          input.value='';
          scrollMessagesToBottom();
          announceLive('Message sent');
        }
      }catch(err){ console.error('bottom form send error', err); }
      finally{ try{ btn.disabled=false; btn.style.opacity='1'; }catch(_){ } }
    });
    }catch(e){ console.debug('wireBottomForm', e); }
  })();

  function escapeHtml(s){ if(!s) return ''; return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }

  document.addEventListener('DOMContentLoaded', function(){
    if(peopleList) peopleList.addEventListener('click', onPeopleListClick);
    if(hideConnectedToggle){
      hideConnectedToggle.checked = hideConnected;
      hideConnectedToggle.addEventListener('change', function(){
        hideConnected = !!this.checked;
        try{ localStorage.setItem('chat.hideConnected', hideConnected ? '1' : '0'); }catch(_){ }
        renderPeopleList();
      });
    }
    if(chatList) chatList.addEventListener('click', function(e){ const row = e.target.closest('[data-user-id]'); if(!row) return; const uid = Number(row.getAttribute('data-user-id')); openChatFromList(uid); });
    // delegate accept/reject buttons for follow requests
    const frContainer = document.getElementById('followRequestsList');
    if(frContainer){
      frContainer.addEventListener('click', function(e){
        const a = e.target.closest('.fr-accept'); if(a){ const id = Number(a.getAttribute('data-id')); if(id) acceptRequest(id); return; }
        const r = e.target.closest('.fr-reject'); if(r){ const id = Number(r.getAttribute('data-id')); if(id) rejectRequest(id); return; }
        const w = e.target.closest('.fr-withdraw'); if(w){ const id = Number(w.getAttribute('data-id')); if(id) withdrawRequest(id); return; }
      });
    }
    // Ensure we know existing contacts first so the people list can show Connected badges
    (async ()=>{
      try{ await loadContacts(); }catch(_){ }
      try{ await loadPendingSentMap(); }catch(_){ }
      try{ await loadPeopleSuggestions(); }catch(_){ }
      try{ await loadFollowRequests(); }catch(_){ }
      // Deep link: open conversation if ?user=ID
      try{
        const params = new URLSearchParams(window.location.search);
        const uid = Number(params.get('user')) || 0;
        if(uid){
          const contact = contacts.find(c=> Number(c.id) === uid);
          if(contact){
            if(chatHeaderName) chatHeaderName.textContent = contact.name;
            if(chatHeaderAvatar) chatHeaderAvatar.src = safeSrc(contact.photo);
            loadConversation(uid);
          }
        }
      }catch(e){ /* ignore */ }
    })();
    // Communities: real API with local fallback and joined count
    try{
      const countEl = document.getElementById('communitiesJoinedCount');
      const localJoinedKey = 'chat.communities.joined';
      const localStore = {
        get(){ try{ return JSON.parse(localStorage.getItem(localJoinedKey)||'{}'); }catch(_){ return {}; } },
        set(v){ try{ localStorage.setItem(localJoinedKey, JSON.stringify(v||{})); }catch(_){ } }
      };
      const localState = localStore.get();
      function updateJoinedCount(){
        try{
          const cards = Array.from(document.querySelectorAll('.community-card[data-community]'));
          let joined = 0;
          cards.forEach(card=>{ if(String(card.getAttribute('data-joined'))==='true') joined++; });
          if(countEl){ countEl.textContent = `${joined} joined`; }
        }catch(_){ }
      }
      // Ensure containers show/hide empty placeholders appropriately
      function ensureContainerEmptyState(container, message){
        try{
          if(!container) return;
          const cards = container.querySelectorAll('.community-card');
          if(cards.length === 0){
            // remove any old placeholders
            container.querySelectorAll(':scope > .communities-empty, :scope > .muted').forEach(el=>{ try{ el.remove(); }catch(_){ } });
            const ph = document.createElement('div'); ph.className = 'communities-empty muted'; ph.textContent = message || 'Nothing here yet.'; container.appendChild(ph);
          } else {
            container.querySelectorAll(':scope > .communities-empty, :scope > .muted').forEach(el=>{ try{ el.remove(); }catch(_){ } });
          }
        }catch(_){ }
      }
      function applyLocalState(){
        const cards = Array.from(document.querySelectorAll('.community-card[data-community]'));
        cards.forEach(card=>{
          const slug = String(card.getAttribute('data-community'));
          const domJoined = String(card.getAttribute('data-joined'))==='true';
          const isJoined = (localState[slug] !== undefined) ? !!localState[slug] : domJoined;
          card.setAttribute('data-joined', isJoined ? 'true' : 'false');
          const btn = card.querySelector('[data-action="join-community"]');
          if(btn){
            btn.textContent = isJoined ? 'Leave' : 'Join Community';
            btn.setAttribute('aria-pressed', isJoined ? 'true' : 'false');
            // style toggle
            if(isJoined){
              btn.style.background = '#fff';
              btn.style.color = '#111';
              btn.style.border = '1px solid rgba(0,0,0,.1)';
              btn.style.boxShadow = '';
              btn.style.padding = '.5rem .85rem';
            } else {
              btn.style.background = 'linear-gradient(135deg,var(--primary),#3b82f6)';
              btn.style.color = '#fff';
              btn.style.border = '0';
              btn.style.boxShadow = '0 2px 6px -2px rgba(var(--primary-rgb),.45)';
              btn.style.padding = '.6rem .95rem';
            }
            btn.style.opacity = isJoined ? '.95' : '1';
          }
        });
        updateJoinedCount();
      }
      async function fetchCommunities(){
        try{
          const resp = await fetch('/api/communities', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
          if(!resp.ok || responseLooksLikeHtml(resp)) { applyLocalState(); return; }
          const payload = await resp.json();
          const list = Array.isArray(payload.data) ? payload.data : [];
          // Map server data into existing DOM by slug if present
          list.forEach(item=>{
            const card = document.querySelector(`.community-card[data-community='${CSS.escape(item.slug)}']`);
            if(card){
              card.setAttribute('data-joined', item.joined ? 'true' : 'false');
              const btn = card.querySelector('[data-action="join-community"]');
              if(btn){
                btn.textContent = item.joined ? 'Leave' : 'Join Community';
                btn.setAttribute('aria-pressed', item.joined ? 'true' : 'false');
                if(item.joined){
                  btn.style.background = '#fff';
                  btn.style.color = '#111';
                  btn.style.border = '1px solid rgba(0,0,0,.1)';
                  btn.style.boxShadow = '';
                  btn.style.padding = '.5rem .85rem';
                } else {
                  btn.style.background = 'linear-gradient(135deg,var(--primary),#3b82f6)';
                  btn.style.color = '#fff';
                  btn.style.border = '0';
                  btn.style.boxShadow = '0 2px 6px -2px rgba(var(--primary-rgb),.45)';
                  btn.style.padding = '.6rem .95rem';
                }
                btn.style.opacity = item.joined ? '.95' : '1';
              }
              // Initialize lastSeen for this community on first fetch so historical messages don't all show as new
              try{
                const seenIsoInit = getCommunityLastSeen(item.slug);
                if(!seenIsoInit && item.last_message_at){ setCommunityLastSeen(item.slug, item.last_message_at); }
              }catch(_){ }
              // unread badge: show only if joined and last_message_at > lastSeen
              try{
                const lastAt = item.last_message_at ? new Date(item.last_message_at) : null;
                const seenIso = getCommunityLastSeen(item.slug);
                const seenAt = seenIso ? new Date(seenIso) : null;
                const hasNew = (item.joined === true) && lastAt && (!seenAt || lastAt > seenAt);
                let newBadge = card.querySelector('.new-badge');
                if(hasNew){
                  if(!newBadge){
                    newBadge = document.createElement('span'); newBadge.className='new-badge'; newBadge.textContent='New';
                    newBadge.style.cssText = 'background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:.6rem;font-weight:700;';
                    const meta = card.querySelector('.members-count')?.parentElement || card;
                    meta.appendChild(newBadge);
                  }
                } else {
                  if(newBadge){ newBadge.remove(); }
                }
              }catch(_){ }
            }
          });
          updateJoinedCount();
        }catch(_){ applyLocalState(); }
      }
      async function joinCommunity(slug){
        try{
          const resp = await fetch(`/api/communities/${encodeURIComponent(slug)}/join`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
          if(!resp.ok || responseLooksLikeHtml(resp)) throw new Error('join failed');
          return true;
        }catch(e){ return false; }
      }
      async function leaveCommunity(slug){
        try{
          const resp = await fetch(`/api/communities/${encodeURIComponent(slug)}/leave`, { method:'DELETE', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' } });
          if(!resp.ok || responseLooksLikeHtml(resp)) throw new Error('leave failed');
          return true;
        }catch(e){ return false; }
      }
      function setLocal(slug, val){ if(val){ localState[slug] = true; } else { try{ delete localState[slug]; }catch(_){ } } localStore.set(localState); }
      // live region for announcements (visually hidden)
      let liveRegion = document.getElementById('communitiesLiveRegion');
      if(!liveRegion){
        liveRegion = document.createElement('div');
        liveRegion.id = 'communitiesLiveRegion';
        liveRegion.setAttribute('aria-live','polite');
        liveRegion.style.position = 'absolute';
        liveRegion.style.width = '1px';
        liveRegion.style.height = '1px';
        liveRegion.style.overflow = 'hidden';
        liveRegion.style.clip = 'rect(1px, 1px, 1px, 1px)';
        liveRegion.style.clipPath = 'inset(50%)';
        liveRegion.style.whiteSpace = 'nowrap';
        liveRegion.style.border = '0';
        document.body.appendChild(liveRegion);
      }
      document.addEventListener('click', function(e){
        const btn = e.target.closest('[data-action="join-community"][data-community]');
        if(!btn) return;
        e.preventDefault();
        const slug = String(btn.getAttribute('data-community'));
        const card = btn.closest('.community-card');
        const isJoined = card && String(card.getAttribute('data-joined'))==='true';
        btn.disabled = true; btn.style.opacity = '.7';
        (async()=>{
          const ok = isJoined ? await leaveCommunity(slug) : await joinCommunity(slug);
          if(ok){
            // reflect UI
            const nowJoined = !isJoined;
            if(card) card.setAttribute('data-joined', nowJoined ? 'true' : 'false');
            btn.textContent = nowJoined ? 'Leave' : 'Join Community';
            btn.setAttribute('aria-pressed', nowJoined ? 'true' : 'false');
            if(nowJoined){
              btn.style.background = '#fff'; btn.style.color = '#111'; btn.style.border = '1px solid rgba(0,0,0,.1)'; btn.style.boxShadow = ''; btn.style.padding = '.5rem .85rem';
            } else {
              btn.style.background = 'linear-gradient(135deg,var(--primary),#3b82f6)'; btn.style.color = '#fff'; btn.style.border = '0'; btn.style.boxShadow = '0 2px 6px -2px rgba(var(--primary-rgb),.45)'; btn.style.padding = '.6rem .95rem';
            }
            btn.style.opacity = nowJoined ? '.95' : '1';
            setLocal(slug, nowJoined);
            updateJoinedCount();
            try{ if(window.updateMessagesBadge) window.updateMessagesBadge(); }catch(_){ }
            // optimistic members count update
            try{ const mEl = card.querySelector('.members-count'); if(mEl){ let count = Number(mEl.getAttribute('data-count')||'0')||0; count = nowJoined ? count+1 : Math.max(0, count-1); mEl.setAttribute('data-count', String(count)); mEl.textContent = `${count} Members`; } }catch(_){ }
            // add/remove joined badge
            try{ let badge = card.querySelector('.joined-badge'); if(nowJoined){ if(!badge){ const s = document.createElement('span'); s.className='joined-badge'; s.title='Joined'; s.textContent='✓ Joined'; btn.parentElement && btn.parentElement.insertBefore(s, btn); } } else { if(badge) badge.remove(); } }catch(_){ }
            // move card to appropriate container immediately
            try{
              const joinedContainer = document.getElementById('communitiesJoinedList');
              const recContainer = document.getElementById('communitiesRecommendedList');
              if(card && joinedContainer && recContainer){
                if(nowJoined && card.parentElement !== joinedContainer){ joinedContainer.insertAdjacentElement('afterbegin', card); }
                if(!nowJoined && card.parentElement !== recContainer){ recContainer.insertAdjacentElement('afterbegin', card); }
                ensureContainerEmptyState(joinedContainer, "You haven't joined any communities yet.");
                ensureContainerEmptyState(recContainer, '');
              }
            }catch(_){ }
            // announce
            try{ const name = card.getAttribute('data-name') || slug; liveRegion.textContent = (nowJoined ? 'Joined ' : 'Left ') + name; }catch(_){ }
          } else {
            // fall back to local toggle only
            const toggled = !isJoined; setLocal(slug, toggled);
            if(card) card.setAttribute('data-joined', toggled ? 'true' : 'false');
            btn.textContent = toggled ? 'Leave' : 'Join Community';
            btn.setAttribute('aria-pressed', toggled ? 'true' : 'false');
            if(toggled){ btn.style.background = '#fff'; btn.style.color = '#111'; btn.style.border = '1px solid rgba(0,0,0,.1)'; btn.style.boxShadow = ''; btn.style.padding = '.5rem .85rem'; }
            else { btn.style.background = 'linear-gradient(135deg,var(--primary),#3b82f6)'; btn.style.color = '#fff'; btn.style.border = '0'; btn.style.boxShadow = '0 2px 6px -2px rgba(var(--primary-rgb),.45)'; btn.style.padding = '.6rem .95rem'; }
            btn.style.opacity = toggled ? '.95' : '1';
            updateJoinedCount();
            try{ if(window.updateMessagesBadge) window.updateMessagesBadge(); }catch(_){ }
            // optimistic count
            try{ const mEl = card.querySelector('.members-count'); if(mEl){ let count = Number(mEl.getAttribute('data-count')||'0')||0; count = toggled ? count+1 : Math.max(0, count-1); mEl.setAttribute('data-count', String(count)); mEl.textContent = `${count} Members`; } }catch(_){ }
            // badge
            try{ let badge = card.querySelector('.joined-badge'); if(toggled){ if(!badge){ const s = document.createElement('span'); s.className='joined-badge'; s.title='Joined'; s.textContent='✓ Joined'; btn.parentElement && btn.parentElement.insertBefore(s, btn); } } else { if(badge) badge.remove(); } }catch(_){ }
            // move card immediately (local fallback)
            try{
              const joinedContainer = document.getElementById('communitiesJoinedList');
              const recContainer = document.getElementById('communitiesRecommendedList');
              if(card && joinedContainer && recContainer){
                if(toggled && card.parentElement !== joinedContainer){ joinedContainer.insertAdjacentElement('afterbegin', card); }
                if(!toggled && card.parentElement !== recContainer){ recContainer.insertAdjacentElement('afterbegin', card); }
                ensureContainerEmptyState(joinedContainer, "You haven't joined any communities yet.");
                ensureContainerEmptyState(recContainer, '');
              }
            }catch(_){ }
            // announce
            try{ const name = card.getAttribute('data-name') || slug; liveRegion.textContent = (toggled ? 'Joined ' : 'Left ') + name + ' locally'; }catch(_){ }
          }
          btn.disabled = false; btn.style.opacity = (String(btn.getAttribute('aria-pressed'))==='true') ? '.95' : '1';
        })();
      });
      document.addEventListener('keydown', function(e){
        const card = e.target.closest && e.target.closest('.community-card[data-community]');
        if(!card) return;
        if(e.key === 'Enter' || e.key === ' '){
          e.preventDefault();
          const joined = String(card.getAttribute('data-joined')) === 'true';
          if(joined){
            const slug = String(card.getAttribute('data-community'));
            const name = String(card.getAttribute('data-name') || slug);
            loadCommunityChat(slug, name);
          }
          // If not joined, ignore key presses on the card itself
        }
      });
      // Card click toggles join/leave (excluding the button itself)
      document.addEventListener('click', function(e){
        const card = e.target.closest && e.target.closest('.community-card[data-community]');
        if(!card) return;
        if(e.target.closest('[data-action="join-community"]')) return;
        // If joined, open the community chat; otherwise do nothing (join only via the button)
        const joined = String(card.getAttribute('data-joined')) === 'true';
        const slug = String(card.getAttribute('data-community'));
        const name = String(card.getAttribute('data-name') || slug);
        if(joined){ loadCommunityChat(slug, name); }
        // if not joined, ignore clicks on the card surface
      });
      // Render communities dynamically into the right panel lists (with shimmer + unread badges)
      const joinedContainer = document.getElementById('communitiesJoinedList');
      const recContainer = document.getElementById('communitiesRecommendedList');
      let communityNameSet = new Set(); // for client-side uniqueness check
      function renderSkeleton(container, n){
        if(!container) return;
        container.innerHTML='';
        for(let i=0;i<n;i++){
          const row=document.createElement('div');
          row.className='skeleton-row';
          row.innerHTML = `<div class="skeleton-avatar skeleton-shimmer"></div><div class="flex-1"><div class="skeleton-line long skeleton-shimmer"></div><div class="skeleton-line short skeleton-shimmer"></div></div>`;
          container.appendChild(row);
        }
      }
      // Inject shimmer CSS once
      (function ensureCommunityShimmerStyles(){
        if(document.getElementById('communityShimmerStyles')) return;
        const style = document.createElement('style');
        style.id = 'communityShimmerStyles';
        style.textContent = `@keyframes commShimmer{0%{background-position:-200px 0}100%{background-position:200px 0}}.comm-img-wrap{position:relative}.comm-img-shimmer{position:absolute;inset:0;border-radius:12px;background:linear-gradient(90deg,#f0f2f5 0%,#e6e9ed 50%,#f0f2f5 100%);background-size:400px 100%;animation:commShimmer 1.2s linear infinite}.comm-img-loaded .comm-img-shimmer{opacity:0;transition:opacity .3s ease}.comm-img-error{display:flex;align-items:center;justify-content:center;font-size:.55rem;color:#666;position:absolute;inset:0;border:1px solid rgba(0,0,0,.08);background:#fafafa;border-radius:12px}`;
        document.head.appendChild(style);
      })();
      function normalizeCommunityImage(raw){
        let img = raw || '';
        if(!img) return '/images/avatar5.png';
        const isAbsolute = /^https?:\/\//i.test(img) || img.startsWith('//');
        if(!isAbsolute){
          if(!img.startsWith('/')) img = '/' + img;
          img = img.replace(/ /g, '%20');
        }
        return img;
      }
      function cardHtml(item){
        // Support legacy property name cover_image if backend (or cached local state) provides it
        const rawImg = (item && (item.image || item.cover_image)) || '';
        const img = normalizeCommunityImage(rawImg);
        const members = (typeof item.members === 'number' ? item.members : 0);
        const joined = !!item.joined;
        // Initialize lastSeen once so historical messages don't all appear "New"
        try{ if(joined && item.last_message_at && !getCommunityLastSeen(item.slug)){ setCommunityLastSeen(item.slug, item.last_message_at); } }catch(_){ }
        const lastAt = item.last_message_at ? new Date(item.last_message_at) : null;
        const seenIso = getCommunityLastSeen(item.slug);
        const seenAt = seenIso ? new Date(seenIso) : null;
        const hasNew = joined && lastAt && (!seenAt || lastAt > seenAt);
        const joinedBadge = joined ? `<span class="joined-badge" title="Joined">✓ Joined</span>` : '';
        const newBadge = hasNew ? `<span class="new-badge" style="background:#ef4444;color:#fff;border-radius:10px;padding:2px 6px;font-size:.6rem;font-weight:700;">New</span>` : '';
        const btnText = joined ? 'Leave' : 'Join Community';
        const btnStyle = joined
          ? 'background:#fff;color:#111;border:1px solid rgba(0,0,0,.1);padding:.5rem .85rem'
          : 'background:linear-gradient(135deg,var(--primary),#3b82f6);color:#fff;border:0;padding:.6rem .95rem;box-shadow:0 2px 6px -2px rgba(var(--primary-rgb),.45)';
        const btn = `<button data-action="join-community" data-community="${escapeHtml(item.slug)}" aria-pressed="${joined? 'true':'false'}" class="btn-effect" style="${btnStyle};font-size:.63rem;font-weight:600;border-radius:.7rem;cursor:pointer;min-width:120px;position:relative;">${btnText}</button>`;
  return `<div class='community-card' data-community='${escapeHtml(item.slug)}' data-name='${escapeHtml(item.name||'')}' data-joined='${joined?'true':'false'}' data-img='${escapeHtml(rawImg||'')}' role="button" tabindex="0" style="display:flex;gap:.7rem;align-items:flex-start;background:var(--primary-light);padding:.65rem .75rem;border-radius:.75rem;cursor:pointer;transition:background .15s,transform .15s;">
          <div class='comm-img-wrap' style='width:44px;height:44px;flex:0 0 44px;'>
            <div class='comm-img-shimmer'></div>
            <img loading="lazy" src='${img}' alt='${escapeHtml(item.name)}' style='width:44px;height:44px;border-radius:12px;object-fit:cover;display:block;border:2px solid rgba(var(--primary-rgb),.25);position:relative;z-index:1;' onload="this.parentElement.classList.add('comm-img-loaded')" onerror="this.onerror=null;this.parentElement.classList.add('comm-img-loaded');this.src='/images/avatar5.png';" />
          </div>
          <div style='flex:1;min-width:0;'>
            <div style='font-weight:600;font-size:.9rem;display:flex;justify-content:space-between;align-items:center;gap:6px;'>
              <span>${escapeHtml(item.name)}</span>
              <span style='display:flex;align-items:center;gap:6px;'>
                ${newBadge}
                <span class="members-count" data-count='${members}' style='font-weight:500;font-size:.7rem;opacity:.65;'>${members} Members</span>
              </span>
            </div>
            <div style='font-size:.66rem;opacity:.65;'>${escapeHtml(item.description||'')}</div>
          </div>
          <div style='display:flex;flex-direction:column;align-items:flex-end;gap:6px;min-width:110px;'>
            ${joinedBadge}
            ${btn}
          </div>
        </div>`;
      }
      async function renderCommunities(){
        renderSkeleton(joinedContainer, 2);
        renderSkeleton(recContainer, 2);
        try{
          const resp = await fetch('/api/communities', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
          if(!resp.ok || responseLooksLikeHtml(resp)){
            if(joinedContainer) joinedContainer.innerHTML = '<div class="muted">Sign in to view your communities.</div>';
            if(recContainer) recContainer.innerHTML = '';
            return;
          }
          const payload = await resp.json().catch(()=>({}));
          const list = Array.isArray(payload.data) ? payload.data : [];
          // keep a set of names to prevent duplicate create UI collisions
          communityNameSet = new Set(list.map(i=> (i.name||'').toLowerCase()));
          const joined = list.filter(x=>x.joined);
          const rec = list.filter(x=>!x.joined);
          if(joinedContainer){
            joinedContainer.innerHTML = joined.length ? joined.map(cardHtml).join('') : '<div class="muted">You haven\'t joined any communities yet.</div>';
            ensureContainerEmptyState(joinedContainer, "You haven't joined any communities yet.");
          }
            if(recContainer){
            recContainer.innerHTML = rec.length ? rec.map(cardHtml).join('') : '';
            ensureContainerEmptyState(recContainer, '');
          }
          updateJoinedCount();
        }catch(_){
          if(joinedContainer) joinedContainer.innerHTML = '<div class="muted">Unable to load communities.</div>';
          if(recContainer) recContainer.innerHTML = '';
        }
      }
      fetchCommunities = renderCommunities; // override earlier updater with full renderer
      fetchCommunities();
      // Periodic refresh to pick up new community messages/badges and keep header count in sync
      try{
        // Refresh every 60s while tab is visible
        setInterval(()=>{
          try{
            if(document.visibilityState !== 'visible') return;
            fetchCommunities();
            if(window.updateMessagesBadge) window.updateMessagesBadge();
          }catch(_){ }
        }, 60000);
        // Also refresh immediately on visibility regain/focus
        const visibilityRefresh = ()=>{
          try{ if(document.visibilityState === 'visible'){ fetchCommunities(); if(window.updateMessagesBadge) window.updateMessagesBadge(); } }catch(_){ }
        };
        document.addEventListener('visibilitychange', visibilityRefresh);
        window.addEventListener('focus', visibilityRefresh);
      }catch(_){ }
    }catch(_){ }

    // Handle create community form
    try{
      const form = document.getElementById('createCommunityForm');
      const toggle = document.getElementById('toggleCreateCommunity');
      if(toggle && form){
        toggle.addEventListener('click', function(){
          const isShown = form.style.display !== 'none';
          const nextShown = !isShown;
          form.style.display = nextShown ? 'flex' : 'none';
          form.setAttribute('aria-hidden', nextShown ? 'false' : 'true');
          toggle.setAttribute('aria-expanded', nextShown ? 'true' : 'false');
          if(nextShown){ try{ document.getElementById('communityName')?.focus(); }catch(_){ } }
        });
      }
      if(form){
        // Toggle between URL and file inputs
        try{
          const coverUrlWrap = document.getElementById('coverUrlWrap');
          const coverFileWrap = document.getElementById('coverFileWrap');
          form.addEventListener('change', function(e){
            if(e.target && e.target.name === 'coverMode'){
              const mode = e.target.value;
              if(mode === 'file'){ coverFileWrap.style.display = 'block'; coverUrlWrap.style.display = 'none'; }
              else { coverFileWrap.style.display = 'none'; coverUrlWrap.style.display = 'block'; }
            }
          });
        }catch(_){ }
        form.addEventListener('submit', async function(ev){
          ev.preventDefault();
          const btn = form.querySelector('button[type="submit"]');
          const name = String(document.getElementById('communityName')?.value || '').trim();
          const description = String(document.getElementById('communityDesc')?.value || '').trim();
          const cover_image = String(document.getElementById('communityCover')?.value || '').trim();
          const cover_file = document.getElementById('communityCoverFile')?.files?.[0] || null;
          if(!name){ showToast('Please enter a name'); return; }
          // Client-side duplicate name check from loaded list
          try{
            if(communityNameSet.has(name.toLowerCase())){
              showToast('A community with this name already exists');
              return;
            }
          }catch(_){ }
          try{
            btn.disabled = true; btn.style.opacity = '.7';
            let resp;
            if(cover_file){
              const fd = new FormData(); fd.append('name', name); if(description) fd.append('description', description); if(cover_image) fd.append('cover_image', cover_image); fd.append('cover_image_file', cover_file);
              resp = await fetch('/api/communities', { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json' }, body: fd });
            } else {
              resp = await fetch('/api/communities', { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json', 'Content-Type':'application/json' }, body: JSON.stringify({ name, description, cover_image }) });
            }
            if(responseLooksLikeHtml(resp)) { showToast('Sign in to create'); return; }
            if(!resp.ok){ const j = await resp.json().catch(()=>({})); const msg = (j && j.message) ? j.message : 'Failed to create'; showToast(msg); return; }
            const payload = await resp.json().catch(()=>null);
            showToast('Community created');
            try{ document.getElementById('communityName').value=''; document.getElementById('communityDesc').value=''; }catch(_){ }
            try{ document.getElementById('communityCover').value=''; }catch(_){ }
            try{ const f = document.getElementById('communityCoverFile'); if(f) f.value=''; }catch(_){ }
            // Refresh joined state from server
            try{ await fetchCommunities(); }catch(_){ }
          }catch(e){ console.debug('create community', e); showToast('Failed to create'); }
          finally{ btn.disabled=false; btn.style.opacity='1'; }
        });
      }
    }catch(_){ }

    // Mobile bottom nav: show/hide panels accordingly
    try{
      const nav = document.getElementById('mobileNav');
      const mediaMobile = window.matchMedia('(max-width: 600px)');
      function updateNavVisibility(){ if(nav) nav.style.display = mediaMobile.matches ? 'flex' : 'none'; }
      updateNavVisibility(); mediaMobile.addEventListener('change', updateNavVisibility);
      if(nav){
        nav.addEventListener('click', function(e){
          const btn = e.target.closest('button[data-view]'); if(!btn) return;
          const view = btn.getAttribute('data-view');
          document.querySelectorAll('#mobileNav button').forEach(b=>b.classList.remove('active'));
          btn.classList.add('active');
          document.body.classList.remove('mobile-show-chat','mobile-show-profile');
          if(view === 'sidebar'){ /* chats sidebar visible */ }
          else if(view === 'communities'){ document.body.classList.add('mobile-show-profile'); }
          else if(view === 'people'){ document.body.classList.add('mobile-show-chat'); }
        });
      }
    }catch(_){ }
    // populate right panel clubs demo if empty
    try{ renderClubsDemo(); }catch(_){ }
    // render default empty center state when no chat is selected
    try{ renderEmptyState(); }catch(_){ }
    // apply randomized university wallpaper background
    try{ setupUniversityWallpaper(); }catch(_){ }
    // Theme toggle: find or create button and wire theme switching
    try{
      let tt = document.querySelector('.theme-toggle');
      if(!tt){ // try to inject into header if missing
        const header = document.querySelector('.chat-header');
        if(header){ tt = document.createElement('button'); tt.className='theme-toggle'; tt.title='Toggle theme'; tt.innerHTML = '🌙'; header.appendChild(tt); }
      }
      if(tt){
        // initialize from localStorage
        const saved = localStorage.getItem('chatTheme');
        if(saved === 'dark'){ document.body.classList.add('dark-theme'); tt.innerHTML = '☀️'; }
        else { document.body.classList.remove('dark-theme'); tt.innerHTML = '🌙'; }
        tt.addEventListener('click', function(){
          const dark = document.body.classList.toggle('dark-theme');
          try{ localStorage.setItem('chatTheme', dark? 'dark':'light'); }catch(_){ }
          tt.innerHTML = dark ? '☀️' : '🌙';
          // trigger wallpaper refresh (setupUniversityWallpaper observes body class but re-run safe)
          try{ setupUniversityWallpaper(); }catch(_){ }
        });
      }
    }catch(e){ console.debug('theme toggle init', e); }

    // Ensure a persistent bottom composer exists in the center panel (matches #messageForm CSS)
    try{
      if(!document.getElementById('messageForm')){
        const panel = document.querySelector('.panel.chat');
        if(panel){
          const form = document.createElement('form'); form.id = 'messageForm'; form.className = 'message-form'; form.setAttribute('autocomplete','off');
          form.innerHTML = `
            <button type="button" class="icon-btn" aria-label="emoji">😊</button>
            <button type="button" class="icon-btn" aria-label="attach">📎</button>
            <input id="messageInput" name="message" placeholder="Type a message..." />
            <button type="submit" class="send-btn" aria-label="send">▶</button>
          `;
          // append at the bottom of the chat panel
          panel.appendChild(form);
          // wire submit handler
          form.addEventListener('submit', async function(ev){
            ev.preventDefault();
            const input = document.getElementById('messageInput'); if(!input) return;
            const text = String(input.value || '').trim(); if(!text) return;
            const btn = form.querySelector('button[type=submit]');
            try{
              btn.disabled=true; btn.style.opacity='.6';
              let res = null;
              if(currentCommunitySlug){
                // send to community chat
                const r = await fetch(`/api/communities/${encodeURIComponent(currentCommunitySlug)}/messages`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json', 'Content-Type':'application/json' }, body: JSON.stringify({ message: text }) });
                if(!r.ok){ console.warn('send community msg failed', r.status); return; }
                const j = await r.json().catch(()=>null);
                res = (j && j.data) ? j.data : { text };
              } else {
                // normal direct message
                res = await sendMessage(currentConversationId, text);
              }
              if(res){
                const ms = document.querySelector('.messages');
                const now = formatTime((res && (res.time || res.created_at)) || new Date().toISOString());
                const item = document.createElement('div'); item.className = 'chat-message sent'; if(res && res.id) item.setAttribute('data-msg-id', res.id);
                item.innerHTML = `<div class="text">${escapeHtml((res && res.text) || text)}</div><div class="time">${escapeHtml(now)}</div>` + (currentCommunitySlug ? '' : renderStatusSpan(res));
                if(ms) ms.appendChild(item);
                // update chat list last message only for direct chats
                if(!currentCommunitySlug){
                  const chatRow = document.querySelector(`#chatList [data-user-id='${currentConversationId}'] .ci-last`);
                  if(chatRow) chatRow.textContent = (res && res.text) || text;
                }
                input.value = '';
              }
            }catch(err){ console.error('bottom form send error', err); }
            finally{ try{ btn.disabled=false; btn.style.opacity='1'; }catch(_){ } }
          });
        }
      }
    }catch(e){ console.debug('ensure composer', e); }
  });

  // Passive re-sync: when tab refocuses or becomes visible, refresh contacts and pending map
  async function reSyncPeople(){
    try{
      await loadContacts();
      await loadPendingSentMap();
    }catch(_){ }
  }
  try{
    window.addEventListener('focus', reSyncPeople);
    window.addEventListener('pageshow', reSyncPeople);
    document.addEventListener('visibilitychange', function(){ if(document.visibilityState === 'visible'){ reSyncPeople(); } });
  }catch(_){ }

  function openChatFromList(userId){
    const contact = contacts.find(c=> Number(c.id) === Number(userId));
    if(contact){ if(chatHeaderName) chatHeaderName.textContent = contact.name; if(chatHeaderAvatar) chatHeaderAvatar.src = safeSrc(contact.photo); loadConversation(userId); }
  }

  // --- Right panel: simple demo Clubs renderer (restores Clubs section with demo data) ---
  function renderClubsDemo(){
    try{
      const panel = document.getElementById('rightProfilePanel');
      if(!panel) return;
      // If panel already has content, don't overwrite
      if(panel.children.length > 0) return;
      const header = document.createElement('div'); header.className='rp-header'; header.textContent = 'Clubs';
      const hint = document.createElement('div'); hint.className='rp-search-hint'; hint.textContent = 'Browse & filter student clubs';
      const list = document.createElement('div'); list.className = 'rp-list'; list.style.marginTop = '12px';

      const demo = [
        { key:'tech', name:'Tech Society', members: 128, desc:'Coding, hackathons & workshops', img:'/images/club-tech.png' },
        { key:'drama', name:'Drama Club', members: 42, desc:'Plays, improv and theatre', img:'/images/club-drama.png' },
        { key:'sports', name:'Sports Hub', members: 210, desc:'Inter-college sports & fitness', img:'/images/club-sports.png' },
        { key:'music', name:'Music Circle', members: 76, desc:'Bands, open mics & jamming', img:'/images/club-music.png' }
      ];

      demo.forEach(c=>{
        const item = document.createElement('div'); item.className = 'club-item'; item.style.display='flex'; item.style.alignItems='center'; item.style.justifyContent='space-between'; item.style.padding='8px 6px'; item.style.borderBottom='1px solid rgba(0,0,0,0.04)';
        const left = document.createElement('div'); left.style.display='flex'; left.style.alignItems='center'; left.style.gap='10px';
        const img = document.createElement('img'); img.src = safeSrc(c.img); img.alt = c.name; img.style.width='48px'; img.style.height='48px'; img.style.borderRadius='8px'; img.style.objectFit='cover'; img.onerror = function(){ this.onerror=null; this.src='/images/club-placeholder.png'; };
        const meta = document.createElement('div'); meta.style.display='flex'; meta.style.flexDirection='column';
        const title = document.createElement('div'); title.style.fontWeight='700'; title.textContent = c.name;
        const sub = document.createElement('div'); sub.style.fontSize = '.82rem'; sub.style.color = 'var(--text-muted)'; sub.textContent = c.members + ' members · ' + c.desc;
        meta.appendChild(title); meta.appendChild(sub);
        left.appendChild(img); left.appendChild(meta);

        const action = document.createElement('div'); action.style.display='flex'; action.style.alignItems='center';
        const btn = document.createElement('button'); btn.className='join-btn'; btn.textContent = 'Join'; btn.style.padding='.45rem .7rem'; btn.style.borderRadius='.5rem'; btn.style.border='0'; btn.style.cursor='pointer'; btn.dataset.key = c.key;
        btn.addEventListener('click', function(){ if(btn.classList.contains('joined')){ btn.classList.remove('joined'); btn.textContent='Join'; btn.style.background='var(--primary-light)'; btn.style.color='var(--primary)'; } else { btn.classList.add('joined'); btn.textContent='Joined'; btn.style.background='linear-gradient(135deg,var(--primary) 0%, #3b82f6 60%)'; btn.style.color='#fff'; } });
        action.appendChild(btn);

        item.appendChild(left); item.appendChild(action);
        list.appendChild(item);
      });

      panel.appendChild(header); panel.appendChild(hint); panel.appendChild(list);
    }catch(e){ console.debug('renderClubsDemo', e); }
  }

  // University-vibe randomized wallpaper generator (safe + cached)
  function setupUniversityWallpaper(){
    try{
      const ml = document.getElementById('messageList'); if(!ml) return;
      // cache per theme & size to avoid rebuilding on every toggle
      const cache = { light: {}, dark: {} };
      function R(min,max){ return Math.floor(Math.random()*(max-min+1))+min; }
      function svgLayerSafe(size, theme){
        const tcache = cache[theme] || (cache[theme]={});
        if(tcache[size]) return tcache[size];
        const isDark = theme === 'dark';
        const primary = isDark ? '#ffffff' : '#1876f2';
        const accent = isDark ? '#ffffff' : '#626262';
        const pOp = isDark ? 0.14 : 0.16;
        const aOp = isDark ? 0.12 : 0.14;
        const icons = [];
        const count = Math.max(6, Math.floor(size/40));
        for(let i=0;i<count;i++){
          const x = R(20, size-20); const y = R(20, size-20); const t = i % 6;
          switch(t){
            case 0: icons.push(`<path d='M${x} ${y} h24 v16 h-24 z m0 4 h24 m-24 8 h24'/>`); break;
            case 1: icons.push(`<path d='M${x} ${y} l16 -8 16 8 -16 8 z m16 8 v12'/>`); break;
            case 2: icons.push(`<path d='M${x} ${y} v-10 m0 10 a6 6 0 1 0 12 0 v-10 m-6 20 v8'/>`); break;
            case 3: icons.push(`<circle cx='${x}' cy='${y}' r='10'/><path d='M${x-14} ${y} h28 M${x} ${y-14} v28 M${x-10} ${y-10} l20 20 M${x-10} ${y+10} l20 -20'/>`); break;
            case 4: icons.push(`<rect x='${x-10}' y='${y-6}' width='24' height='16' rx='2'/><path d='M${x-14} ${y+12} h32'/>`); break;
            case 5: icons.push(`<path d='M${x-10} ${y-6} h24 a8 8 0 0 1 8 8 v10 a8 8 0 0 1 -8 8 h-16 l-8 8 v-8 h0 a8 8 0 0 1 -8 -8 v-10 a8 8 0 0 1 8 -8z'/>`); break;
          }
        }
        const svg = `<svg xmlns='http://www.w3.org/2000/svg' width='${size}' height='${size}' viewBox='0 0 ${size} ${size}'><rect width='100%' height='100%' fill='none'/><g stroke='${primary}' stroke-opacity='${pOp}' fill='none' stroke-width='1.8'>${icons.filter((_,i)=>i%2===0).join('')}</g><g stroke='${accent}' stroke-opacity='${aOp}' fill='none' stroke-width='1.2'>${icons.filter((_,i)=>i%2===1).join('')}</g></svg>`;
        const uri = `url("data:image/svg+xml;utf8,${encodeURIComponent(svg)}")`;
        tcache[size] = uri; return uri;
      }
      function apply(theme){
        const layerA = svgLayerSafe(220, theme);
        const layerB = svgLayerSafe(360, theme);
        const aX = Math.floor(Math.random()*220), aY = Math.floor(Math.random()*220);
        const bX = Math.floor(Math.random()*360), bY = Math.floor(Math.random()*360);
        ml.style.backgroundImage = `${layerA}, ${layerB}`;
        ml.style.backgroundSize = '220px 220px, 360px 360px';
        ml.style.backgroundRepeat = 'repeat, repeat';
        ml.style.backgroundPosition = `${aX}px ${aY}px, ${bX}px ${bY}px`;
      }
      const initTheme = document.body.classList.contains('dark-theme') ? 'dark' : 'light';
      apply(initTheme);
      const mo = new MutationObserver(()=>{ const t = document.body.classList.contains('dark-theme') ? 'dark' : 'light'; apply(t); });
      mo.observe(document.body, { attributes:true, attributeFilter:['class'] });
    }catch(e){ console.debug('setupUniversityWallpaper', e); }
  }

  // Render default empty state in the center panel when no chat is selected
  function renderEmptyState(){
    try{
      if(!messageList) return;
      // If some content already exists, don't overwrite
      if(messageList.children && messageList.children.length > 0) return;
      messageList.innerHTML = `
        <div class="connect-prompt empty">
          <div class="empty-icon" aria-hidden="true">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8 11h8M8 15h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h4 style="margin:.25rem 0 .25rem;">Select a chat to start messaging</h4>
          <p style="margin:0;color:var(--text-muted);">Choose a conversation from the left to view messages here.</p>
        </div>
      `;
      // hide fixed composer when no chat selected
      try{ const fixed = document.getElementById('messageForm'); if(fixed) fixed.style.display = 'none'; }catch(_){ }
    }catch(e){ console.debug('renderEmptyState', e); }
  }

  // Accessible live region for small announcements
  function ensureLiveRegion(){
    let lr = document.getElementById('chatLiveRegion');
    if(!lr){
      lr = document.createElement('div');
      lr.id = 'chatLiveRegion';
      lr.setAttribute('aria-live','polite');
      lr.style.position = 'absolute';
      lr.style.width = '1px';
      lr.style.height = '1px';
      lr.style.overflow = 'hidden';
      lr.style.clip = 'rect(1px, 1px, 1px, 1px)';
      lr.style.clipPath = 'inset(50%)';
      lr.style.whiteSpace = 'nowrap';
      lr.style.border = '0';
      document.body.appendChild(lr);
    }
    return lr;
  }
  function announceLive(text){ try{ const lr = ensureLiveRegion(); lr.textContent = String(text||''); }catch(_){ } }

  // Lightweight polling to refresh DM message status ticks while a chat is open
  let statusPollTimer = null;
  function stopStatusPolling(){ if(statusPollTimer){ try{ clearInterval(statusPollTimer); }catch(_){ } statusPollTimer = null; } }
  async function pollMessageStatusesOnce(){
    try{
      if(!currentConversationId || currentCommunitySlug) return;
      const resp = await fetch(`/api/chats/${currentConversationId}/messages?limit=20`, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
      if(!resp.ok || responseLooksLikeHtml(resp)) return;
      const payload = await resp.json().catch(()=>null);
      const msgs = (payload && Array.isArray(payload.data)) ? payload.data : [];
      msgs.forEach(m=>{ try{ updateMessageStatusInDOM(m); }catch(_){ } });
    }catch(_){ }
  }
  function startStatusPolling(){
    stopStatusPolling();
    if(!currentConversationId || currentCommunitySlug) return;
    statusPollTimer = setInterval(()=>{ try{ if(document.visibilityState === 'visible') pollMessageStatusesOnce(); }catch(_){ } }, 30000);
  }

})();