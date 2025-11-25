@php($pageTitle = 'Placements – Dashboard')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $pageTitle }}</title>

  {{-- Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet"/>

  {{-- App CSS --}}
  <link rel="stylesheet" href="{{ asset('css/placements.css') }}">
</head>
<body>
  <div class="container">
    <!-- LEFT (Shoolini-themed) -->
    <aside class="sidebar">
      <div class="su-crest"><span>S</span></div>
      <div class="su-tag">Shoolini Univ.</div>
      <div class="su-divider"></div>

      <div class="sidebar-content">
        <button id="search-btn" class="search-icon" title="Search">
          <svg height="22" viewBox="0 0 24 24" width="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </button>

        <div class="search-bar" id="search-bar">
          <input id="search-input" type="text" placeholder="Search students, company..." autocomplete="off">
        </div>

        <div class="filter-column" id="filter-column"></div>
      </div>
    </aside>

    <!-- MIDDLE -->
    <main class="main">
      <section class="hero">
        <div class="info">
          <h2 id="current-name">Aisha Verma</h2>
          <h4 id="current-meta">B.Tech CSE • 2025</h4>
          <p id="current-about">Placed as Software Engineer at Microsoft. Passionate about scalable systems and clean code.</p>
        </div>

        <div class="photo-wrap">
          {{-- default photo will be set via JS; CSS has a fallback image too --}}
          <div class="photo" id="current-photo"></div>
        </div>
      </section>

      <!-- Only TWO cards -->
      <section class="cards-section" id="cards-section"></section>
    </main>

    <!-- RIGHT -->
    <aside class="right-panel" id="student-list"></aside>
  </div>

  <div id="hover-popup" class="hover-popup"></div>
  <div id="celebrate" class="celebrate"></div>

  {{-- App JS --}}
  <script src="{{ asset('js/placements.js') }}" defer></script>
</body>
</html>
