@extends('layouts.social')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet"/>
<?php
  // Load raw club.html and inline its <style> content into the head stack.
  $clubHtml = file_get_contents(base_path('club/club.html'));
  if (preg_match('/<style>([\s\S]*?)<\/style>/i', $clubHtml, $m)) {
      echo '<style>'.$m[1].'</style>';
  }
?>
<style>
  /* Collapse outer dashboard grid to a single column (no external left or right columns) */
  .main-layout.no-left { grid-template-columns: minmax(0, 1fr); }

  /* Reframe the static club layout inside the dashboard shell */
  /* Neutralize global body styles from imported club.html */
  body { background: inherit !important; display: block !important; justify-content: initial !important; align-items: initial !important; min-height: auto !important; overflow: auto !important; }
  .clubs-dashboard-wrap { padding: 12px 0 24px; }
  .clubs-dashboard-wrap .club-container-host { display:block; }

  /* Make the original container present only main + right (remove toolbar entirely) */
  .clubs-dashboard-wrap .container {
    width: min(1180px, 100%) !important;
    margin: 0 auto !important;
    height: auto !important;
    max-height: none !important;
    min-height: auto !important;
    display: grid !important;
    grid-template-areas: 'main right';
    grid-template-columns: 2fr 1fr;
    grid-template-rows: 1fr;
    grid-row-gap: 18px;
    overflow: visible !important;
  }
  /* Hide the original sidebar toolbar entirely */
  .clubs-dashboard-wrap .sidebar { display:none !important; }
  .clubs-dashboard-wrap .sidebar::after { display: none !important; }
  .clubs-dashboard-wrap .sidebar-content,
  .clubs-dashboard-wrap .search-icon,
  .clubs-dashboard-wrap .filter-column,
  .clubs-dashboard-wrap .sidebar-icons,
  .clubs-dashboard-wrap .search-bar { display: none !important; }

  /* Place the main and right panels below */
  .clubs-dashboard-wrap .main { grid-area: main; overflow: visible !important; padding: 22px 26px !important; }
  .clubs-dashboard-wrap .right-panel { grid-area: right; position: relative; padding: 16px 12px 12px !important; }

  /* Ensure orbit avatars visible */
  .clubs-dashboard-wrap .members-orbit { overflow: visible !important; }
  .clubs-dashboard-wrap .member-avatar img { display:block; width:100%; height:100%; object-fit:cover; }

  /* Fix: ensure the global header search looks correct on clubs page */
  .header-nav .search-icon {
    position: absolute !important;
    left: var(--space-4) !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: var(--text-secondary) !important;
    width: 16px !important;
    height: 16px !important;
    background: none !important;
    border: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    box-shadow: none !important;
  }
  .header-nav .search-input { padding-left: var(--space-10) !important; }

  /* Slight tighten for desktop */
  @media (max-width: 1200px) {
    .clubs-dashboard-wrap .container { grid-template-columns: 1.6fr 1fr; }
  }
  /* Withdraw button variant */
  .join-btn.withdraw{
    border-color:#d97706 !important;
    background:linear-gradient(180deg,#ffffff 0%, #eef5ff 100%) !important;
    color:#92400e !important;
    box-shadow:0 6px 18px rgba(217,119,6,.18) !important;
  }
  /* Joined button variant (white background like Join) */
  .join-btn.joined{
    border-color:#33b15d !important;
    background:linear-gradient(180deg,#ffffff 0%, #eef5ff 100%) !important;
    color:#187a3d !important;
    box-shadow:0 6px 18px rgba(40,150,85,.18) !important;
  }
  .join-btn[disabled]{
    opacity:.7; cursor:not-allowed; filter:grayscale(.1);
  }
</style>
@endpush

@push('scripts')
<!-- Hidden application form to submit join requests to Laravel -->
<form id="club-apply-form" method="POST" style="display:none;">
  @csrf
  <input type="hidden" name="can_participate" value="yes">
  <input type="hidden" name="whatsapp_opt_in" value="0">
  <input type="hidden" name="motivation" value="">
  <!-- action will be set dynamically to /clubs/{slug}/apply -->
  </form>
<!-- Hidden withdraw form to revoke pending application -->
<form id="club-withdraw-form" method="POST" style="display:none;">
  @csrf
  <!-- action will be set dynamically to /club-applications/{id}/withdraw -->
</form>
<script>
  // Whether a user is authenticated
  window.__IS_AUTH__ = {{ auth()->check() ? 'true' : 'false' }};
  // Current user role (student|faculty|alumni|"") for UI gating
  window.__USER_ROLE__ = @json(optional(auth()->user())->user_type ?? '');

  // Helper: obtain reference to the clubs array regardless of how it's declared (global const vs window property)
  function __clubs_ref(){
    try { if (typeof clubs !== 'undefined' && Array.isArray(clubs)) return clubs; } catch(_){ }
    try { if (Array.isArray(window.clubs)) return window.clubs; } catch(_){ }
    return [];
  }

  function __clubs_currentKey(){
    try {
      if (typeof selectedClubKey !== 'undefined' && selectedClubKey) return selectedClubKey;
      var active = document.querySelector('.rp-list .club-item.active');
      if (active && active.getAttribute('data-key')) return active.getAttribute('data-key');
      var arr = __clubs_ref();
      return (Array.isArray(arr) && arr.length) ? arr[0].key : null;
    } catch(_) { return null; }
  }

  function __clubs_setButtonState(){
    try {
      var btn = document.getElementById('join-btn');
      if (!btn) return;
      // Replace existing element to remove previous listeners from static script
      var clone = btn.cloneNode(true);
      btn.parentNode.replaceChild(clone, btn);
      var key = __clubs_currentKey();
      var current = null;
      try {
        var arr = __clubs_ref();
        if (Array.isArray(arr)) {
          current = arr.find(function(c){ return c.key === key; }) || null;
        }
      } catch(_) {}

  // Default: Join mode
  clone.textContent = 'Join Club';
      clone.classList.remove('withdraw');
      clone.classList.remove('joined');
      clone.removeAttribute('disabled');

      // Toast helper
      function toast(msg){ try { __clubs_toast(msg); } catch(_){} }

      // If not a student, disable the Join button with hint
      var role = (window.__USER_ROLE__ || '').toString().toLowerCase();
      if (window.__IS_AUTH__ && role && role !== 'student') {
        clone.textContent = 'Join (Students Only)';
        clone.setAttribute('aria-disabled','true');
        clone.setAttribute('disabled','disabled');
        clone.title = 'Only students can join clubs.';
        return;
      }

      // If user is already a member, show green Joined state (non-clickable)
      if (current && current.joined) {
        clone.textContent = 'Joined';
        clone.classList.add('joined');
        clone.setAttribute('disabled','disabled');
        return;
      }

      if (current && current.requested) {
        // Withdraw mode (flip immediately to withdraw look). If id not ready yet, block action with a small hint.
        clone.textContent = 'Withdraw';
        clone.classList.add('withdraw');
        clone.addEventListener('click', function(e){
          e.preventDefault(); e.stopPropagation();
          if (!window.__IS_AUTH__) { window.location.href = '{{ route('login') }}'; return; }
          // Optimistic UI: flip immediately to Join
          var keyNow = __clubs_currentKey();
          var arrNow = __clubs_ref();
          var cur = Array.isArray(arrNow) ? arrNow.find(function(c){ return c.key === keyNow; }) : null;
          var prevId = cur ? cur.applicationId : null;
          if (cur) { cur.requested = false; cur.applicationId = null; }
          __clubs_setButtonState();

          // Prefer withdraw-by-slug (no need for application id)
          function doWithdrawBySlug(retryCount){
            fetch('/clubs/' + encodeURIComponent(keyNow) + '/withdraw', {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
              }
            }).then(function(r){
              if (r.status === 404 && (retryCount||0) < 2) {
                // Small race: server hasn't created the application yet; retry shortly
                return new Promise(function(resolve){ setTimeout(resolve, 250); }).then(function(){ return doWithdrawBySlug((retryCount||0)+1); });
              }
              if (!r.ok) throw new Error('withdraw-failed');
              return r.headers.get('content-type')?.includes('application/json') ? r.json() : {};
            }).then(function(){
              try { __clubs_toast('Application withdrawn'); } catch(_){}
            }).catch(function(){
              // Fallback: if we had an application id, try id-based endpoint once
              if (prevId) {
                fetch('/club-applications/' + encodeURIComponent(prevId) + '/withdraw', {
                  method: 'POST',
                  headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                  }
                }).then(function(r){ if (!r.ok) throw new Error('withdraw-failed-2'); return r; })
                .then(function(){ try { __clubs_toast('Application withdrawn'); } catch(_){} })
                .catch(function(){
                  // Revert on error
                  if (cur) { cur.requested = true; cur.applicationId = prevId; }
                  __clubs_setButtonState();
                  try { __clubs_toast('Unable to withdraw'); } catch(_){}
                });
              } else {
                if (cur) { cur.requested = true; cur.applicationId = prevId; }
                __clubs_setButtonState();
                try { __clubs_toast('Unable to withdraw'); } catch(_){}
              }
            });
          }

          doWithdrawBySlug(0);
        }, false);
      } else {
        // Join mode
        clone.addEventListener('click', function(e){
          e.preventDefault(); e.stopPropagation();
          var key = __clubs_currentKey();
          if (!key) return;
          if (!window.__IS_AUTH__) { window.location.href = '{{ route('login') }}'; return; }
          // Optimistic UI: flip immediately
          var applied = false;
          var arr = __clubs_ref();
          var obj = Array.isArray(arr) ? arr.find(function(x){ return x.key === key; }) : null;
          if (obj) { obj.requested = true; obj.applicationId = -1; applied = true; }
          __clubs_setButtonState();
          fetch('/clubs/' + encodeURIComponent(key) + '/apply', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ can_participate: 'yes', whatsapp_opt_in: false, motivation: '' })
          }).then(function(r){
              if (!r.ok) {
                // Special-case: non-students blocked
                if (r.status === 403) {
                  throw new Error('apply-forbidden');
                }
                throw new Error('apply-failed');
              }
              return r.headers.get('content-type')?.includes('application/json') ? r.json() : {};
            })
            .then(function(payload){
              // Update local state
              if (payload && payload.application_id) {
                var arr = __clubs_ref();
                if (Array.isArray(arr)) {
                  var c = arr.find(function(x){ return x.key === key; });
                  if (c) { c.requested = true; c.applicationId = payload.application_id; }
                }
              }
              toast('Application submitted');
              __clubs_setButtonState();
            }).catch(function(err){
              // Revert optimistic change
              if (applied && obj) { obj.requested = false; obj.applicationId = null; }
              __clubs_setButtonState();
              if (err && err.message === 'apply-forbidden') {
                toast('Only students can join clubs');
              } else {
                toast('Unable to apply');
              }
            });
        }, false);
      }
    } catch(_) { /* no-op */ }
  }

  // Attach on initial load and after list interactions that may re-render the button
  window.addEventListener('load', function(){
    __clubs_setButtonState();
    // Override the static helper to always apply state-aware label/handler
    try {
      window.updateJoinButton = function(){ try { __clubs_setButtonState(); } catch(e){} };
    } catch(_) {}
    var list = document.getElementById('club-list');
    if (list) {
      list.addEventListener('click', function(){ setTimeout(__clubs_setButtonState, 140); }, true);
    }

    // Poll backend for status to reflect admin approvals live
    function refreshStatuses(){
      fetch('/clubs/status', {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      }).then(function(r){ if (!r.ok) throw new Error('status-fail'); return r.json(); })
      .then(function(data){
        if (!data || !data.statuses) return;
        var arr = __clubs_ref();
        if (!Array.isArray(arr)) return;
        arr.forEach(function(c){
          var s = data.statuses[c.key];
          if (!s) return;
          c.requested = !!s.requested;
          c.applicationId = s.applicationId || null;
          c.joined = !!s.joined;
        });
        __clubs_setButtonState();
      }).catch(function(){});
    }
    // Poll every 5s for the first minute, then stop to limit traffic
    var polls = 0; var pollTimer = setInterval(function(){ polls++; refreshStatuses(); if (polls >= 12) clearInterval(pollTimer); }, 5000);
    // Also refresh once shortly after load to catch instantaneous approvals
    setTimeout(refreshStatuses, 1200);
    
  });

  // Minimal toast for feedback
  function __clubs_toast(msg){
    try {
      var t = document.createElement('div');
      t.textContent = msg;
      t.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#111827;color:#fff;padding:10px 14px;border-radius:10px;border:1px solid #334155;box-shadow:0 6px 18px rgba(0,0,0,.3);font-size:13px;z-index:9999;';
      document.body.appendChild(t);
      setTimeout(function(){ t.style.transition = 'opacity .3s'; t.style.opacity = '0'; setTimeout(function(){ t.remove(); }, 320); }, 1200);
    } catch(_) {}
  }
  </script>
