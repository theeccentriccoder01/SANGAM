@extends('layouts.social')
@section('content')
<link rel="stylesheet" href="{{ asset('css/clubs/club.css') }}?v={{ @filemtime(public_path('css/clubs/club.css')) }}">
<div class="clubs-container">
    <aside class="sidebar">
        <div class="su-crest">S</div>
        <div class="su-tag">Shoolini Univ.</div>
        <div class="su-divider"></div>
        <div class="sidebar-content">
            <button id="club-search-btn" class="search-icon" title="Search">
                <svg height="23" viewBox="0 0 24 24" width="23" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </button>
            <div class="search-bar" id="club-search-bar">
                <input id="club-search-input" type="text" placeholder="Search clubs..." autocomplete="off">
            </div>
            <div class="filter-column" id="filter-column">
                <!-- optional future filters -->
            </div>
        </div>
    </aside>

    <section class="main">
        <div class="club-details-wrapper">
            <div class="club-info">
                <h2>{{ $club->name }}</h2>
                @if($advisor)
                    <h4>Faculty Advisor: {{ $advisor->name }}</h4>
                @endif
                <p>{{ $club->description }}</p>
                <div class="club-actions">
                    @php $role = strtolower((string)optional(auth()->user())->user_type); @endphp
                    @if(auth()->check() && $role && $role !== 'student')
                        <button type="button" class="join-btn" id="openJoinModalBtn" disabled title="Only students can join clubs">Join (Students Only)</button>
                    @else
                        <button type="button" class="join-btn" id="openJoinModalBtn">Join Club</button>
                    @endif
                </div>
            </div>
            <div class="club-image-wrapper">
                <div class="club-image-ring">
                    <div class="ring-center" style="background-image:url('{{ $club->cover_image ?? asset('images/Logo/newlogo.png') }}')"></div>
                </div>
                <div class="members-orbit" id="members-orbit"></div>
            </div>
        </div>

        <div class="cards-section">
            <div class="info-card">
                <div class="title">Who We Are</div>
                <div class="desc">{{ $club->short_description ?? 'Vibrant student community club.' }}</div>
            </div>
            <div class="info-card">
                <div class="title">Leadership</div>
                <ul class="event-list">
                    @if($club->president)
                        <li>President: {{ $club->president->name }}</li>
                    @endif
                    @if($advisor)
                        <li>Faculty Advisor: {{ $advisor->name }}</li>
                    @endif
                    @if($coreMembers->count())
                        <li>Core Members: {{ $coreMembers->pluck('user.name')->implode(', ') }}</li>
                    @endif
                </ul>
            </div>
        </div>
    </section>

    <aside class="right-panel">
        <div class="rp-header">Clubs</div>
        <div class="rp-search-hint">Browse & filter student clubs</div>
        <div class="rp-divider"></div>
        <div class="rp-list" id="club-list">
            @foreach(($clubList ?? []) as $c)
                <a href="{{ route('clubs.show',$c->slug) }}" class="club-item {{ $c->id === $club->id ? 'active' : '' }}">
                    <div class="club-thumb">{{ strtoupper(substr($c->name,0,1)) }}</div>
                    <div class="club-details">
                        <h5>{{ $c->name }}</h5>
                        <small>{{ $c->short_description }}</small>
                    </div>
                </a>
            @endforeach
        </div>
    <div id="applyPanel" class="club-block" style="padding:18px 16px 20px;border-radius:16px;margin-top:10px;flex:0 0 auto; display:none;">
            <h2 style="font-size:16px;font-weight:800;letter-spacing:-.2px;margin:0 0 10px;color:#111827;">Join This Club</h2>
            @auth
                @if($isMember)
                    <div class="status-chip member" style="display:flex;align-items:center;gap:8px;font-size:12px;padding:10px 12px;">You are a member of this club.</div>
                @elseif($hasPending && isset($pendingApplication))
                    <div class="status-chip pending" style="display:flex;align-items:center;gap:8px;font-size:12px;padding:10px 12px;">Your application is pending review.</div>
                    <form action="{{ route('clubs.applications.withdraw', $pendingApplication) }}" method="POST" onsubmit="return confirm('Withdraw your application?');" style="margin-top:10px;">
                        @csrf
                        <button style="background:#991b1b;color:#fff;border:none;padding:8px 12px;border-radius:10px;font-size:12px;font-weight:600;cursor:pointer;">Withdraw</button>
                    </form>
                @else
                    <form action="{{ route('clubs.apply', $club->slug) }}" method="POST" class="space-y-4">
                        @csrf
                        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:8px;">
                            <label style="font-size:10px;font-weight:700;letter-spacing:.6px;color:#374151;text-transform:uppercase;">Why join?</label>
                            <textarea name="motivation" rows="3" placeholder="Share your motivation..." style="resize:vertical;">{{ old('motivation') }}</textarea>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:8px;">
                            <label style="font-size:10px;font-weight:700;letter-spacing:.6px;color:#374151;text-transform:uppercase;">Participate in events?</label>
                            <div style="display:flex;gap:10px;flex-wrap:wrap;font-size:12px;">
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="yes" required {{ old('can_participate')=='yes'?'checked':'' }}> <span>Yes</span>
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="no" {{ old('can_participate')=='no'?'checked':'' }}> <span>No</span>
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="maybe" {{ old('can_participate')=='maybe'?'checked':'' }}> <span>Maybe</span>
                                </label>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                            <input type="checkbox" name="whatsapp_opt_in" value="1" id="whatsapp_opt_in" style="width:16px;height:16px;" {{ old('whatsapp_opt_in')?'checked':'' }}>
                            <label for="whatsapp_opt_in" style="font-size:12px;color:#374151;">WhatsApp updates</label>
                        </div>
                        <button class="apply-btn-main" style="width:100%;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:12px;">Apply Now</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="apply-btn-main" style="width:100%;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:12px;background:#111827;">Login to Apply</a>
            @endauth
        </div>
    </aside>
