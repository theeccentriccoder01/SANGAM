<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Overview</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
</head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <h1 style="margin:1rem 0;">{{ $program->title }}</h1>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <section class="card pad">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
        <div class="muted">Mode: {{ $program->mode }} • Opened: {{ $program->created_at->format('M d, Y') }} • Status: {{ $program->is_closed ? 'Closed' : ucfirst($program->status) }}</div>
        <div style="display:flex;gap:8px;">
          <a class="btn" href="{{ route('mentorship.programs.edit', $program) }}">Edit</a>
          <a class="btn" href="{{ route('mentorship.programs.students', $program) }}">Students</a>
          @if(!$program->is_closed)
          <form method="POST" action="{{ route('mentorship.programs.close', $program) }}">@csrf<button class="btn ghost" type="submit">Close Program</button></form>
          @endif
          <form method="POST" action="{{ route('mentorship.programs.destroy', $program) }}" onsubmit="return confirm('Delete this program?');">@csrf @method('DELETE')<button class="btn ghost" type="submit">Delete</button></form>
        </div>
      </div>
      <div style="margin-top:10px;">
        <p>{{ $program->description }}</p>
        <div class="muted" style="margin-top:8px;">Faculty: {{ $program->faculty ?? '—' }} • Topic: {{ $program->topic ?? '—' }} • Duration: {{ $program->duration_weeks ? $program->duration_weeks.' weeks' : '—' }} • Hours/Week: {{ $program->hours_per_week ?? '—' }} • Capacity: {{ $program->capacity ?? '—' }}</div>
      </div>
    </section>

    <section class="card pad" style="margin-top:12px;">
      <h3>Requests & Cohort</h3>
      <div class="grid-2" style="margin-top:8px;">
        <div>
          <h4>Pending Requests ({{ $program->pending_count ?? 0 }})</h4>
          @forelse($pending as $req)
            <div class="program-row">
              <div style="display:flex;align-items:center;gap:8px;">
                <img loading="lazy" src="{{ $req->student->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $req->student->name }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                <div>
                  <div><strong>{{ $req->student->name }}</strong></div>
                  <div class="muted">{{ $req->student->current_course ?? $req->student->department ?? '—' }} • {{ $req->student->current_city ?? '—' }}</div>
                </div>
              </div>
              <div style="display:flex;gap:8px;">
                <form method="POST" action="{{ route('mentorship.requests.respond', $req) }}">@csrf<button class="btn primary" name="action" value="accept" type="submit">Accept</button></form>
                <form method="POST" action="{{ route('mentorship.requests.respond', $req) }}">@csrf<button class="btn ghost" name="action" value="reject" type="submit">Reject</button></form>
              </div>
            </div>
          @empty
            <p class="muted">No pending requests.</p>
          @endforelse
        </div>
        <div>
          <h4>Accepted Students ({{ $program->accepted_count ?? 0 }})</h4>
          @forelse($accepted as $req)
            <div class="program-row">
              <div style="display:flex;align-items:center;gap:8px;">
                <img loading="lazy" src="{{ $req->student->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $req->student->name }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                <div>
                  <div><strong>{{ $req->student->name }}</strong></div>
                  <div class="muted">{{ $req->student->current_course ?? $req->student->department ?? '—' }} • {{ $req->student->current_city ?? '—' }}</div>
                </div>
              </div>
              <div>
                <a class="btn" href="{{ route('mentorship.programs.students', $program) }}">Full list</a>
              </div>
            </div>
          @empty
            <p class="muted">No accepted students yet.</p>
          @endforelse
        </div>
      </div>
    </section>
  </div>
</body>
</html>