@endpush

@section('content')
  <div class="main-layout no-left">
    <!-- Clubs content area: includes its own toolbar + main + right panels internally -->
    <section class="center-feed">
      <div class="clubs-dashboard-wrap">
        <div class="club-container-host">
          <?php
            // Output only the body from the static file as-is (contains container, sidebar, main, right-panel, scripts)
            if (isset($clubHtml)) {
                if (preg_match('/<body[^>]*>([\s\S]*?)<\/body>/i', $clubHtml, $m)) {
                    echo $m[1];
                } else {
                    echo $clubHtml;
                }
            } else {
                echo '<div>Club page content missing.</div>';
            }
          ?>
        </div>
      </div>
    </section>
  </div>
@endsection

@push('scripts')
<script>
  // Replaces static club list with DB data as soon as the static script is ready
  (function applyDbClubsEarly(){
    var tries = 0, maxTries = 60; // ~3s at 50ms
    var timer = setInterval(function(){
      tries++;
      if (Array.isArray(window.__DB_CLUBS__) && window.__DB_CLUBS__.length && typeof renderClubList === 'function') {
        try {
          if (typeof clubs !== 'undefined' && Array.isArray(clubs)) {
            clubs.splice(0, clubs.length, ...window.__DB_CLUBS__);
            if (typeof window.__DB_SELECTED__ !== 'undefined' && window.__DB_SELECTED__) {
              try { selectedClubKey = window.__DB_SELECTED__; } catch(_) { window.selectedClubKey = window.__DB_SELECTED__; }
            }
            if (typeof selectedClubKey !== 'undefined' && selectedClubKey && typeof selectClub === 'function') {
              selectClub(selectedClubKey);
            } else {
              renderClubList();
              try { if (typeof updateJoinCount === 'function') updateJoinCount(); } catch(_){ }
            }
          }
        } catch(_) {}
        clearInterval(timer);
      }
      if (tries >= maxTries) clearInterval(timer);
    }, 50);
  })();
