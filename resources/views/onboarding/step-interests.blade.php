@php($user = $user ?? auth()->user())
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Onboarding - Interests</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background:#f7f7fb; margin:0; }
    .wrap { max-width:720px; margin:40px auto; background:#fff; border-radius:12px; padding:24px; box-shadow:0 10px 30px rgba(0,0,0,0.06); }
    .h { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
    .title { font-weight:700; font-size:20px; }
    .progress { color:#6b7280; font-size:14px; }
    label { display:block; font-size:12px; color:#374151; margin-bottom:6px; }
    textarea, input[type="text"] { width:100%; padding:10px 12px; border:1px solid #e5e7eb; border-radius:8px; font-size:14px; }
    .row { margin-top:16px; display:flex; gap:12px; }
    .btn { padding:12px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
    .primary { background:#dc143c; color:#fff; }
    .secondary { background:#f3f4f6; color:#111827; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="h">
      <div class="title">Step 3 of {{ $maxStep }} — Interests</div>
      <div class="progress">Profile {{ (int)($user->profile_completion_percentage ?? 0) }}%</div>
    </div>
    <form method="POST" action="{{ route('onboarding.save', 3) }}">
      @csrf
      <div>
        <label for="skills">Skills (comma separated)</label>
        <input id="skills" name="skills" type="text" value="{{ old('skills', $user->skills) }}" placeholder="e.g. Java, Public Speaking, Marketing" />
      </div>
      <div style="margin-top:12px;">
        <label><input type="checkbox" name="open_to_networking" value="1" @checked(old('open_to_networking', $user->open_to_networking)) /> Open to networking</label>
      </div>
      <div style="margin-top:8px;">
        <label><input type="checkbox" name="willing_to_mentor" value="1" @checked(old('willing_to_mentor', $user->willing_to_mentor)) /> Willing to mentor</label>
      </div>
      <div style="margin-top:8px;">
        <label><input type="checkbox" name="open_to_job_referrals" value="1" @checked(old('open_to_job_referrals', $user->open_to_job_referrals)) /> Open to job referrals</label>
      </div>
      @if($errors->any())
        <div style="color:#b91c1c; margin-top:8px;">{{ $errors->first() }}</div>
      @endif
      <div class="row">
        <a class="btn secondary" href="{{ route('onboarding.finish') }}">Skip</a>
        <button class="btn primary" type="submit">Save & Finish</button>
      </div>
    </form>
  </div>
</body>
</html>
