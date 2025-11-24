<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $user->name }} - Profile</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/profile/profile-v2.css') }}" rel="stylesheet">
  <style>
    /* Profile PYMK styles */
    #pymkCard .pymk-list{display:block}
    #pymkCard .pymk-list.pymk-collapsed>.user:nth-child(n+6){display:none}
    #pymkCard .pymk-list.pymk-expanded{max-height:280px;overflow-y:auto;overflow-x:hidden;border-top:1px solid rgba(0,0,0,0.06);border-bottom:1px solid rgba(0,0,0,0.06);padding-right:4px}
    #pymkCard .pymk-footer{display:flex;justify-content:center;margin-top:6px}
    #pymkCard .pymk-footer.hidden{display:none}
    #pymkCard .pymk-more{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:6px 10px;color:#111827;cursor:pointer}
    #pymkCard .pymk-more:hover{background:var(--primary);color:#fff}
    #pymkCard .pymk-skel{display:flex;gap:10px;align-items:center;padding:6px 0}
    #pymkCard .pymk-skel .sk-ava{width:36px;height:36px;border-radius:50%;background:linear-gradient(90deg,#eee,#f7f7f7,#eee)}
    #pymkCard .pymk-skel .sk-lines{flex:1}
    #pymkCard .pymk-skel .sk-l{height:10px;border-radius:6px;background:linear-gradient(90deg,#eee,#f7f7f7,#eee)}
    #pymkCard .pymk-skel .sk-l.long{width:140px;margin-bottom:6px}
    #pymkCard .pymk-skel .sk-l.short{width:100px}
    #pymkCard .pymk-empty{color:var(--text-secondary);font-size:.9rem;padding:6px 0}
    #pymkCard .user{display:flex;align-items:center;justify-content:space-between;padding:6px 0}
    #pymkCard .user .connect{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:6px 10px;color:#111827;cursor:pointer}
    #pymkCard .user .connect:hover{background:var(--primary);color:#fff}

    /* Recent Activity styles */
    #recentActivityCard .activity{display:block}
    #recentActivityCard .activity .row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:6px 8px;border-radius:8px}
    #recentActivityCard .activity .row:hover{background:rgba(0,0,0,0.035)}
    #recentActivityCard .activity .row a{flex:1;display:flex;align-items:center;gap:8px;min-width:0}
    #recentActivityCard .activity .row .aicon{width:18px;height:18px;color:#6b7280;flex:0 0 auto}
    #recentActivityCard .activity .row .txt{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#111827}
    #recentActivityCard .activity .row .time{color:#6b7280;font-size:.85rem;flex:0 0 auto}
    #recentActivityCard .skeleton{display:flex;align-items:center;gap:8px;padding:6px 8px}
    #recentActivityCard .sk-ico{width:18px;height:18px;border-radius:4px;background:linear-gradient(90deg,#eee,#f7f7f7,#eee)}
    #recentActivityCard .sk-line{height:10px;border-radius:6px;background:linear-gradient(90deg,#eee,#f7f7f7,#eee);flex:1}
    #recentActivityCard .sk-time{width:60px;height:10px;border-radius:6px;background:linear-gradient(90deg,#eee,#f7f7f7,#eee)}
  </style>
