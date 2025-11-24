@extends('layouts.social')

@push('head')
<style>
    /* Layout wrap mimicking the demo container (max 720px) */
    .noti-wrap { padding: 16px 0 28px; }
    .noti-inner { max-width: 720px; margin: 0 auto; }

    /* Card */
    .noti-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
    .noti-header { position:sticky; top:0; z-index:5; display:flex; align-items:center; justify-content:space-between; gap:12px; padding:18px 20px; border-bottom:1px solid #e5e7eb; background:#fff; }
    .noti-title { margin:0; font-size:24px; font-weight:800; letter-spacing:-.2px; color:#d32f2f; }
    .noti-actions { display:flex; gap:10px; align-items:center; }

    /* Buttons - rounded pill look */
    .btn-pill { display:inline-flex; align-items:center; gap:8px; padding:7px 14px; border-radius:9999px; border:1px solid #d32f2f; color:#d32f2f; background:#fff; text-decoration:none; font-weight:600; font-size:13px; }
    .btn-pill:hover { background:#fff5f5; }
    .btn-pill.secondary { border-color:#9ca3af; color:#374151; }
    .btn-pill.secondary:hover { background:#f3f4f6; }

    /* Tabs like the demo */
    .tabs { display:flex; gap:8px; padding:14px 16px; border-bottom:1px solid #e5e7eb; background:#fafafa; }
    .tab { border:none; background:transparent; padding:6px 16px; border-radius:9999px; font-weight:600; color:#374151; text-decoration:none; font-size:14px; display:inline-flex; align-items:center; gap:6px; }
    .tab.active { background:#d32f2f; color:#fff; }
    .tab .badge { background:#fff; color:#d32f2f; border:1px solid #f8d7da; border-radius:9999px; padding:0 8px; font-size:12px; }
    .tab.active .badge { background:#c62828; color:#fff; border-color:#c62828; }

    /* List and items styled like demo */
    .noti-list { padding: 12px 12px 16px; }
    .noti-item { padding:12px 14px; border:1px solid #e5e7eb; border-radius:12px; margin:12px 6px; background:#fafafa; box-shadow:0 1px 4px rgba(0,0,0,0.08); border-left:4px solid #d32f2f; transition:all .2s ease; display:block; }
    .noti-item:hover { background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.12); }
    .noti-item.unread { border-left-color:#d32f2f; }
    .noti-head { display:flex; align-items:flex-start; justify-content:space-between; gap:10px; }
    .noti-title-line { margin:0; font-weight:800; color:#111827; font-size:16px; }
    .noti-message { margin:4px 0 0; color:#374151; font-size:14px; }
    .notification-time { font-size:12px; color:#888; white-space:nowrap; }
    .noti-foot { margin-top:10px; display:flex; gap:10px; align-items:center; }
    .btn-mini { display:inline-flex; align-items:center; padding:5px 12px; font-size:12px; border-radius:9999px; border:1px solid #3b82f6; background:#fff; color:#1d4ed8; text-decoration:none; }
    .btn-mini:hover { background:#eff6ff; }
    .btn-mini.primary { background:#b91c1c; color:#fff; border-color:#991b1b; }
    /* Keep dot in DOM for logic but hide visually to match demo */
    .dot { display:none; }
    .empty { padding:24px; color:#6b7280; }

    /* Click feedback animations */
    .btn-anim { position: relative; overflow: hidden; transition: transform .08s ease, box-shadow .12s ease; }
    .btn-anim:active { transform: translateY(1px) scale(.98); }
    .btn-anim.btn-mini { will-change: transform; }
    .btn-anim .ripple { position:absolute; border-radius:9999px; transform:scale(0); pointer-events:none; opacity:.35; background: currentColor; animation:ripple .5s linear; }
    @keyframes ripple { to { transform:scale(4); opacity:0; } }
    .btn-flash { animation: btn-flash .28s ease-out; }
    @keyframes btn-flash { 0%{ filter:brightness(1);} 50%{ filter:brightness(1.08);} 100%{ filter:brightness(1);} }
</style>
@endpush

@section('content')
<div class="main-layout">
    <section class="center-feed" style="grid-column: 1 / -1;">
        <div class="noti-wrap">
            <div class="noti-inner">
            <div class="noti-card">
                <div class="noti-header">
                    <h1 class="noti-title">Notifications</h1>
                    <div class="noti-actions">
                        <form method="POST" action="{{ route('notifications.readAll') }}" onsubmit="event.preventDefault(); fetch(this.action, { method:'POST', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept':'application/json'} }).then(()=>{ document.querySelectorAll('.noti-item.unread').forEach(el=>{ el.classList.remove('unread'); const d=el.querySelector('.dot'); if(d) d.classList.add('read'); }); const badge=document.querySelector('.nav-icon[data-action=\'notifications\'] .nav-badge'); if(badge){ badge.textContent=''; badge.style.display='none'; } });">
                            @csrf
                            <button type="submit" class="btn-pill btn-anim" title="Mark all as read">Mark all read</button>
                        </form>
                        <a href="{{ route('social.dashboard') }}" class="btn-pill secondary btn-anim">Back to Dashboard</a>
                    </div>
                </div>
                <div class="tabs" role="tablist">
                    @php $active = $tab ?? 'all'; @endphp
                    <a class="tab {{ $active === 'all' ? 'active' : '' }}" role="tab" aria-selected="{{ $active === 'all' ? 'true' : 'false' }}" href="{{ route('notifications.list', ['tab' => 'all']) }}">All <span class="badge">{{ $totalCount }}</span></a>
                    <a class="tab {{ $active === 'unread' ? 'active' : '' }}" role="tab" aria-selected="{{ $active === 'unread' ? 'true' : 'false' }}" href="{{ route('notifications.list', ['tab' => 'unread']) }}">Unread <span class="badge">{{ $unreadCount }}</span></a>
                </div>

                @if($notifications->count())
                    <div class="noti-list" role="list" aria-label="{{ $active === 'unread' ? 'Unread notifications' : 'All notifications' }}">
                        @foreach($notifications as $n)
                            <div role="listitem" class="noti-item {{ $n->read_at ? '' : 'unread' }}">
                                <div class="dot{{ $n->read_at ? ' read' : '' }}"></div>
                                <div class="noti-body">
                                    <div class="noti-head">
                                        <div>
                                            <p class="noti-title-line"><strong>{{ $n->title ?? 'Notification' }}</strong></p>
                                            @if($n->message)
                                                <p class="noti-message">{{ $n->message }}</p>
                                            @endif
                                        </div>
                                        <small class="notification-time" data-ts="{{ $n->created_at->toIso8601String() }}">{{ $n->created_at->format('Y-m-d H:i') }}</small>
                                    </div>
                                    <div class="noti-foot">
                                        @if($n->action_url)
                                            <a class="btn-mini btn-anim" href="{{ $n->action_url }}">Open</a>
                                        @endif
                                        @if(!$n->read_at)
                                            <form method="POST" action="{{ route('notifications.read', $n) }}" onsubmit="event.preventDefault(); fetch(this.action, { method:'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept':'application/json' }}).then(()=>{ const row=this.closest('.noti-item'); row.classList.remove('unread'); const d=row.querySelector('.dot'); if(d) d.classList.add('read'); const badge=document.querySelector('.nav-icon[data-action=\'notifications\'] .nav-badge'); if(badge){ const v=parseInt(badge.textContent||'0',10)||0; const next=Math.max(0,v-1); badge.textContent=next>0?next:''; badge.style.display=next>0?'inline-block':'none'; } });">
                                                @csrf
                                                <button type="submit" class="btn-mini primary btn-anim">Mark read</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div style="padding: 6px 12px 14px;">
                        {{ $notifications->links('components.pagination-red') }}
                    </div>
                @else
                    <div class="empty">No notifications {{ $active === 'unread' ? 'unread' : 'yet' }}.</div>
                @endif
            </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
// Lightweight ripple + flash on click for buttons
document.addEventListener('click', function(e){
    const btn = e.target.closest('.btn-anim');
    if(!btn) return;
    // Flash class
    btn.classList.add('btn-flash');
    setTimeout(()=>btn.classList.remove('btn-flash'), 280);
    // Ripple element
    const rect = btn.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height) * 1.2;
    const ripple = document.createElement('span');
    ripple.className = 'ripple';
    ripple.style.width = ripple.style.height = size + 'px';
    const x = (e.clientX ?? (rect.left + rect.width/2)) - rect.left - size/2;
    const y = (e.clientY ?? (rect.top + rect.height/2)) - rect.top - size/2;
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    // Remove any existing ripples
    btn.querySelectorAll('.ripple').forEach(el=>el.remove());
    btn.appendChild(ripple);
    // Cleanup after animation
    ripple.addEventListener('animationend', ()=>{ try{ ripple.remove(); }catch(_){} }, { once:true });
});

// Keyboard support: simulate centered ripple on Enter/Space
document.addEventListener('keydown', function(e){
    if(e.key !== 'Enter' && e.key !== ' ') return;
    const el = document.activeElement;
    if(!el || !el.classList || !el.classList.contains('btn-anim')) return;
    const fakeClick = new MouseEvent('click', { bubbles:true, cancelable:true, clientX: el.getBoundingClientRect().left + el.offsetWidth/2, clientY: el.getBoundingClientRect().top + el.offsetHeight/2 });
    el.dispatchEvent(fakeClick);
});
</script>
@endpush
