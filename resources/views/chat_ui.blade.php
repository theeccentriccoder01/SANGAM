<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script>window.APP_USER_ID = {{ auth()->check() ? auth()->id() : 'null' }};</script>
  <title>Messages</title>
  <link rel="stylesheet" href="{{ asset('css/social/college-dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/chat_ui.css') }}">
  <!-- Recreated design without Tailwind: custom utilities + semantic classes -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>


</head>
<body>
  @include('components.social.header')
  <div class="app-shell chat-with-header">
    <!-- LEFT SIDEBAR -->
    <div class="panel sidebar">
      <div class="sidebar-top">
        <div class="panel-header">Chats</div>
        <div class="chat-search"><input id="chatSearch" type="text" placeholder="Search chats" /></div>
        <ul id="chatList"></ul>
        <!-- Incoming follow requests -->
        <div id="followRequestsContainer" class="follow-requests">
    <strong>Requests <span id="requestsCount" class="requests-badge" style="display:none"></span></strong>
          <div id="followRequestsList" style="margin-top:6px;"></div>
        </div>
      </div>
      <div class="people-footer sidebar-bottom">
        <div class="people-header" style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
          <h3 style="margin:0;">People you might know</h3>
          <label for="hideConnectedToggle" style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;opacity:.85;cursor:pointer;user-select:none;">
            <input id="hideConnectedToggle" type="checkbox" style="accent-color: var(--primary);" />
            <span>Hide connected</span>
          </label>
        </div>
        <div id="peopleList" aria-live="polite" aria-busy="false"></div>
        <div id="peopleFooter" style="margin-top:.5rem;"></div>
      </div>
    </div>
    <!-- CENTER CHAT -->
  <div class="panel chat">
      <div class="chat-header">
        <a href="#" id="chatHeaderProfileLink">
          <img id="chatHeaderAvatar" src="Shoolini Social/images/profile-pic.png" alt="Avatar" onerror="this.onerror=null;this.src='Shoolini Social/images/profile-pic.png'" />
          <h2 id="chatHeaderName">Chat</h2>
        </a>
        <button type="button" id="themeToggle" class="theme-toggle" aria-label="Toggle dark mode">🌙</button>
      </div>
      <div id="messageList" class="chat-wallpaper"></div>
      <form id="messageForm" autocomplete="off">
        <button type="button" title="Emoji" class="icon-btn">😊</button>
        <button type="button" title="Attach" class="icon-btn">📎</button>
        <input id="messageInput" type="text" placeholder="Type a message..." required />
        <button type="submit" title="Send" class="send-btn"><span class="send-icon">&#10148;</span></button>
      </form>
    </div>
  <!-- RIGHT PANEL (communities by default, toggles to profile) -->
  <div class="panel profile" id="profilePanelContainer">
      <div id="rightProfilePanel" style="flex:1; overflow-y:auto;">
        <div class='ph' style="padding:1.1rem 1.2rem .9rem;">
          <div class='ph-name' style='font-size:1.05rem;display:flex;align-items:center;gap:.45rem;justify-content:space-between;'>
            <div>Communities <span id="communitiesJoinedCount" style='font-size:.65rem;font-weight:600;opacity:.6;'>0 joined</span></div>
            <button id="toggleCreateCommunity" type="button" class="btn-effect" aria-controls="createCommunityForm" aria-expanded="false" style="background:linear-gradient(135deg,var(--primary),#3b82f6);color:#fff;border:0;padding:.45rem .75rem;font-size:.68rem;font-weight:600;border-radius:.6rem;cursor:pointer;">Create +</button>
          </div>
        </div>
        <div class='profile-body'>
          <form id="createCommunityForm" enctype="multipart/form-data" aria-hidden="true" style="display:none;background:var(--primary-light);padding:.75rem;border-radius:.75rem;margin:0 0 1rem 0;flex-direction:column;gap:.5rem;">
            <div style="font-weight:600;font-size:.9rem;">Create a community</div>
            <label style="display:flex;flex-direction:column;gap:.25rem;font-size:.8rem;">
              <span>Name</span>
              <input type="text" id="communityName" name="name" required maxlength="120" placeholder="e.g. Data Science Club" style="padding:.5rem .6rem;border:1px solid rgba(0,0,0,.1);border-radius:.5rem;" />
            </label>
            <label style="display:flex;flex-direction:column;gap:.25rem;font-size:.8rem;">
              <span>Description (optional)</span>
              <textarea id="communityDesc" name="description" maxlength="800" rows="2" placeholder="What is this community about?" style="padding:.5rem .6rem;border:1px solid rgba(0,0,0,.1);border-radius:.5rem;"></textarea>
            </label>
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
              <label style="display:flex;align-items:center;gap:.35rem;font-size:.8rem;">
                <input type="radio" name="coverMode" value="url" checked /> Use URL
              </label>
              <label style="display:flex;align-items:center;gap:.35rem;font-size:.8rem;">
                <input type="radio" name="coverMode" value="file" /> Upload file
              </label>
            </div>
            <div id="coverUrlWrap" style="display:block;">
              <label style="display:flex;flex-direction:column;gap:.25rem;font-size:.8rem;">
                <span>Cover Image URL (optional)</span>
                <input type="url" id="communityCover" name="cover_image" maxlength="255" placeholder="https://..." style="padding:.5rem .6rem;border:1px solid rgba(0,0,0,.1);border-radius:.5rem;" />
              </label>
            </div>
            <div id="coverFileWrap" style="display:none;">
              <label style="display:flex;flex-direction:column;gap:.25rem;font-size:.8rem;">
                <span>Cover Image File (optional)</span>
                <input type="file" id="communityCoverFile" name="cover_image_file" accept="image/*" style="padding:.35rem .4rem;border:1px solid rgba(0,0,0,.1);border-radius:.5rem;background:#fff;" />
                <small class="muted">JPG, PNG, WEBP, GIF up to 2MB</small>
              </label>
            </div>
            <div style="display:flex;gap:.5rem;align-items:center;">
              <button type="submit" class="btn-effect" style="background:linear-gradient(135deg,var(--primary),#3b82f6);color:#fff;border:0;padding:.55rem .9rem;font-size:.7rem;font-weight:600;border-radius:.7rem;cursor:pointer;">Create</button>
              <span id="createCommunityHint" class="muted" style="font-size:.75rem;opacity:.8;">Owner membership is pending until approval.</span>
            </div>
          </form>
          <h4 style='margin-top:0;'>Joined</h4>
          <div id="communitiesJoinedList" style='display:flex;flex-direction:column;gap:.6rem;' aria-live="polite"></div>
          <h4>Recommended</h4>
          <div id="communitiesRecommendedList" style='display:flex;flex-direction:column;gap:.55rem;' aria-live="polite"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile bottom navigation (hidden on larger screens) -->
  <div class="mobile-nav-bar" id="mobileNav" style="display:none;">
    <button data-view="sidebar" class="active" aria-label="Chats">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      <span>Chats</span>
    </button>
    <button data-view="communities" aria-label="Communities">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M2 21c1-4 5-7 10-7s9 3 10 7"/></svg>
      <span>Communities</span>
    </button>
    <button data-view="people" aria-label="People you might know">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      <span>People</span>
    </button>
  </div>

  <!-- Lightbox overlay for shared images -->
  <div id="lightbox" class="hidden fixed inset-0 bg-black/80 z-50 items-center justify-center">
    <button id="lightboxClose" class="absolute top-4 right-4 text-white text-2xl">✕</button>
    <button id="lightboxPrev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-3xl">‹</button>
    <img id="lightboxImage" class="max-h-[80vh] max-w-[90vw] rounded shadow" alt="Preview" />
    <button id="lightboxNext" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-3xl">›</button>
  </div>


  <script src="{{ asset('js/chat_ui.js') }}"></script>
</body>
</html>
