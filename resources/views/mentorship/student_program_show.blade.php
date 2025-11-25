<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Details</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <h1 style="margin:1rem 0;">{{ $program->title }}</h1>
    <section class="card pad">
      <div class="muted">Mentor: {{ $program->mentor->name ?? '—' }} • Mode: {{ $program->mode }} • Started: {{ $program->created_at->format('M d, Y') }}</div>
      <div style="margin-top:8px;">
        <p>{{ $program->description }}</p>
        <div class="muted" style="margin-top:8px;">Faculty: {{ $program->faculty ?? '—' }} • Topic: {{ $program->topic ?? '—' }} • Duration: {{ $program->duration_weeks ? $program->duration_weeks.' weeks' : '—' }} • Hours/Week: {{ $program->hours_per_week ?? '—' }} • Cohort: {{ $program->cohort_size ?? 0 }}</div>
      </div>
    </section>
    <section class="card pad" style="margin-top:12px;">
      <h3>Your Cohort</h3>
      <div class="programs-grid" style="margin-top:8px;">
        @forelse($peers as $req)
          <div class="program-card">
            <div class="title">{{ $req->student->name }}</div>
            <div class="meta">{{ $req->student->current_course ?? $req->student->department ?? '—' }} • {{ $req->student->current_city ?? '—' }}</div>
          </div>
        @empty
          <div class="muted">No peers visible yet.</div>
        @endforelse
      </div>
    </section>
  </div>
</body>
</html>
