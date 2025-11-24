@php($user = $user ?? auth()->user())
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Onboarding - Education/Role</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background:#f7f7fb; margin:0; }
    .wrap { max-width:720px; margin:40px auto; background:#fff; border-radius:12px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.06); }
    .h { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    .title { font-weight:700; font-size:20px; }
    .progress { color:#6b7280; font-size:14px; }
    .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .grid .full { grid-column:1 / -1; }
    label { display:block; font-size:12px; color:#374151; margin-bottom:6px; }
    input, select { width:100%; padding:10px 12px; border:1px solid #e5e7eb; border-radius:8px; font-size:14px; }
    .row { margin-top:16px; display:flex; gap:12px; }
    .btn { padding:12px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
    .primary { background:#dc143c; color:#fff; }
    .secondary { background:#f3f4f6; color:#111827; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="h">
      <div class="title">Step 2 of {{ $maxStep }} — Education / Role</div>
      <div class="progress">Profile {{ (int)($user->profile_completion_percentage ?? 0) }}%</div>
    </div>
    <form method="POST" action="{{ route('onboarding.save', 2) }}">
      @csrf
      <div class="grid">
        <div>
          <label for="user_type">I am a</label>
          <select id="user_type" name="user_type" required>
            @foreach(['student','alumni','faculty'] as $t)
              <option value="{{ $t }}" @selected(old('user_type', $user->user_type) === $t)>{{ ucfirst($t) }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="department">Department</label>
          <input id="department" name="department" type="text" value="{{ old('department', $user->department) }}" />
        </div>
        <div>
          <label for="degree">Degree</label>
          <input id="degree" name="degree" type="text" value="{{ old('degree', $user->degree) }}" />
        </div>
        <div>
          <label for="course">Course</label>
          <input id="course" name="course" type="text" value="{{ old('course', $user->course) }}" />
        </div>
        <div>
          <label for="year_of_graduation">Graduation Year</label>
          <input id="year_of_graduation" name="year_of_graduation" type="number" min="1950" max="{{ date('Y') + 10 }}" value="{{ old('year_of_graduation', $user->year_of_graduation) }}" />
        </div>
        <div>
          <label for="company_name">Company (optional)</label>
          <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $user->company_name) }}" />
        </div>
        <div>
          <label for="job_title">Job Title (optional)</label>
          <input id="job_title" name="job_title" type="text" value="{{ old('job_title', $user->job_title) }}" />
        </div>
      </div>
      @if($errors->any())
        <div style="color:#b91c1c; margin-top:8px;">{{ $errors->first() }}</div>
      @endif
      <div class="row">
        <a class="btn secondary" href="{{ route('onboarding.finish') }}">Skip</a>
        <button class="btn primary" type="submit">Save & Continue</button>
      </div>
    </form>
  </div>
</body>
</html>
