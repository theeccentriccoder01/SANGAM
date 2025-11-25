<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Students</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
</head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <h1 style="margin: 1rem 0;">{{ $program->title }} — Students</h1>
    <section class="card pad">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px; margin-bottom:8px;">
        <div class="muted">Mode: {{ $program->mode }} • Capacity: {{ $program->capacity ?? '—' }} • Accepted: {{ $program->requests()->where('status','accepted')->count() }}</div>
        <div style="display:flex; gap:8px;">
          <a class="btn" href="{{ route('mentorship.programs.edit', $program) }}">Edit</a>
          @if(!$program->is_closed)
          <form method="POST" action="{{ route('mentorship.programs.close', $program) }}">@csrf<button class="btn ghost" type="submit">Close Program</button></form>
          @endif
          <form method="POST" action="{{ route('mentorship.programs.destroy', $program) }}" onsubmit="return confirm('Delete this program? This will remove all requests.');">@csrf @method('DELETE')<button class="btn ghost" type="submit">Delete</button></form>
        </div>
      </div>
      <div class="grid-2">
        <div>
          <h3>Accepted Students</h3>
          @forelse($accepted as $req)
            <div class="program-row">
              <div class="row" style="display:flex;align-items:center;gap:10px;">
                <img loading="lazy" src="{{ $req->student->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $req->student->name }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                <div>
                  <div><strong>{{ $req->student->name }}</strong></div>
                  <div class="muted">{{ $req->student->current_course ?? $req->student->department ?? '—' }} • {{ $req->student->current_city ?? '—' }}</div>
                </div>
              </div>
              <div><button class="btn" data-mini-profile data-student-id="{{ $req->student->id }}" type="button">View Profile</button></div>
            </div>
          @empty
            <p class="muted">No accepted students yet.</p>
          @endforelse
        </div>
        <div>
          <h3>Pending Requests</h3>
          @forelse($pending as $req)
            <div class="program-row">
              <div class="row" style="display:flex;align-items:center;gap:10px;">
                <img loading="lazy" src="{{ $req->student->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $req->student->name }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                <div>
                  <div><strong>{{ $req->student->name }}</strong></div>
                  <div class="muted">{{ $req->student->current_course ?? $req->student->department ?? '—' }} • {{ $req->student->current_city ?? '—' }}</div>
                </div>
              </div>
              <div style="display:flex;gap:8px;">
                <button class="btn" data-mini-profile data-student-id="{{ $req->student->id }}" type="button">View Profile</button>
                <form method="POST" action="{{ route('mentorship.requests.respond', $req) }}">@csrf<button class="btn primary" name="action" value="accept" type="submit">Accept</button></form>
                <form method="POST" action="{{ route('mentorship.requests.respond', $req) }}">@csrf<button class="btn ghost" name="action" value="reject" type="submit">Reject</button></form>
              </div>
            </div>
          @empty
            <p class="muted">No pending requests.</p>
          @endforelse
        </div>
      </div>
    </section>
    <div class="modal-backdrop" id="mini-backdrop" style="display:none;">
      <div class="modal">
        <div id="mini-content">Loading…</div>
        <div style="text-align:right; margin-top:10px;"><button class="btn" type="button" id="mini-close">Close</button></div>
      </div>
    </div>
  </div>
  <script>
    document.querySelectorAll('[data-mini-profile]').forEach(btn => {
      btn.addEventListener('click', async () => {
        const id = btn.getAttribute('data-student-id');
        const res = await fetch(`{{ url('/mentorship/students') }}/${id}/mini`, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept':'application/json' }, credentials: 'same-origin' });
        if (res.ok) {
          const data = await res.json();
          const html = `<div style="display:flex;gap:10px;align-items:center;"><img src="${data.avatar}" alt="${data.name}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;"><div><div><strong>${data.name}</strong></div><div class=muted>${data.department ?? ''} ${data.course ? '• ' + data.course : ''} ${data.current_city ? '• ' + data.current_city : ''}</div></div></div><div style=\"margin-top:8px;\">${data.bio ?? ''}</div>`;
          document.getElementById('mini-content').innerHTML = html;
          document.getElementById('mini-backdrop').style.display = 'flex';
        }
      })
    })
    document.getElementById('mini-close').addEventListener('click', ()=>{
      document.getElementById('mini-backdrop').style.display = 'none';
    });
  </script>
</body>
</html>
