@extends('layouts.admin')

@section('content')
<div class="admin-head" style="margin-top:-10px;">
    <h1 style="font-size:26px;">Manage Events</h1>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('admin.dashboard') }}" class="btn-nav">Dashboard</a>
        <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">@csrf<button type="submit">Logout</button></form>
    </div>
</div>

<div class="toolbar" style="display:flex;justify-content:space-between;align-items:center;margin:0 0 18px;flex-wrap:wrap;gap:14px;">
    <a href="{{ route('admin.events.create') }}" class="btn-primary-solid"><i class="fas fa-plus"></i> Add Event</a>
    <div class="meta" style="font-size:12px;color:#64748b;">Total: {{ count($events) }}</div>
</div>

<div class="table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Category</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>{{ $event->title }}</td>
                <td>{{ $event->date }}</td>
                <td>{{ $event->time }}</td>
                <td>{{ $event->location }}</td>
                <td>{{ ucfirst($event->category ?? 'other') }}</td>
                <td>
                    <span class="status {{ $event->status ? 'active' : 'inactive' }}">{{ $event->status ? 'Active' : 'Inactive' }}</span>
                </td>
                <td style="text-align:right;white-space:nowrap;">
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="action-btn edit">Edit</a>
                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" style="display:inline-block;margin-left:6px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn delete" onclick="return confirm('Delete this event?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:28px 0;color:#64748b;">No events found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.btn-nav{background:#374151;border:1px solid #4b5563;color:#f1f5f9;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;letter-spacing:.4px;transition:.25s;display:inline-flex;align-items:center;}
.btn-nav:hover{background:#475569;color:#fff;}
.btn-primary-solid{background:#dc2626;color:#fff;padding:9px 16px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;box-shadow:0 4px 12px -2px rgba(220,38,38,.55);transition:.25s;}
.btn-primary-solid:hover{background:#ef4444;}
.table-wrapper{background:#1c1f26;border:1px solid #2a2f39;border-radius:14px;padding:4px 4px 10px;overflow:auto;}
table.admin-table{width:100%;border-collapse:collapse;font-size:13px;}
table.admin-table thead th{background:#242832;padding:12px 14px;font-weight:600;text-align:left;color:#f1f5f9;font-size:12px;letter-spacing:.5px;border-bottom:1px solid #2f343e;}
table.admin-table tbody td{padding:10px 14px;border-bottom:1px solid #242a33;color:#e2e8f0;vertical-align:middle;}
table.admin-table tbody tr:last-child td{border-bottom:none;}
table.admin-table tbody tr:hover td{background:#242a33;}
.action-btn{background:#334155;color:#f1f5f9;border:none;padding:6px 12px;border-radius:7px;font-size:12px;font-weight:600;text-decoration:none;cursor:pointer;transition:.25s;}
.action-btn.edit:hover{background:#475569;}
.action-btn.delete{background:#7f1d1d;}
.action-btn.delete:hover{background:#991b1b;}
.status{display:inline-block;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;letter-spacing:.5px;}
.status.active{background:rgba(16,185,129,.12);color:#10b981;border:1px solid rgba(16,185,129,.3);}
.status.inactive{background:rgba(239,68,68,.12);color:#ef4444;border:1px solid rgba(239,68,68,.3);}
@media (max-width:720px){.admin-head{margin-top:0;} table.admin-table thead{display:none;} table.admin-table tbody tr{display:block;border:1px solid #2a2f39;border-radius:12px;margin:0 0 14px;padding:10px 10px 6px;} table.admin-table tbody td{display:flex;justify-content:space-between;padding:6px 8px;font-size:12px;border-bottom:1px dashed #2a2f39;} table.admin-table tbody td:last-child{border-bottom:none;} table.admin-table tbody td:before{content:attr(data-label);font-weight:600;color:#94a3b8;padding-right:16px;} }
</style>
@endsection
