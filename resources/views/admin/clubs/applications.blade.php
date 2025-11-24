@extends('layouts.admin')
@php use Illuminate\Support\Str; @endphp

@section('head')
<style>
    .btn { display:inline-flex; align-items:center; gap:6px; padding:8px 12px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; border:1px solid transparent; transition:.2s; }
    .btn-approve { background:#16a34a; color:#fff; border-color:#15803d; }
    .btn-approve:hover { background:#22c55e; }
    .btn-reject { background:#7e22ce; color:#fff; border-color:#6b21a8; }
    .btn-reject:hover { background:#8b5cf6; }
    .btn-back { display:inline-flex; align-items:center; gap:8px; background:#374151; color:#e5e7eb; padding:9px 14px; border-radius:10px; font-size:13px; font-weight:700; letter-spacing:.3px; text-decoration:none; border:1px solid #4b5563; }
    .btn-back:hover { background:#475569; color:#fff; }
    table { width:100%; color:#e5e7eb; border-collapse:separate; border-spacing:0; }
    thead th { background:#dc2626; color:#fff; padding:10px; text-align:left; }
    tbody td { background:#111827; color:#e5e7eb; padding:10px; }
    tbody tr + tr td { border-top:1px solid #2a2f39; }
    .section-card { background:#1c1f26; border:1px solid #2a2f39; border-radius:14px; padding:18px; box-shadow:0 4px 18px -4px rgba(0,0,0,.45); margin-bottom:22px; }
    .status-badge { padding:4px 10px; border-radius:14px; font-size:11px; font-weight:700; display:inline-block; }
    .status-pending { background:#f59e0b; color:#111827; }
    .status-approved { background:#16a34a; color:#fff; }
    .status-rejected { background:#7e22ce; color:#fff; }
    .status-withdrawn { background:#475569; color:#fff; }
</style>
@endsection

@section('content')
<div class="admin-head">
    <h1>Club Applications</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

@if(session('success'))<div class="flash"><strong>{{ session('success') }}</strong></div>@endif
@if($errors->any())<div class="flash" style="border-color:#7f1d1d;background:#431317;color:#fecaca;">{{ $errors->first() }}</div>@endif

<section class="section-card">
    <h3 style="margin:0 0 10px;">Pending ({{ $counts['pending'] }})</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Club</th>
                    <th>Applicant</th>
                    <th>Course</th>
                    <th>Dept</th>
                    <th>Year</th>
                    <th>Can Participate</th>
                    <th>WhatsApp Opt-In</th>
                    <th>Motivation</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Processed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pending as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td style="font-weight:600;">{{ $app->club->name }}</td>
                    <td>{{ $app->name_snapshot }}</td>
                    <td>{{ $app->user->course ?? $app->user->current_course ?? '—' }}</td>
                    <td>{{ $app->user->department ?? '—' }}</td>
                    <td>{{ $app->user->year_of_study ?? '—' }}</td>
                    <td>{{ $app->participation_choice ? ucfirst($app->participation_choice) : '—' }}</td>
                    <td>{{ $app->whatsapp_opt_in ? 'Yes' : 'No' }}</td>
                    <td style="max-width:260px;white-space:pre-wrap;">{{ Str::limit($app->motivation,140) }}</td>
                    <td><span class="status-badge status-pending">Pending</span></td>
                    <td>{{ $app->created_at->diffForHumans() }}</td>
                    <td>{{ $app->processed_at? $app->processed_at->diffForHumans(): ($app->withdrawn_at? $app->withdrawn_at->diffForHumans() : '—') }}</td>
                    <td>
                        <form action="{{ route('admin.clubs.applications.approve',$app) }}" method="POST" style="display:inline-block;">@csrf
                            <button class="btn btn-approve" type="submit">Approve</button>
                        </form>
                        <form action="{{ route('admin.clubs.applications.reject',$app) }}" method="POST" style="display:inline-block;margin-left:6px;">@csrf
                            <button class="btn btn-reject" type="submit">Reject</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="13" style="text-align:center;opacity:.7;">No pending applications.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $pending->links() }}</div>
</section>

<section class="section-card">
    <h3 style="margin:0 0 10px;">Approved ({{ $counts['approved'] }})</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Club</th>
                    <th>Applicant</th>
                    <th>Course</th>
                    <th>Dept</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Processed</th>
                </tr>
            </thead>
            <tbody>
            @forelse($approved as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td style="font-weight:600;">{{ $app->club->name }}</td>
                    <td>{{ $app->name_snapshot }}</td>
                    <td>{{ $app->user->course ?? $app->user->current_course ?? '—' }}</td>
                    <td>{{ $app->user->department ?? '—' }}</td>
                    <td>{{ $app->user->year_of_study ?? '—' }}</td>
                    <td><span class="status-badge status-approved">Approved</span></td>
                    <td>{{ $app->created_at->diffForHumans() }}</td>
                    <td>{{ $app->processed_at? $app->processed_at->diffForHumans() : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;opacity:.7;">No approved applications in current page.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="section-card">
    <h3 style="margin:0 0 10px;">Rejected ({{ $counts['rejected'] }})</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Club</th>
                    <th>Applicant</th>
                    <th>Course</th>
                    <th>Dept</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Processed</th>
                </tr>
            </thead>
            <tbody>
            @forelse($rejected as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td style="font-weight:600;">{{ $app->club->name }}</td>
                    <td>{{ $app->name_snapshot }}</td>
                    <td>{{ $app->user->course ?? $app->user->current_course ?? '—' }}</td>
                    <td>{{ $app->user->department ?? '—' }}</td>
                    <td>{{ $app->user->year_of_study ?? '—' }}</td>
                    <td><span class="status-badge status-rejected">Rejected</span></td>
                    <td>{{ $app->created_at->diffForHumans() }}</td>
                    <td>{{ $app->processed_at? $app->processed_at->diffForHumans() : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;opacity:.7;">No rejected applications in current page.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