</head>
<body class="profile-v2">
  @include('components.social.header')
  @php
    $isOwner = auth()->id() === $user->id;
    // Count only visible posts (exclude hidden/removed)
    $postsCount = method_exists($user,'posts') ? $user->posts()->notHidden()->count() : 0;
    $followersCount = method_exists($user,'followers') ? $user->followers()->count() : 0;
    $followingCount = method_exists($user,'following') ? $user->following()->count() : 0;
    $handle = '@' . (\Illuminate\Support\Str::slug($user->name,'_'));
    $role = $user->user_type ? ucfirst($user->user_type) : null;
    $bio = trim((string)($user->bio ?? ''));
    $dob = $user->date_of_birth instanceof \Carbon\Carbon ? $user->date_of_birth : ($user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth) : null);
  @endphp

  <div class="container-v2">
    <div class="grid-v2">
      <div>
        <!-- Hero card -->
        <div class="card hover hero">
          <img class="avatar" src="{{ $user->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $user->name }}">
          <div class="title">
            <div class="name">{{ $user->name }}</div>
            <div class="handle">{{ $handle }} @if($role) • {{ $role }} @endif</div>
            <div class="metrics">
              <div class="metric"><div class="num">{{ number_format($postsCount) }}</div><div class="lbl">posts</div></div>
              <div class="metric"><div class="num">{{ number_format($followersCount) }}</div><div class="lbl">followers</div></div>
              <div class="metric"><div class="num">{{ number_format($followingCount) }}</div><div class="lbl">following</div></div>
            </div>
            @if($bio !== '')
              <div class="bio">{{ $bio }}</div>
            @endif
            <div class="chips">
              @if($isOwner && $user->email)
                <span class="chip"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>{{ $user->email }}</span>
              @endif
              @if($isOwner && $user->phone_number)
                <span class="chip"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.11 4.18 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.72 12.44 12.44 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.1 9.9a16 16 0 0 0 6 6l1.26-1.26a2 2 0 0 1 2.11-.45 12.44 12.44 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>{{ $user->phone_number }}</span>
              @endif
              @if($user->registration_number)
                <span class="chip"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9h10M7 13h6"/></svg>{{ $user->registration_number }}</span>
              @endif
              @if($dob)
                <span class="chip"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>{{ $dob->format('M d, Y') }}</span>
              @endif
            </div>
            <div class="actions">
              @if($isOwner)
                <a href="{{ route('profile.edit') }}" class="btn primary">Edit Profile</a>
                <a href="{{ url()->current() }}" class="btn outline">Share Profile</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn outline">Logout</button>
                </form>
              @else
                @php $isFollowing = auth()->check() ? auth()->user()->following()->where('users.id',$user->id)->exists() : false; @endphp
                <form method="POST" action="{{ route('users.follow', $user) }}">@csrf <button class="btn outline" type="submit">{{ $isFollowing ? 'Unfollow' : 'Follow' }}</button></form>
              @endif
              <a href="{{ route('chat.ui') }}" class="btn ghost">Message</a>
            </div>
          </div>
        </div>

        <!-- Invisible anchors for sidebar links -->
        <div id="following"></div>
        <div id="friends"></div>

        <!-- Posts & Projects -->
  <div class="card hover pad mt-14">
          <div class="section-header">
            <div class="section-title">Posts & Projects</div>
            <div class="tabs">
              <button class="tab active">Posts</button>
              <button class="tab">Reels</button>
              <button class="tab">Tagged</button>
            </div>
          </div>
          @php
            // Show only visible images (exclude hidden/removed)
            $images = method_exists($user,'posts')
              ? $user->posts()->notHidden()->where('media_type','image')->orderByDesc('created_at')->limit(18)->get()
              : collect();
          @endphp
          <div class="masonry">
            @forelse($images as $img)
              <div class="item"><img loading="lazy" src="{{ $img->media_url }}" alt=""></div>
            @empty
              <div class="pad muted">No images yet.</div>
            @endforelse
          </div>
        </div>
      </div>

      <!-- Right rail -->
      <div class="rail">
        <div class="card hover rail-card">
          <div class="rail-title">Skills & Endorsements</div>
          @php $skills = [ ['name'=>'JavaScript','count'=>24], ['name'=>'React','count'=>18], ['name'=>'Python','count'=>31], ['name'=>'Machine Learning','count'=>12] ]; @endphp
          @foreach($skills as $s)
            <div class="skill-row"><span>{{ $s['name'] }}</span><strong>{{ $s['count'] }} endorsements</strong></div>
          @endforeach
        </div>
        <div class="card hover rail-card mt-12" id="recentActivityCard">
          <div class="rail-title">Recent Activity</div>
          <ul id="recentActivityList" class="activity" aria-live="polite" aria-busy="false" style="list-style:none;padding-left:0;margin:0">
            @php $ssrActs = isset($activity) ? $activity->take(6) : collect(); @endphp
            @forelse($ssrActs as $a)
              <li class="row">
                <a href="{{ $a['url'] ?? '#' }}" class="muted" style="text-decoration:none;">
                  <span class="aicon" aria-hidden="true">@php
                    $t = (string)($a['type'] ?? '');
                    if($t==='post'){ echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h7"/></svg>'; }
                    elseif($t==='comment'){ echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>'; }
                    elseif($t==='like'){ echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>'; }
                    elseif($t==='follow'){ echo '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\"><circle cx=\"12\" cy=\"7\" r=\"4\"/><path d=\"M6 22c0-3.3 2.7-6 6-6s6 2.7 6 6\"/></svg>'; }
                    elseif($t==='event'){ echo '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\"><rect x=\"3\" y=\"4\" width=\"18\" height=\"18\" rx=\"2\"/><path d=\"M16 2v4M8 2v4M3 10h18\"/></svg>'; }
                    else { echo '<svg viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\"><circle cx=\"12\" cy=\"12\" r=\"9\"/></svg>'; }
                  @endphp</span>
                  <span class="txt">{{ $a['title'] ?? '' }}</span>
                </a>
                @php $t = $a['created_at'] instanceof \Carbon\Carbon ? $a['created_at'] : (isset($a['created_at']) ? \Carbon\Carbon::parse($a['created_at']) : null); @endphp
                @if($t)
                  <time class="time" datetime="{{ $t->toIso8601String() }}">{{ $t->diffForHumans() }}</time>
                @endif
              </li>
            @empty
              <li class="row muted small">No recent activity</li>
            @endforelse
          </ul>
        </div>
        <div class="card hover rail-card mt-12" id="pymkCard">
          <div class="rail-title" style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
            <span>People You May Know</span>
            <!-- optional close in future -->
          </div>
          @php $sugg = include(app_path('Data/DummySuggestions.php')); if(!is_array($sugg)) $sugg=[]; @endphp
          <!-- Dynamic list and footer -->
          <div id="pymkList" class="pymk-list pymk-collapsed" aria-live="polite" aria-busy="false"></div>
          <div id="pymkFooter" class="pymk-footer"></div>
          <!-- SSR fallback: keep visible until JS succeeds -->
          <div id="pymkFallback">
            <div class="sugg">
              @foreach(array_slice($sugg,0,5) as $p)
                <div class="user">
                  <div style="display:flex;align-items:center;gap:8px;">
                    <img src="{{ $p['avatar'] }}" alt="{{ $p['name'] }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                    <div>
                      <div style="font-weight:600;">{{ $p['name'] }}</div>
                      <div class="muted small">{{ $p['title'] }}</div>
                    </div>
                  </div>
                  <button type="button" class="connect" data-user-id="{{ $p['id'] }}">Connect</button>
                </div>
              @endforeach
              @if(count($sugg)===0)
                <div class="muted small" style="padding:6px 0;">No suggestions right now</div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
<script>
(function(){
  // Progressive enhancement: load dynamic Recent Activity
  const list = document.getElementById('recentActivityList');
  if(list){
    const userId = {{ (int)($user->id ?? 0) }};
    const looksHtml = (resp)=>{ try{ const ct = resp.headers.get('content-type')||''; return ct.indexOf('text/html')!==-1; }catch(_){ return false; } };
    const iconSvg = (type)=>{
      switch(type){
        case 'post': return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h7"/></svg>';
        case 'comment': return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg>';
        case 'like': return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>';
        case 'follow': return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M6 22c0-3.3 2.7-6 6-6s6 2.7 6 6"/></svg>';
        case 'event': return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
        default: return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>';
      }
    };
    const render = (items)=>{
      list.innerHTML='';
      if(!items || items.length===0){
        const li=document.createElement('li'); li.className='row muted small'; li.textContent='No recent activity'; list.appendChild(li); return;
      }
      items.slice(0,6).forEach(it=>{
        const li=document.createElement('li'); li.className='row';
        const a=document.createElement('a'); a.href=it.url||'#'; a.className='muted'; a.style.textDecoration='none'; a.innerHTML = `<span class="aicon" aria-hidden="true">${iconSvg(it.type)}</span><span class="txt"></span>`;
        a.querySelector('.txt').textContent = it.title||'';
        const tm=document.createElement('time'); tm.className='time'; if(it.created_at){ tm.setAttribute('datetime', it.created_at); }
        // Pretty relative time (best-effort)
        try{
          const d = it.created_at ? new Date(it.created_at) : null;
          if(d && !isNaN(d.getTime())){
            const diff = Date.now() - d.getTime();
            const mins = Math.round(diff/60000);
            const hours = Math.round(mins/60); const days=Math.round(hours/24); const weeks=Math.round(days/7);
            tm.textContent = mins < 60 ? `${mins} min${mins!==1?'s':''} ago` : (hours < 24 ? `${hours} hour${hours!==1?'s':''} ago` : (days < 7 ? `${days} day${days!==1?'s':''} ago` : `${weeks} week${weeks!==1?'s':''} ago`));
          }
        }catch(_){ }
        li.appendChild(a); li.appendChild(tm); list.appendChild(li);
      });
    };

    (async()=>{
      try{
        // skeleton
        list.setAttribute('aria-busy','true');
        const sk = document.createDocumentFragment();
        for(let i=0;i<3;i++){ const row=document.createElement('div'); row.className='skeleton'; row.innerHTML='<div class="sk-ico"></div><div class="sk-line"></div><div class="sk-time"></div>'; sk.appendChild(row); }
        // Insert skeleton only if list is empty or SSR says empty
        if(list.children.length===0 || (list.children.length===1 && list.children[0].textContent.trim().toLowerCase().includes('no recent activity'))){
          list.innerHTML=''; list.appendChild(sk);
        }
        const resp = await fetch(`/api/users/${userId}/activity?limit=12`, { credentials:'same-origin', headers:{'Accept':'application/json'} });
        if(!resp.ok || looksHtml(resp)) { list.setAttribute('aria-busy','false'); return; }
        const payload = await resp.json().catch(()=>({}));
        if(payload && Array.isArray(payload.data)) render(payload.data);
      }catch(_){ /* keep SSR */ }
      finally{ list.setAttribute('aria-busy','false'); }
    })();
  }

  const listEl = document.getElementById('pymkList');
  const footerEl = document.getElementById('pymkFooter');
  const fallbackEl = document.getElementById('pymkFallback');
  if(!listEl || !footerEl) return;

  const viewedUserId = {{ (int)($user->id ?? 0) }};
  let items = []; let page = 1; let hasMore=false; let isLoading=false; const seen=new Set();
  const connected = {}; // id -> true if in chats or already following
  const pending = {};   // id -> true if a pending follow request was sent by me

  function csrf(){ return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
  function looksHtml(resp){ try{ const ct = resp.headers.get('content-type') || ''; return ct.indexOf('text/html') !== -1; } catch(_) { return false; } }
  function safePhoto(src){ return src || '{{ asset('images/profile-pic.png') }}'; }
  function trunc(s,n){ s=String(s||''); return s.length>n?s.slice(0,n-1)+'…':s; }

  function renderSkeleton(n=3){
    listEl.setAttribute('aria-busy','true'); listEl.innerHTML='';
    for(let i=0;i<n;i++){
      const d=document.createElement('div'); d.className='pymk-skel'; d.innerHTML=`<div class="sk-ava"></div><div class="sk-lines"><div class="sk-l long"></div><div class="sk-l short"></div></div>`; listEl.appendChild(d);
    }
  }

  function render(){
    listEl.setAttribute('aria-busy', isLoading ? 'true' : 'false');
    listEl.innerHTML='';
    const collapsed = listEl.classList.contains('pymk-collapsed');
    let data = items.filter(u=>!connected[u.id] && u.id !== viewedUserId);
    if(collapsed && data.length>5) data = data.slice(0,5);
    if(data.length===0 && !isLoading){
      const d=document.createElement('div'); d.className='pymk-empty'; d.textContent='No suggestions right now'; listEl.appendChild(d);
    }
    data.forEach(u=>{
      const row=document.createElement('div'); row.className='user'; row.innerHTML=`
        <div style="display:flex;align-items:center;gap:8px;">
          <img src="${safePhoto(u.photo)}" alt="${u.name}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;" onerror="this.onerror=null;this.src='{{ asset('images/profile-pic.png') }}'">
          <div>
            <div style="font-weight:600;">${trunc(u.name,24)}</div>
            ${u.subtitle?`<div class="muted small">${trunc(u.subtitle,36)}</div>`:''}
          </div>
        </div>`;
      let actionEl;
      if(pending[u.id]){
        actionEl = document.createElement('button'); actionEl.className='withdraw'; actionEl.type='button'; actionEl.setAttribute('data-user-id', String(u.id)); actionEl.textContent='Withdraw';
      } else {
        actionEl = document.createElement('button'); actionEl.className='connect'; actionEl.type='button'; actionEl.setAttribute('data-user-id', String(u.id)); actionEl.textContent='Connect';
      }
      row.appendChild(actionEl);
      listEl.appendChild(row);
    });

    // Footer: show more when collapsed and more data available
    footerEl.innerHTML='';
    const dataLen = items.filter(u=>!connected[u.id] && u.id!==viewedUserId).length;
    if(listEl.classList.contains('pymk-collapsed') && (dataLen>5 || hasMore)){
      const btn=document.createElement('button'); btn.className='pymk-more'; btn.textContent='Show more';
      btn.addEventListener('click', function(){
        listEl.classList.remove('pymk-collapsed'); listEl.classList.add('pymk-expanded'); footerEl.classList.add('hidden');
      });
      footerEl.appendChild(btn);
    }
  }

  async function loadContacts(){
    try{
      const resp = await fetch('/api/chats', { credentials:'same-origin', headers:{'Accept':'application/json'} });
      if(!resp.ok || looksHtml(resp)) return;
      const payload=await resp.json();
      if(payload && Array.isArray(payload.data)) payload.data.forEach(c=>{ if(c&&c.id) connected[c.id]=true; });
      // Also mark already-followed users if endpoint exists (optional)
    }catch(_){ }
  }

  async function loadPending(){
    try{
      const resp = await fetch('/api/follow-requests/sent', { credentials:'same-origin', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'} });
      if(!resp.ok || looksHtml(resp)) return;
      const payload = await resp.json();
      if(payload && Array.isArray(payload.data)){
        Object.keys(pending).forEach(k=>{ delete pending[k]; });
        payload.data.forEach(u=>{ if(u && u.id){ pending[u.id] = true; } });
      }
    }catch(_){ }
  }

  async function load(opts){
    const options = opts || {};
    try{
      isLoading=true;
      if(!options.append){ renderSkeleton(3); if(fallbackEl) fallbackEl.style.display='none'; page=1; seen.clear(); items.length=0; }
      else { page = page + 1; }
      const url = `/api/people/suggestions?per_page=6&page=${page}`;
      const resp = await fetch(url, { credentials:'same-origin', headers:{'Accept':'application/json'} });
      if(!resp.ok || looksHtml(resp)) throw new Error('bad');
      const payload = await resp.json();
      const mapped = (payload?.data||[]).map(u=>{
        const mc = typeof u.mutual_count==='number'?u.mutual_count:0; const dept = u.department||''; const mLabel = mc>0?`${mc} mutual`:''; const subtitle = (mLabel&&dept)?`${mLabel} · ${dept}`:(mLabel||dept||'');
        return { id:u.id, name:u.name, photo:u.photo || '{{ asset('images/profile-pic.png') }}', subtitle };
      });
      mapped.forEach(it=>{ const k=String(it.id); if(!seen.has(k)){ seen.add(k); items.push(it); } });
      hasMore = !!(payload && payload.pagination && payload.pagination.has_more);
      if(fallbackEl) fallbackEl.style.display='none';
    }catch(_){ if(fallbackEl) fallbackEl.style.display='block'; listEl.innerHTML=''; hasMore=false; }
    finally{ isLoading=false; render(); }
  }

  async function followUser(id){
    let resp;
    try{
      resp = await fetch(`/users/${id}/follow`, { method:'POST', credentials:'same-origin', headers:{'X-CSRF-TOKEN': csrf(), 'Accept':'application/json','X-Requested-With':'XMLHttpRequest'} });
    }catch(_){ resp = undefined; }
    if(!resp || (!resp.ok && resp.status !== 401)){
      try{
        const form = new URLSearchParams(); form.set('_token', csrf());
        const alt = await fetch(`/users/${id}/follow`, { method:'POST', credentials:'same-origin', headers:{'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8','Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body: form.toString() });
        return alt;
      }catch(_){ }
    }
    return resp;
  }

  // Events
  listEl.addEventListener('click', async function(e){
    const cbtn = e.target.closest('.connect');
    const wbtn = e.target.closest('.withdraw');
    if(cbtn){
      const id = Number(cbtn.getAttribute('data-user-id'))||0; if(!id) return;
      cbtn.disabled=true; const orig=cbtn.textContent; cbtn.textContent='Connecting…';
      try{
        const resp = await followUser(id);
        if(resp.status===401){ cbtn.textContent=orig; cbtn.disabled=false; return; }
        if(!resp.ok){ cbtn.textContent='Try again'; cbtn.disabled=false; return; }
        const j = await resp.json().catch(()=>({}));
        if(j.status==='accepted' || j.message==='You are now following' || j.message==='Now following'){
          connected[id]=true; // will be filtered out
        } else if(j.status==='pending' || j.message==='Follow request sent'){
          pending[id]=true; // show Withdraw
        } else if(j.message==='Unfollowed'){
          delete connected[id]; delete pending[id];
        } else {
          cbtn.textContent='Try again'; cbtn.disabled=false;
        }
      }catch(_){ }
      finally{ render(); }
      return;
    }
    if(wbtn){
      const id = Number(wbtn.getAttribute('data-user-id'))||0; if(!id) return;
      wbtn.disabled=true; const orig=wbtn.textContent; wbtn.textContent='Withdrawing…';
      try{
        const resp = await fetch(`/api/follow-requests/${id}/withdraw`, { method:'POST', credentials:'same-origin', headers:{'X-CSRF-TOKEN': csrf(),'Accept':'application/json','X-Requested-With':'XMLHttpRequest'} });
        if(resp && resp.ok){ delete pending[id]; }
        else { wbtn.textContent='Try again'; wbtn.disabled=false; return; }
      }catch(_){ wbtn.textContent=orig; wbtn.disabled=false; return; }
      finally{ render(); }
    }
  });

  // Infinite scroll when expanded
  listEl.addEventListener('scroll', async function(){
    if(!listEl.classList.contains('pymk-expanded')) return;
    if(isLoading || !hasMore) return;
    const threshold = 80;
    if(listEl.scrollTop + listEl.clientHeight >= listEl.scrollHeight - threshold){ await load({append:true}); }
  });

  // Hook SSR fallback connect buttons so they work too
  if(fallbackEl){
    fallbackEl.addEventListener('click', async function(e){
      const c = e.target.closest('.connect');
      const w = e.target.closest('.withdraw');
      if(c){
        const id = Number(c.getAttribute('data-user-id'))||0; if(!id) return;
        c.disabled=true; const o=c.textContent; c.textContent='Connecting…';
        try{ const r = await followUser(id); if(r.ok){ const j = await r.json().catch(()=>({})); if(j.status==='pending' || j.message==='Follow request sent'){ c.classList.remove('connect'); c.classList.add('withdraw'); c.textContent='Withdraw'; } else if(j.status==='accepted' || j.message==='Now following' || j.message==='You are now following'){ c.textContent='Connected'; } else { c.textContent='Try again'; c.disabled=false; } } else { c.textContent=o; c.disabled=false; } }catch(_){ c.textContent=o; c.disabled=false; }
        return;
      }
      if(w){
        const id = Number(w.getAttribute('data-user-id'))||0; if(!id) return;
        w.disabled=true; const o=w.textContent; w.textContent='Withdrawing…';
        try{ const r = await fetch(`/api/follow-requests/${id}/withdraw`, { method:'POST', credentials:'same-origin', headers:{'X-CSRF-TOKEN': csrf(),'Accept':'application/json','X-Requested-With':'XMLHttpRequest'} }); if(r && r.ok){ w.classList.remove('withdraw'); w.classList.add('connect'); w.textContent='Connect'; } else { w.textContent='Try again'; w.disabled=false; } }catch(_){ w.textContent=o; w.disabled=false; }
      }
    });
  }

  // init
  (async()=>{ try{ renderSkeleton(3); await loadContacts(); await loadPending(); await load(); }catch(_){ } })();

  // Passive re-sync on return to page/tab to reflect changes from other pages (e.g., Messages)
  async function resync(){ try{ await loadPending(); await loadContacts(); render(); } catch(_){ } }
  window.addEventListener('focus', resync, { passive:true });
  window.addEventListener('pageshow', resync, { passive:true });
  document.addEventListener('visibilitychange', function(){ if(!document.hidden){ resync(); } }, { passive:true });
})();
</script>
