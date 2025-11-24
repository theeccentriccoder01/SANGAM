@extends('layouts.admin')
@section('content')
<div class="admin-head">
  <h1>Clubs</h1>
  <div><a href="{{ route('admin.clubs.create') }}" class="btn" style="background:#dc2626;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:600;">Add Club</a></div>
  @if(session('success'))<div class="flash"><strong>{{ session('success') }}</strong></div>@endif
</div>
<div class="flash" style="margin-top:-10px;margin-bottom:18px;">
  Active clubs are automatically shown on the student Clubs page list on the right. Toggle Active to include/exclude.
  Clubs are sorted by name for consistency.
</div>
<div style="overflow-x:auto;">
  <table style="width:100%;border-collapse:collapse;font-size:13px;">
    <thead>
      <tr style="background:#1e293b;text-align:left;">
        <th style="padding:10px 12px;border-bottom:1px solid #334155;">Name</th>
        <th style="padding:10px 12px;border-bottom:1px solid #334155;">Slug</th>
        <th style="padding:10px 12px;border-bottom:1px solid #334155;">Faculty</th>
  <th style="padding:10px 12px;border-bottom:1px solid #334155;">Active</th>
  <th style="padding:10px 12px;border-bottom:1px solid #334155;">Members</th>
        <th style="padding:10px 12px;border-bottom:1px solid #334155;">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($clubs as $club)
      <tr style="background:#111827;border-top:1px solid #1f2937;">
        <td style="padding:10px 12px;font-weight:600;">{{ $club->name }}</td>
        <td style="padding:10px 12px;">{{ $club->slug }}</td>
        <td style="padding:10px 12px;">{{ $club->faculty_name ?? optional($club->facultyAdvisor)->name ?? '—' }}</td>
  <td style="padding:10px 12px;">{{ $club->is_active ? 'Yes' : 'No' }}</td>
  <td style="padding:10px 12px;">{{ (int)($club->members_count ?? 0) }}</td>
        <td style="padding:10px 12px;display:flex;gap:8px;">
          <a href="{{ route('admin.clubs.edit',$club) }}" class="btn" style="background:#374151;color:#fff;padding:6px 10px;border-radius:8px;text-decoration:none;font-size:12px;">Edit</a>
          <form action="{{ route('admin.clubs.destroy',$club) }}" method="POST" onsubmit="return confirm('Delete this club?');">
            @csrf @method('DELETE')
            <button type="submit" style="background:#7f1d1d;border:none;padding:6px 10px;border-radius:8px;color:#fff;font-size:12px;font-weight:600;cursor:pointer;">Delete</button>
          </form>
        </td>
      </tr>
  @empty
  <tr><td colspan="6" style="padding:34px 20px;text-align:center;color:#94a3b8;">No clubs found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div style="margin-top:24px;">{{ $clubs->links('components.pagination-red') }}</div>
@endsection
