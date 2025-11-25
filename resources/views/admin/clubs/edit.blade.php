@extends('layouts.admin')
@section('content')
<div class="admin-head" style="margin-bottom:14px;">
  <h1 style="margin:0;">Edit Club</h1>
  <div style="margin-left:auto;"><a href="{{ route('admin.clubs.index') }}" class="btn" style="background:#374151;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:600;">Back</a></div>
  @if(session('success'))<div class="flash" style="margin-top:10px;"><strong>{{ session('success') }}</strong></div>@endif
  @if($errors->any())<div class="flash" style="border-color:#7f1d1d;background:#431317;color:#fecaca;margin-top:10px;">{{ $errors->first() }}</div>@endif
  <style>
    /* Centered card shell */
  .club-edit-shell { max-width: 1180px; margin: 12px auto 26px; }
  /* Remove outer card box so only the Club Details box shows */
  .club-edit-card { background:transparent; border:0; border-radius:0; padding:0; box-shadow:none; }
  .club-edit-title { margin:0; font-size:18px; font-weight:800; color:#e5e7eb; letter-spacing:.2px; }
  .club-edit-help { margin:0; font-size:12px; color:#94a3b8; }
  .club-section-banner { background:#0f172a; border:1px solid #334155; border-radius:12px; padding:12px 16px; width:100%; margin:0 0 12px; box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02); }
  .club-form-grid { display:grid; grid-template-columns: 1fr; gap:14px; column-gap:16px; width:100%; margin:16px 0 0; }
    .club-field { display:flex; flex-direction:column; gap:6px; }
    .club-label { font-size:12px; font-weight:700; color:#cbd5e1; letter-spacing:.4px; }
    .club-input, .club-textarea, .club-file { width:100%; padding:10px; border-radius:10px; border:1px solid #334155; background:#0f172a; color:#e5e7eb; }
    .club-textarea { min-height: 110px; }
    .club-checkbox { display:flex; align-items:center; gap:8px; }
    .media-preview { background:#0f172a; border:1px dashed #334155; border-radius:12px; padding:10px; display:flex; align-items:center; justify-content:center; min-height:84px; }
    .media-grid { display:grid; grid-template-columns: 1fr; gap:12px; }
    .gallery-grid { display:flex; flex-wrap:wrap; gap:8px; }
    .form-actions { display:flex; justify-content:center; margin-top:6px; }
    .btn-primary { background:#dc2626; border:none; padding:12px 18px; border-radius:12px; color:#fff; font-weight:800; cursor:pointer; box-shadow:0 8px 22px rgba(220,38,38,.25); }
    @media (min-width: 1024px) {
      .club-form-grid { grid-template-columns: minmax(560px, 1fr) 360px; align-items:start; }
      .span-2 { grid-column: 1 / span 2; }
      .media-grid { grid-template-columns: 1fr; }
    }
    @media (min-width: 1360px) {
      .club-form-grid { grid-template-columns: minmax(760px, 1fr) 420px; }
    }
  </style>
</div>

<div class="club-edit-shell">
  <div class="club-edit-card">
    <form action="{{ route('admin.clubs.update',$club) }}" method="POST" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="club-form-grid">
        <div class="club-section-banner span-2" style="margin-bottom:12px;">
          <div class="club-edit-title">Club Details</div>
          <p class="club-edit-help" style="margin-top:4px;">Fields marked required must be filled. Slug should be unique and URL-friendly.</p>
        </div>
        <!-- Left: textual fields -->
        <div class="left span-1">
          <div class="club-field">
            <label class="club-label">Name</label>
            <input class="club-input" type="text" name="name" value="{{ old('name',$club->name) }}" required>
          </div>
          <div class="club-field">
            <label class="club-label">Slug</label>
            <input class="club-input" type="text" name="slug" value="{{ old('slug',$club->slug) }}" required>
          </div>
          <div class="club-field">
            <label class="club-label">Faculty Name</label>
            <input class="club-input" type="text" name="faculty_name" value="{{ old('faculty_name',$club->faculty_name) }}">
          </div>
          <div class="club-field">
            <label class="club-label">Short Description</label>
            <textarea class="club-textarea" name="short_description" rows="2">{{ old('short_description',$club->short_description) }}</textarea>
          </div>
          <div class="club-field span-2">
            <label class="club-label">Description</label>
            <textarea class="club-textarea" name="description" rows="6">{{ old('description',$club->description) }}</textarea>
          </div>
          <div class="club-checkbox">
            <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active',$club->is_active)?'checked':'' }}>
            <label for="is_active" class="club-label" style="font-weight:600;">Active</label>
          </div>

          <fieldset class="span-2" style="border:1px solid #334155;border-radius:12px;padding:12px;">
            <legend style="padding:0 6px;color:#cbd5e1;">Events</legend>
            <div id="events-list" style="display:grid;gap:8px;">
              @php($events = old('events', $club->events_json ?? []))
              @if(empty($events))
                <input type="text" name="events[]" placeholder="Event title" class="club-input">
              @else
                @foreach($events as $e)
                  <input type="text" name="events[]" value="{{ $e }}" placeholder="Event title" class="club-input">
                @endforeach
              @endif
            </div>
            <button type="button" onclick="addEventRow()" style="margin-top:10px;background:#374151;border:none;padding:8px 12px;border-radius:10px;color:#fff;font-weight:700;">+ Add Event</button>
          </fieldset>

          <div class="club-field span-2">
            <label class="club-label">Gallery Images</label>
            <input class="club-file" type="file" name="gallery[]" accept="image/*" multiple>
            @if($club->gallery_json)
              <div class="gallery-grid" style="margin-top:8px;">
                @foreach($club->gallery_json as $g)
                  @php($gSrc = preg_match('/^https?:\/\//i', $g) ? $g : Storage::url($g))
                  <img src="{{ $gSrc }}" alt="gallery" style="height:72px;border-radius:10px;border:1px solid #334155;">
                @endforeach
              </div>
            @endif
          </div>
        </div>

        <!-- Right: media uploads & previews -->
        <div class="right span-1">
          <div class="club-field">
            <label class="club-label">Logo Image</label>
            <input class="club-file" type="file" name="logo_image" accept="image/*">
            <div class="media-preview" style="margin-top:8px;">
              @if($club->logo_image)
                @php($logoSrc = preg_match('/^https?:\/\//i', $club->logo_image) ? $club->logo_image : Storage::url($club->logo_image))
                <img src="{{ $logoSrc }}" alt="logo" style="max-height:84px;border-radius:10px;">
              @else
                <span style="color:#64748b;">No logo uploaded</span>
              @endif
            </div>
          </div>
          <div class="club-field" style="margin-top:10px;">
            <label class="club-label">Cover Image</label>
            <input class="club-file" type="file" name="cover_image" accept="image/*">
            <div class="media-preview" style="margin-top:8px;min-height:110px;">
              @if($club->cover_image)
                @php($coverSrc = preg_match('/^https?:\/\//i', $club->cover_image) ? $club->cover_image : Storage::url($club->cover_image))
                <img src="{{ $coverSrc }}" alt="cover" style="max-height:120px;border-radius:10px;">
              @else
                <span style="color:#64748b;">No cover uploaded</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  function addEventRow(){
    var wrap = document.getElementById('events-list');
    var input = document.createElement('input');
    input.type = 'text';
    input.name = 'events[]';
    input.placeholder = 'Event title';
    input.className = 'club-input';
    wrap.appendChild(input);
  }
  // Optional: smooth scroll to form top on load (in case of long pages)
  try { setTimeout(function(){ document.querySelector('.club-edit-shell')?.scrollIntoView({behavior:'smooth', block:'start'}); }, 50); } catch(_) {}
  </script>
@endsection

@section('hide_admin_footnote', true)
