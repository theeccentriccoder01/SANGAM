@extends('layouts.admin')

@section('content')
<div class="admin-head" style="margin-top:-6px;">
    <h1 style="font-size:26px;">User Management</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn-nav">Dashboard</a>
</div>

<div class="user-management" style="display:grid;gap:34px;">

    @if(session('success'))
        <div style="background:#064e3b;border:1px solid #059669;padding:12px 16px;border-radius:10px;color:#d1fae5;font-size:13px;font-weight:600;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#7f1d1d;border:1px solid #dc2626;padding:12px 16px;border-radius:10px;color:#fee2e2;font-size:13px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CSV Upload -->
    <div class="csv-upload-form admin-panel">
        <h3><i class="fas fa-file-import"></i> Import Users</h3>
        <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="flex-line" style="gap:12px;flex-wrap:wrap;">
            @csrf
            <input type="file" name="csv_file" required class="file-input" style="flex:1 1 220px;">
            <button type="submit" class="btn-primary-solid">Import</button>
        </form>
    </div>

    <!-- Add User Form -->
    <div class="add-user-form admin-panel">
        <h3><i class="fas fa-user-plus"></i> Add User</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="grid-form">
            @csrf
            <label>Name<input type="text" name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Password<input type="password" name="password" required></label>
            <label>User Type<select name="user_type" required><option value="student">Student</option><option value="alumni">Alumni</option><option value="faculty">Faculty</option></select></label>
            <label>Registration #<input type="text" name="registration_number" placeholder="Optional" value="{{ old('registration_number') }}"></label>
            <div style="grid-column:1/-1;display:flex;gap:14px;">
                <button type="submit" class="btn-primary-solid" style="flex:0 0 auto;">Add User</button>
            </div>
        </form>
    </div>

    <!-- User List -->
    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->user_type) }}</td>
                    <td>
                        @if($user->banned)
                            <span class="status inactive">Banned</span>
                        @else
                            <span class="status active">Active</span>
                        @endif
                    </td>
                    <td style="text-align:right;white-space:nowrap;">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="action-btn" style="margin-right:6px;">View</a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn delete" onclick="return confirm('Remove this user?')">Remove</button>
                        </form>
                        <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" style="display:inline-block;margin-left:6px;">
                            @csrf @method('PUT')
                            <button type="submit" class="action-btn {{ $user->banned ? 'unban' : 'ban' }}">{{ $user->banned ? 'Unban' : 'Ban' }}</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<style>
.btn-nav{background:#374151;border:1px solid #4b5563;color:#f1f5f9;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;letter-spacing:.4px;transition:.25s;display:inline-flex;align-items:center;} .btn-nav:hover{background:#475569;color:#fff;}
.admin-panel{background:#1c1f26;border:1px solid #2a2f39;padding:20px 22px 26px;border-radius:16px;box-shadow:0 4px 18px -4px rgba(0,0,0,.45);} .admin-panel h3{margin:0 0 14px;font-size:15px;font-weight:600;letter-spacing:.6px;color:#e2e8f0;display:flex;align-items:center;gap:8px;}
.admin-panel input,.admin-panel select{background:#11151b;border:1px solid #2a2f39;border-radius:10px;padding:10px 12px;color:#f1f5f9;font-size:13px;width:100%;transition:.25s;outline:none;} .admin-panel input:focus,.admin-panel select:focus{border-color:#dc2626;box-shadow:0 0 0 1px #dc2626;}
.grid-form{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;} .grid-form label{display:flex;flex-direction:column;font-size:11px;font-weight:600;letter-spacing:.6px;text-transform:uppercase;color:#64748b;gap:6px;}
.btn-primary-solid{background:#dc2626;color:#fff;padding:9px 18px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;box-shadow:0 4px 12px -2px rgba(220,38,38,.55);border:none;cursor:pointer;transition:.25s;} .btn-primary-solid:hover{background:#ef4444;}
.table-wrapper{background:#1c1f26;border:1px solid #2a2f39;border-radius:14px;padding:4px 4px 10px;overflow:auto;}
table.admin-table{width:100%;border-collapse:collapse;font-size:13px;}
table.admin-table thead th{background:#242832;padding:12px 14px;font-weight:600;text-align:left;color:#f1f5f9;font-size:12px;letter-spacing:.5px;border-bottom:1px solid #2f343e;}
table.admin-table tbody td{padding:10px 14px;border-bottom:1px solid #242a33;color:#e2e8f0;vertical-align:middle;}
table.admin-table tbody tr:last-child td{border-bottom:none;}
table.admin-table tbody tr:hover td{background:#242a33;}
.action-btn{background:#334155;color:#f1f5f9;border:none;padding:6px 12px;border-radius:7px;font-size:12px;font-weight:600;text-decoration:none;cursor:pointer;transition:.25s;}
.action-btn.ban{background:#7e5400;} .action-btn.ban:hover{background:#a16207;} .action-btn.unban{background:#14532d;} .action-btn.unban:hover{background:#166534;}
.action-btn.delete{background:#7f1d1d;} .action-btn.delete:hover{background:#991b1b;}
.status{display:inline-block;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;letter-spacing:.5px;}
.status.active{background:rgba(16,185,129,.12);color:#10b981;border:1px solid rgba(16,185,129,.3);} .status.inactive{background:rgba(239,68,68,.12);color:#ef4444;border:1px solid rgba(239,68,68,.3);}
@media (max-width:760px){table.admin-table thead{display:none;} table.admin-table tbody tr{display:block;border:1px solid #2a2f39;border-radius:12px;margin:0 0 14px;padding:10px 10px 6px;} table.admin-table tbody td{display:flex;justify-content:space-between;padding:6px 8px;font-size:12px;border-bottom:1px dashed #2a2f39;} table.admin-table tbody td:last-child{border-bottom:none;} }
</style>
@endsection