</script>
<script type="application/json" id="db-clubs-json">{!! $clubsJson ?? '[]' !!}</script>
<script>
  // Server-injected data for clubs (safely parsed)
  (function(){
    try {
      var __clubsRaw = document.getElementById('db-clubs-json')?.textContent || '[]';
      window.__DB_CLUBS__ = JSON.parse(__clubsRaw);
    } catch(e) {
      window.__DB_CLUBS__ = [];
    }
  })();
  window.__DB_SELECTED__ = @json($selectedClubKey ?? null);
  // Post-load fixes: ensure avatars always visible with reliable placeholders,
  // and re-render orbit if initial image sources failed or were empty.
  window.addEventListener('load', function(){
    try {
      // Override static clubs with DB-provided data and re-render
      if (Array.isArray(window.__DB_CLUBS__) && window.__DB_CLUBS__.length) {
        // If the static page added placeholder clubs via addExternalClubs,
        // reset any previously appended items by hard-replacing the array contents.
        try {
          // Important: `clubs` is declared as a top-level const in club.html,
          // so we must mutate the array (splice) instead of reassigning.
          if (typeof clubs !== 'undefined' && Array.isArray(clubs)) {
            clubs.splice(0, clubs.length, ...window.__DB_CLUBS__);
          }
        } catch (e) {
          // If clubs is not defined for some reason, create a fallback reference
          window.clubs = window.__DB_CLUBS__;
        }
        if (window.__DB_SELECTED__) {
          try { selectedClubKey = window.__DB_SELECTED__; } catch(_) { window.selectedClubKey = window.__DB_SELECTED__; }
        }
        if (typeof selectClub === 'function' && (typeof selectedClubKey !== 'undefined') && selectedClubKey) {
          selectClub(selectedClubKey);
        } else if (typeof renderClubList === 'function' && ((typeof clubs !== 'undefined' && Array.isArray(clubs) && clubs.length) || (Array.isArray(window.clubs) && window.clubs.length))) {
          const listRef = (typeof clubs !== 'undefined' && Array.isArray(clubs)) ? clubs : window.clubs;
          const c0 = listRef[0];
          document.getElementById('current-title').textContent = c0.name || '';
          document.getElementById('current-coordinator').textContent = c0.faculty || '';
          document.getElementById('current-desc').textContent = c0.desc || '';
          renderClubList();
          if (typeof renderInfoCards === 'function') renderInfoCards(c0);
          if (typeof renderOrbitAvatars === 'function') renderOrbitAvatars(c0);
          try { if (typeof updateJoinCount === 'function') updateJoinCount(); } catch(_){ }
        }
        if (typeof updateJoinButton === 'function') updateJoinButton();
        try { if (typeof updateJoinCount === 'function') updateJoinCount(); } catch(_){ }
      }
      // Remove the old search icon button from the clubs toolbar and keep search bar visible
      (function(){
        var btn = document.getElementById('search-btn');
        var bar = document.getElementById('search-bar');
        var input = document.getElementById('club-search');
        if (btn && btn.parentNode) {
          btn.parentNode.removeChild(btn);
        }
        if (bar) {
          bar.classList.add('active');
          bar.style.display = 'block';
        }
        if (input) {
          // Neutralize original blur handler that hides the bar
          input.onblur = function(){};
        }
        // Ensure fresh render of the right-hand list
        try { if (typeof renderClubList === 'function') renderClubList(); } catch(_){}
      })();

      // Robust placeholder generator using pravatar (or fallback to unsplash avatars)
      function placeholderAvatar(i){
        const n = (i % 70) + 1; // 1..70
        return 'https://i.pravatar.cc/72?img=' + n;
      }

      // Ensure clubs and selected club exist
      if (window.clubs && Array.isArray(window.clubs)) {
        window.clubs.forEach(function(c, idx){
          if (!Array.isArray(c.members) || c.members.length < 6) {
            const list = [];
            for (let i=0;i<8;i++) list.push(placeholderAvatar(idx*8+i));
            c.members = list;
          }
        });
      }

      // Fix images on error (network/CORS)
      document.querySelectorAll('.member-avatar img').forEach(function(img, i){
        img.addEventListener('error', function(){
          img.src = placeholderAvatar(i);
        }, { once: true });
      });

      // If renderOrbitAvatars exists, re-render for current selection
      var selected = (typeof selectedClubKey !== 'undefined' && selectedClubKey) ?
        (window.clubs || []).find(function(c){ return c.key === selectedClubKey; }) :
        (window.clubs || [])[0];
      if (typeof renderOrbitAvatars === 'function' && selected) {
        renderOrbitAvatars(selected);
      }

      // Ensure orbit element has dimensions for correct placement
      var orbit = document.getElementById('members-orbit');
      if (orbit && (!orbit.clientWidth || orbit.clientWidth < 100)) {
        orbit.style.width = '260px';
        orbit.style.height = '260px';
      }
    } catch (e) { /* no-op */ }
  });
</script>
@endpush