</div>

<!-- Join Club Modal -->
<div id="joinClubModal" class="club-modal" aria-hidden="true" style="display:none;">
    <div class="club-modal__backdrop" data-close-modal></div>
    <div class="club-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="joinClubTitle">
        <div class="club-modal__header">
            <h2 id="joinClubTitle">Join This Club</h2>
            <button class="club-modal__close" type="button" title="Close" aria-label="Close" data-close-modal>&times;</button>
        </div>
        <div class="club-modal__body">
            @auth
                @if($isMember)
                    <div class="status-chip member" style="display:flex;align-items:center;gap:8px;font-size:12px;padding:10px 12px;">You are a member of this club.</div>
                @elseif($hasPending && isset($pendingApplication))
                    <div class="status-chip pending" style="display:flex;align-items:center;gap:8px;font-size:12px;padding:10px 12px;">Your application is pending review.</div>
                    <form action="{{ route('clubs.applications.withdraw', $pendingApplication) }}" method="POST" onsubmit="return confirm('Withdraw your application?');" style="margin-top:10px;">
                        @csrf
                        <button style="background:#991b1b;color:#fff;border:none;padding:8px 12px;border-radius:10px;font-size:12px;font-weight:600;cursor:pointer;">Withdraw</button>
                    </form>
                @else
                    <form action="{{ route('clubs.apply', $club->slug) }}" method="POST" class="space-y-4" id="joinClubForm" autocomplete="on">
                        @csrf
                        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px;">
                            <label for="motivation" class="club-form-label">Why join?</label>
                            <textarea id="motivation" name="motivation" rows="5" placeholder="Share your motivation..." style="resize:vertical;">{{ old('motivation') }}</textarea>
                        </div>
                        <fieldset style="display:flex;flex-direction:column;gap:8px;margin-bottom:12px;border:0;padding:0;">
                            <legend class="club-form-label" style="margin-bottom:2px;">Participate in events?</legend>
                            <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px;">
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="yes" required {{ old('can_participate')=='yes'?'checked':'' }}> <span>Yes</span>
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="no" {{ old('can_participate')=='no'?'checked':'' }}> <span>No</span>
                                </label>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="can_participate" value="maybe" {{ old('can_participate')=='maybe'?'checked':'' }}> <span>Maybe</span>
                                </label>
                            </div>
                        </fieldset>
                        <div style="display:flex;align-items:center;gap:6px;margin-bottom:6px;">
                            <input type="checkbox" name="whatsapp_opt_in" value="1" id="whatsapp_opt_in_modal" style="width:16px;height:16px;" {{ old('whatsapp_opt_in')?'checked':'' }}>
                            <label for="whatsapp_opt_in_modal" style="font-size:13px;color:#374151;">WhatsApp updates</label>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <button class="apply-btn-main" type="submit" style="flex:1;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:12px;">Apply Now</button>
                            <button type="button" class="club-modal__cancel" data-close-modal style="flex:0 0 auto;background:#e5e7eb;border:none;padding:10px 12px;border-radius:12px;font-weight:700;">Cancel</button>
                        </div>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="apply-btn-main" style="width:100%;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:12px;background:#111827;">Login to Apply</a>
            @endauth
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    if(window.lucide){lucide.createIcons();}
    // Simple search toggler filtered on right panel list
    (function(){
        const btn = document.getElementById('club-search-btn');
        const bar = document.getElementById('club-search-bar');
        const input = document.getElementById('club-search-input');
        const list = document.getElementById('club-list');
        if(!btn || !bar || !input || !list) return;
        btn.addEventListener('click',()=>{bar.classList.toggle('active'); input.focus();});
        input.addEventListener('input',()=>{
            const q = input.value.toLowerCase();
            list.querySelectorAll('.club-item').forEach(a=>{
                const name = a.querySelector('h5')?.innerText.toLowerCase()||'';
                const desc = a.querySelector('small')?.innerText.toLowerCase()||'';
                a.style.display = (name.includes(q) || desc.includes(q)) ? '' : 'none';
            });
        });
    })();

    // Lock page scroll; only allow right-side club list to scroll
    (function(){
        const container = document.querySelector('.clubs-container');
        const list = document.getElementById('club-list');
        const modal = document.getElementById('joinClubModal');
        if(!container || !list) return;

        // Prevent page scroll on this page
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';

        // Route wheel scrolling inside the clubs container to the right list
        const onWheel = (e) => {
            if(!container.contains(e.target)) return; // ignore outside
            // if modal is open, don't hijack scroll
            if(modal && modal.getAttribute('aria-hidden') === 'false') return;
            // Allow Ctrl+wheel (zoom)
            if(e.ctrlKey) return;
            e.preventDefault();
            list.scrollTop += e.deltaY;
        };
        window.addEventListener('wheel', onWheel, { passive: false });

        // Touch support
        let startY = 0;
        const onTouchStart = (e) => {
            if(!container.contains(e.target)) return;
            if(modal && modal.getAttribute('aria-hidden') === 'false') return;
            startY = e.touches[0].clientY;
        };
        const onTouchMove = (e) => {
            if(!container.contains(e.target)) return;
            if(modal && modal.getAttribute('aria-hidden') === 'false') return;
            e.preventDefault();
            const currentY = e.touches[0].clientY;
            const dy = startY - currentY;
            list.scrollTop += dy;
            startY = currentY;
        };
        window.addEventListener('touchstart', onTouchStart, { passive: true });
        window.addEventListener('touchmove', onTouchMove, { passive: false });
    })();

    // Modal open/close handlers
    (function(){
        const openBtn = document.getElementById('openJoinModalBtn');
        const modal = document.getElementById('joinClubModal');
        if(!openBtn || !modal) return;

        const show = () => {
            modal.style.display = 'block';
            modal.setAttribute('aria-hidden','false');
            // Trap focus to modal
            const firstInput = modal.querySelector('textarea, input, button, a');
            firstInput && firstInput.focus();
        };
        const hide = () => {
            modal.setAttribute('aria-hidden','true');
            modal.style.display = 'none';
            openBtn.focus();
        };

        openBtn.addEventListener('click', show);
        modal.querySelectorAll('[data-close-modal]').forEach(el=>el.addEventListener('click', hide));
        window.addEventListener('keydown', (e)=>{
            if(e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false'){ hide(); }
        });
    })();
</script>
@endpush
