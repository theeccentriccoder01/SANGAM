<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Event Calendar</title>
  <!-- Social header styles -->
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <!-- Calendar styles -->
  <link rel="stylesheet" href="{{ asset('cld/styles.css') }}" />
  <!-- Lucide Icons (used by social header) -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body>
  <div class="dashboard-container">
    @include('components.social.header')
    <div class="calendar-app">

  <main class="container">
    <section class="calendar-panel">
      <div class="nav">
        <div class="nav-left">
          <button id="prev" class="btn">◀</button>
          <button id="today" class="btn outline">Today</button>
          <button id="next" class="btn">▶</button>
        </div>
        <div class="month-title" id="monthTitle">October 2025</div>
        <div class="nav-right">
          <!-- search moved to sidebar -->
        </div>
      </div>

      <div class="calendar-card">
        <div class="weekdays">
          <div>Sun</div>
          <div>Mon</div>
          <div>Tue</div>
          <div>Wed</div>
          <div>Thu</div>
          <div>Fri</div>
          <div>Sat</div>
        </div>

        <div id="calendarGrid" class="grid"></div>
      </div>
    </section>

    <aside class="sidebar">
      <div class="sidebar-search card">
        <div class="search-wrap">
          <input id="search" class="search" placeholder="Search events" />
          <span class="search-icon" role="button" aria-label="Search">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="search-svg">
              <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79L20 21.5 21.5 20l-5.85-6z" fill="currentColor" />
            </svg>
          </span>
        </div>
      </div>

      <div class="card upcoming">
        <h4>UPCOMING</h4>
        <div id="upcomingList" class="upcoming-list collapsed">No upcoming events</div>
      </div>

      <div class="card legend">
        <h4>LEGEND</h4>
        <div class="legend-items">
          <span class="legend-pill work">Work</span>
          <span class="legend-pill study">Study</span>
          <span class="legend-pill personal">Personal</span>
          <span class="legend-pill sport">Sport</span>
          <span class="legend-pill other">Other</span>
        </div>
      </div>

      <div class="card today">
        <h4>TODAY</h4>
        <button id="seeAllToday" class="btn outline see-all" style="display:none">See all</button>
        <div id="todayList" class="today-list collapsed">No events today</div>
      </div>
    </aside>
  </main>

  <!-- Add/edit modal removed per user request -->
    </div>
  </div>
  <!-- Calendar script -->
  <script src="{{ asset('cld/script.js') }}"></script>
</body>
</html>