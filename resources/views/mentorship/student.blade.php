<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mentorship - Explore Programs</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
</head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <div class="main-content">
      <div style="flex:1;">
        <section class="card pad" style="margin-bottom:1rem;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
            <h2>Your Enrolled Programs</h2>
          </div>
          <div class="programs-grid" style="margin-top:8px;">
            @forelse(($myPrograms ?? collect()) as $p)
              <div class="program-card">
                <div class="title">{{ $p->title }}</div>
                <div class="meta">Mentor: {{ $p->mentor->name ?? '—' }} • {{ $p->duration_weeks ? $p->duration_weeks.'w' : 'Flexible' }}</div>
                <div class="actions">
                  <a class="btn" href="{{ route('mentorship.student.programs.show', $p) }}">View</a>
                </div>
              </div>
            @empty
              <div class="muted">You haven’t enrolled in any programs yet.</div>
            @endforelse
          </div>
        </section>
      </div>
      <aside class="sidebar" style="width:380px;">
        <div style="margin-bottom:1rem;">
          <h3>Available Programs</h3>
          <div class="form-row" style="margin:8px 0;">
            <input id="program-search" class="search-input" type="search" placeholder="Search programs by name" style="width:100%;">
          </div>
          <div id="available-list" class="programs-grid">
            @forelse($programs as $p)
              <div class="program-card" data-title="{{ strtolower($p->title) }}">
                <div class="title">{{ $p->title }}</div>
                <div class="meta">{{ $p->mentor->name ?? '—' }} • {{ $p->duration_weeks ? $p->duration_weeks.'w' : 'Flexible' }}</div>
                <div class="actions">
                  <form method="POST" action="{{ route('mentorship.programs.request', $p) }}" class="request-form" data-program-id="{{ $p->id }}">
                    @csrf
                    <input type="hidden" name="note" value="Interested in joining your program.">
                    <button class="btn primary request-btn" type="submit">Request</button>
                  </form>
                </div>
              </div>
            @empty
              <div class="muted">No approved programs yet.</div>
            @endforelse
          </div>
          <div style="margin-top:8px;">{{ $programs->links() }}</div>
        </div>
        <div>
          <h3>Your Pending Requests</h3>
          <div id="pending-list" class="programs-grid">
            @forelse(($myPending ?? collect()) as $req)
              <div class="program-card">
                <div class="title">{{ $req->program->title ?? '—' }}</div>
                <div class="meta">Mentor: {{ optional($req->program->mentor)->name ?? '—' }} • Applied: {{ $req->created_at->diffForHumans() }}</div>
              </div>
            @empty
              <div class="muted">No pending requests.</div>
            @endforelse
          </div>
        </div>
      </aside>
    </div>
  </div>
  <script>
    // Progressive enhancement: AJAX submit to avoid full refresh and show immediate status
    document.querySelectorAll('.request-form').forEach(form => {
      form.addEventListener('submit', async function(e){
        e.preventDefault();
        const btn = this.querySelector('.request-btn');
        btn.disabled = true; btn.textContent = 'Requesting...';
        try {
          const res = await fetch(this.action, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest', 'X-CSRF-TOKEN': this.querySelector('input[name=_token]').value, 'Accept':'application/json' }, body: new FormData(this), credentials: 'same-origin' });
          if (res.ok) {
            btn.textContent = 'Requested'; btn.style.background = '#10b981';
          } else {
            btn.disabled = false; btn.textContent = 'Request Mentorship'; alert('Could not send request. Please try again.');
          }
        } catch(err){
          btn.disabled = false; btn.textContent = 'Request Mentorship'; alert('Network error. Please try again.');
        }
      });
    });

    // Search filter for available programs
    const searchInput = document.getElementById('program-search');
    if (searchInput) {
      searchInput.addEventListener('input', function(){
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('#available-list .program-card').forEach(card => {
          const title = card.getAttribute('data-title') || '';
          card.style.display = (q === '' || title.includes(q)) ? '' : 'none';
        });
      });
    }
  </script>
</body>
</html>
