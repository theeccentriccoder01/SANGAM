<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mentorship - Mentor Console</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
</head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <h1 style="margin: 1rem 0;">Your Mentorship Programs</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="programs-header">
      <h2>Your Mentorship Programs</h2>
      <button class="btn primary" type="button" id="open-create-program">Generate New Program</button>
    </div>
    <section class="card pad">
      <div class="programs-grid">
        @forelse(($approvedPrograms ?? collect()) as $p)
          <div class="program-card">
            <div class="title">{{ $p->title }}</div>
            <div class="meta">Opened: {{ $p->created_at->format('M d, Y') }}</div>
            <div class="actions">
              <a class="btn" href="{{ route('mentorship.programs.show', $p) }}">View</a>
            </div>
          </div>
        @empty
          <div class="muted">No approved programs yet.</div>
        @endforelse
      </div>
    </section>

    <!-- Modal: Create Program -->
    <div class="modal-backdrop" id="create-program-backdrop">
      <div class="modal">
        <h3>Create Mentorship Program</h3>
        <p>Fill the details below and submit for admin approval.</p>
        <form method="POST" action="{{ route('mentorship.programs.store') }}">
          @csrf
          <div class="grid-2">
            <label>Title<input type="text" name="title" required maxlength="255"></label>
            <label>Mode
              <select name="mode" required>
                <option>Online</option>
                <option>On-campus</option>
                <option>Both</option>
              </select>
            </label>
            <label>Faculty <input type="text" name="faculty" maxlength="255"></label>
            <label>Topic <input type="text" name="topic" maxlength="255"></label>
            <label>Duration (weeks) <input type="number" name="duration_weeks" min="1" max="52"></label>
            <label>Hours / week <input type="number" name="hours_per_week" min="1" max="40"></label>
            <label>Capacity <input type="number" name="capacity" min="1" max="500"></label>
            <label class="full">Description<textarea name="description" rows="4" maxlength="2000"></textarea></label>
            <label class="full">Tags (comma separated)<input type="text" name="tags[]" placeholder="e.g., ML, Resume, Interviews"></label>
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-secondary" id="cancel-create-program">Cancel</button>
            <button type="submit" class="btn-primary">Submit for Approval</button>
          </div>
        </form>
      </div>
    </div>

    <div style="margin-top:1rem;">
      <h2>Your Pending Programs</h2>
    </div>
    <section class="card pad">
      <div class="programs-grid">
        @forelse(($pendingPrograms ?? collect()) as $p)
          <div class="program-card">
            <div class="title">{{ $p->title }}</div>
            <div class="meta">Submitted: {{ $p->created_at->format('M d, Y') }} • Status: {{ ucfirst($p->status) }}</div>
            <div class="actions">
              <a class="btn" href="{{ route('mentorship.programs.edit', $p) }}">Edit</a>
            </div>
          </div>
        @empty
          <div class="muted">No pending programs.</div>
        @endforelse
      </div>
    </section>

    <section class="card pad">
      <h2>Incoming Requests</h2>
      @forelse($incoming as $r)
          <div class="request-row" data-request-id="{{ $r->id }}">
          <div class="row" style="display:flex;align-items:center;gap:8px;">
            <img loading="lazy" src="{{ $r->student->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $r->student->name }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
            <div>
              <div><strong>{{ $r->student->name }}</strong> → {{ optional($r->program)->title }}</div>
              <div class="muted">{{ $r->created_at->diffForHumans() }}</div>
            </div>
          </div>
            <form method="POST" action="{{ route('mentorship.requests.respond', $r) }}" class="respond-form" style="display:flex;gap:8px;">
            @csrf
            <button name="action" value="accept" class="btn primary" type="submit">Accept</button>
            <button name="action" value="reject" class="btn ghost" type="submit">Reject</button>
          </form>
        </div>
      @empty
        <p class="muted">No incoming requests.</p>
      @endforelse
    <script>
      // Handle close via AJAX for quick feedback
      document.querySelectorAll('.close-form').forEach(f => {
        f.addEventListener('submit', async function(e){
          e.preventDefault();
          const btn = this.querySelector('button');
          btn.disabled = true; btn.textContent = 'Closing...';
          try {
            const res = await fetch(this.action, { method:'POST', headers: { 'X-Requested-With':'XMLHttpRequest', 'X-CSRF-TOKEN': this.querySelector('input[name=_token]').value, 'Accept':'application/json' }, credentials:'same-origin' });
            if (res.ok) { location.reload(); } else { btn.disabled = false; btn.textContent = 'Close'; alert('Could not close program.'); }
          } catch(err){ btn.disabled = false; btn.textContent = 'Close'; alert('Network error.'); }
        })
      })
      // AJAX accept/reject to update UI without stale pending rows
      function getCookie(name){ const m = document.cookie.match(new RegExp('(?:^|; )'+name+'=([^;]*)')); return m ? decodeURIComponent(m[1]) : null; }
      function getCsrf(form){
        return (form.querySelector('input[name=_token]')?.value)
          || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
          || getCookie('XSRF-TOKEN');
      }
      document.querySelectorAll('.respond-form').forEach(form => {
        form.addEventListener('submit', async function(e){
          e.preventDefault();
          const submitter = e.submitter; // which button was clicked
          const fd = new FormData(this);
          if (submitter && submitter.name && submitter.value) {
            fd.append(submitter.name, submitter.value);
          }
          const row = this.closest('[data-request-id]');
          try {
            const token = getCsrf(this) || '';
            const url = this.getAttribute('action');
            const res = await fetch(url, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest', 'X-CSRF-TOKEN': token, 'X-XSRF-TOKEN': token, 'Accept':'application/json' }, body: fd, credentials: 'same-origin' });
            if (res.ok) {
              if (row) row.remove();
            } else {
              const text = await res.text();
              console.error('Respond failed', {status: res.status, statusText: res.statusText, body: text});
              alert('Action failed. Please refresh and try again.');
            }
          } catch(err){ console.error('Respond exception', err); alert('Network error. Please try again.'); }
        });
      });
    </script>
    </section>
  </div>
    <script src="{{ asset('js/mentorship.js') }}" defer></script>
</body>
<script>
  (function(){
    const openBtn = document.getElementById('open-create-program');
    const cancelBtn = document.getElementById('cancel-create-program');
    const backdrop = document.getElementById('create-program-backdrop');
    if (openBtn && backdrop) openBtn.addEventListener('click', () => { backdrop.style.display = 'flex'; });
    if (cancelBtn && backdrop) cancelBtn.addEventListener('click', () => { backdrop.style.display = 'none'; });
    if (backdrop) backdrop.addEventListener('click', (e) => { if(e.target === backdrop){ backdrop.style.display = 'none'; } });
  })();
</script>
</html>
