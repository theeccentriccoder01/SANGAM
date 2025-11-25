<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Program</title>
  <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
  <link href="{{ asset('css/mentorship.css') }}" rel="stylesheet">
</head>
<body>
  @include('components.social.header')
  <div class="mentorship-page container">
    <h1 style="margin: 1rem 0;">Edit Mentorship Program</h1>
    @if ($errors->any())
      <div class="alert alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <section class="card pad">
      <form method="POST" action="{{ route('mentorship.programs.update', $program) }}">
        @csrf
        @method('PUT')
        <div class="grid-2">
          <label>Title<input type="text" name="title" value="{{ old('title', $program->title) }}" required maxlength="255"></label>
          <label>Mode
            <select name="mode" required>
              @foreach(['Online','On-campus','Both'] as $m)
                <option value="{{ $m }}" @selected(old('mode', $program->mode) === $m)>{{ $m }}</option>
              @endforeach
            </select>
          </label>
          <label>Faculty <input type="text" name="faculty" value="{{ old('faculty', $program->faculty) }}" maxlength="255"></label>
          <label>Topic <input type="text" name="topic" value="{{ old('topic', $program->topic) }}" maxlength="255"></label>
          <label>Duration (weeks) <input type="number" name="duration_weeks" value="{{ old('duration_weeks', $program->duration_weeks) }}" min="1" max="52"></label>
          <label>Hours/Week <input type="number" name="hours_per_week" value="{{ old('hours_per_week', $program->hours_per_week) }}" min="1" max="40"></label>
          <label>Capacity <input type="number" name="capacity" value="{{ old('capacity', $program->capacity) }}" min="1" max="500"></label>
          <label>Tags (comma-separated)
            @php $tags = is_array($program->tags) ? implode(',', $program->tags) : ($program->tags ?? '') @endphp
            <input type="text" name="tags" value="{{ old('tags', $tags) }}" placeholder="e.g. AI, Resume, Interviews">
          </label>
        </div>
        <label>Description<textarea name="description" rows="5" placeholder="Describe your program (topics, expectations, schedule)">{{ old('description', $program->description) }}</textarea></label>
        <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:12px;">
          <a class="btn ghost" href="{{ route('mentorship.mentor') }}">Cancel</a>
          <button class="btn primary" type="submit">Save Changes</button>
        </div>
      </form>
    </section>
  </div>
</body>
</html>
