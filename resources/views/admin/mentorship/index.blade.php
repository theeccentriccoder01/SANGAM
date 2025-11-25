@extends('layouts.admin')

@section('head')
<style>
  .btn { display:inline-flex; align-items:center; gap:6px; padding:8px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; border:1px solid transparent; transition:.2s; }
  .btn-approve { background:#16a34a; color:#fff; border-color:#15803d; }
  .btn-approve:hover { background:#22c55e; }
  .btn-reject { background:#374151; color:#e5e7eb; border-color:#4b5563; }
  .btn-reject:hover { background:#475569; }
  .btn-stop { background:#f59e0b; color:#111827; border-color:#d97706; }
  .btn-stop:hover { background:#fbbf24; }
  .btn-danger { background:#dc2626; color:#fff; border-color:#b91c1c; }
  .btn-danger:hover { background:#ef4444; }
  .btn-back { display:inline-flex; align-items:center; gap:8px; background:#374151; color:#e5e7eb; padding:9px 14px; border-radius:10px; font-size:13px; font-weight:700; letter-spacing:.3px; text-decoration:none; border:1px solid #4b5563; }
  .btn-back:hover { background:#475569; color:#fff; }
  .badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; letter-spacing:.3px; }
  .badge-open { background:#064e3b; color:#a7f3d0; border:1px solid #065f46; }
  .badge-closed { background:#3f1d1d; color:#fecaca; border:1px solid #7f1d1d; }
</style>
@endsection

@section('content')
<div class="admin-head">
  <h1>Mentorship Programs</h1>
  <a href="{{ route('admin.dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>

@if(session('success'))
  <div class="flash"><strong>Success:</strong> {{ session('success') }}</div>
@endif

<section class="card admin-card">
  <h3 style="margin-bottom:10px;">Pending Approval</h3>
  <div style="overflow:auto;">
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Mentor</th>
          <th>Mode</th>
          <th>Duration</th>
          <th>Capacity</th>
          <th>Submitted</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pending as $p)
          <tr>
            <td>{{ $p->title }}</td>
            <td>{{ $p->mentor->name ?? '—' }}</td>
            <td>{{ $p->mode }}</td>
            <td>{{ $p->duration_weeks ? $p->duration_weeks.' weeks' : '—' }}</td>
            <td>{{ $p->capacity ?? '—' }}</td>
            <td>{{ $p->created_at->diffForHumans() }}</td>
            <td>
              <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <form method="POST" action="{{ route('admin.mentorship.approve', $p) }}">@csrf
                  <button class="btn btn-approve" type="submit"><i class="fas fa-check"></i> Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.mentorship.reject', $p) }}">@csrf
                  <button class="btn btn-reject" type="submit"><i class="fas fa-times"></i> Reject</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7">No pending programs.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:12px;">{{ $pending->links() }}</div>
  </section>

<section class="card admin-card" style="margin-top:24px;">
  <h3 style="margin-bottom:10px;">Approved Programs (History)</h3>
  <div style="overflow:auto;">
    <table>
      <thead>
        <tr>
          <th>Title</th>
          <th>Mentor</th>
          <th>Mode</th>
          <th>Duration</th>
          <th>Capacity</th>
          <th>Approved</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($approved as $a)
          <tr>
            <td>{{ $a->title }}</td>
            <td>{{ $a->mentor->name ?? '—' }}</td>
            <td>{{ $a->mode }}</td>
            <td>{{ $a->duration_weeks ? $a->duration_weeks.' weeks' : '—' }}</td>
            <td>{{ $a->capacity ?? '—' }}</td>
            <td>{{ optional($a->approved_at)->diffForHumans() ?? '—' }}</td>
            <td>
              @if($a->is_closed)
                <span class="badge badge-closed">Closed</span>
              @else
                <span class="badge badge-open">Open</span>
              @endif
            </td>
            <td>
              <div style="display:flex; gap:8px; flex-wrap:wrap;">
                @unless($a->is_closed)
                <form method="POST" action="{{ route('admin.mentorship.close', $a) }}">@csrf
                  <button class="btn btn-stop" type="submit"><i class="fas fa-stop"></i> Stop</button>
                </form>
                @endunless
                <form method="POST" action="{{ route('admin.mentorship.destroy', $a) }}" onsubmit="return confirm('Delete this program? This will remove all associated requests.');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" type="submit"><i class="fas fa-trash"></i> Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8">No approved programs yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="margin-top:12px;">{{ $approved->links() }}</div>
</section>
@endsection
