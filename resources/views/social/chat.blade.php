{{-- SAA Social Chat UI --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Messages</title>
  <!-- Use site stylesheet to inherit fonts/colors so chat blends in -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <!-- Load Tailwind CSS from CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1876f2',
            primaryLight: '#edf2fc',
            bg: '#efefef',
            bubbleIn: '#ffffff',
            bubbleOut: '#edf2fc',
            badge: '#f21818',
            textDark: '#212121',
            textMuted: '#626262'
          }
        }
      }
    }
  </script>
  <style>
    .chat-wallpaper { background-color: #ffffff; background-repeat: repeat; }
    .dark-theme .chat-wallpaper { background-color: #0e0f12; }
    .shared-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(96px, 1fr)); gap: 8px; }
    .shared-tile { position: relative; width: 100%; padding-bottom: 100%; border-radius: 0.5rem; overflow: hidden; background: #edf2fc; border: 1px solid #e5e7eb; }
    .dark-theme .shared-tile { border-color: #374151; }
    .shared-tile img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
    .ripple { position: absolute; border-radius: 9999px; transform: scale(0); pointer-events: none; background-color: currentColor; opacity: 0.25; animation: ripple 520ms ease-out; }
    @keyframes ripple { to { transform: scale(4); opacity: 0; } }

    /* People list polish */
    .connected-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #166534; background: #dcfce7; border: 1px solid #86efac; padding: 2px 8px; border-radius: 9999px; }
    .connected-badge::before { content: ''; width: 8px; height: 8px; background: #22c55e; border-radius: 9999px; display: inline-block; }
    /* Skeleton loader */
    .skeleton-row { display: flex; align-items: center; gap: 10px; padding: 6px 0; }
    .skeleton-avatar, .skeleton-line { position: relative; overflow: hidden; background: #e5e7eb; }
    .dark-theme .skeleton-avatar, .dark-theme .skeleton-line { background: #374151; }
    .skeleton-avatar { width: 40px; height: 40px; border-radius: 9999px; flex-shrink: 0; }
    .skeleton-line { height: 10px; border-radius: 6px; }
    .skeleton-line.short { width: 40%; }
    .skeleton-line.long { width: 70%; margin-bottom: 6px; }
    .skeleton-shimmer::after { content: ''; position: absolute; inset: 0; transform: translateX(-100%);
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent); animation: shimmer 1.2s infinite; }
    @keyframes shimmer { 100% { transform: translateX(100%); } }
  </style>
</head>
<body class="bg-bg text-textDark">
  <!-- ...existing chat_Ui.html body content... -->
  <div class="flex h-screen w-screen m-0 p-0">
    <div class="relative flex flex-col basis-[28vw] max-w-[28vw] bg-white rounded-l-2xl shadow-xl h-[80vh] my-10 overflow-hidden border-r border-primaryLight">
      <div class="px-6 py-4 border-b border-primaryLight text-primary text-xl font-bold tracking-wider">Chats</div>
      <div class="px-5 py-3 border-b border-primaryLight bg-white">
        <input id="chatSearch" type="text" placeholder="Search chats" class="w-full px-3 py-2 rounded-full bg-primaryLight text-textDark placeholder-textMuted focus:ring-2 focus:ring-primary/30 outline-none" />
      </div>
      <ul id="chatList" class="flex-1 overflow-y-auto bg-white"></ul>
      <div class="absolute left-0 right-0 bottom-0 bg-white border-t border-primaryLight px-6 py-4">
        <div class="flex items-center justify-between mb-2">
          <div class="text-primary font-bold tracking-wide">People you might know</div>
          <label for="hideConnectedToggle" class="flex items-center gap-2 text-sm text-textMuted cursor-pointer select-none">
            <input id="hideConnectedToggle" type="checkbox" class="accent-primary" />
            <span>Hide connected</span>
          </label>
        </div>
        <div id="peopleList" class="flex flex-col gap-2" aria-live="polite" aria-busy="false"></div>
        <div id="peopleFooter" class="mt-2"></div>
      </div>
    </div>
    <div class="flex flex-col flex-1 bg-white border-x border-primaryLight rounded-none md:rounded-r-2xl shadow-xl my-10">
      <div class="px-6 py-4 border-b border-primaryLight flex items-center gap-3 bg-gradient-to-r from-primaryLight to-white text-textDark">
        <a href="#" id="chatHeaderProfileLink" class="flex items-center gap-3 rounded-lg px-2 py-1 hover:bg-black/5 transition">
          <img id="chatHeaderAvatar" class="h-10 w-10 rounded-full object-cover border-2 border-primary/20" src="{{ asset('images/profile-pic.png') }}" alt="Avatar" onerror="this.onerror=null;this.src='{{ asset('images/profile-pic.png') }}'" />
          <h2 id="chatHeaderName" class="m-0 cursor-pointer text-textDark font-semibold tracking-wide truncate">Chat</h2>
        </a>
      </div>
      <div id="messageList" class="flex-1 overflow-y-auto p-5 pb-24 flex flex-col chat-wallpaper"></div>
      <form id="messageForm" autocomplete="off" class="flex items-center gap-2 border-t border-primaryLight p-4 bg-white rounded-b-2xl">
        <button type="button" title="Emoji" class="h-10 w-10 rounded-full text-textMuted hover:bg-primaryLight flex items-center justify-center text-xl">😊</button>
        <button type="button" title="Attach" class="h-10 w-10 rounded-full text-textMuted hover:bg-primaryLight flex items-center justify-center text-xl">📎</button>
        <input id="messageInput" type="text" placeholder="Type a message..." required class="flex-1 px-4 py-3 bg-primaryLight text-textDark rounded-full outline-none text-base shadow-sm placeholder-textMuted focus:ring-2 focus:ring-primary/30 focus:bg-white" />
        <button type="submit" title="Send" class="h-11 w-11 bg-primary text-white rounded-full border-0 flex items-center justify-center text-xl shadow-sm hover:bg-[#0f5ed8] transition">
          <span class="send-icon">&#10148;</span>
        </button>
      </form>
    </div>
    <div class="flex flex-col basis-[28vw] max-w-[28vw] bg-white rounded-r-2xl shadow-xl h-[80vh] my-10 overflow-hidden border-l border-primaryLight">
      <div id="rightProfilePanel" class="flex-1 overflow-y-auto"></div>
    </div>
  </div>
  <!-- Lightbox overlay for shared images -->
  <div id="lightbox" class="hidden fixed inset-0 bg-black/80 z-50 items-center justify-center">
    <button id="lightboxClose" class="absolute top-4 right-4 text-white text-2xl">✕</button>
    <button id="lightboxPrev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-3xl">‹</button>
    <img id="lightboxImage" class="max-h-[80vh] max-w-[90vw] rounded shadow" alt="Preview" />
    <button id="lightboxNext" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-3xl">›</button>
  </div>
  <script>
    // ...existing chat_Ui.html JS code...
    // (Paste the full script block from the attachment here)
  </script>
</body>
</html>
