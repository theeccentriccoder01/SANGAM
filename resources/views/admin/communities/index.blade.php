@extends('layouts.admin')

@section('title', 'Communities')

@section('content')
<div class="container" style="max-width: 1000px;">
  <div style="display:flex;align-items:center;justify-content:space-between;margin:12px 0 12px;gap:10px;flex-wrap:wrap;">
    <h1 style="margin:0;">Communities</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn" style="background:#374151;color:#fff;display:inline-flex;align-items:center;gap:.4rem;">
      <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card" style="margin-bottom: 20px;">
    <div class="card-header"><strong>Pending Approval</strong></div>
    <div class="card-body">
      @if($pending->isEmpty())
        <div class="text-muted">No pending communities.</div>
      @else
        <table class="table table-striped">
          <thead><tr><th>Name</th><th>Slug</th><th>Creator</th><th>Created</th><th>Actions</th></tr></thead>
          <tbody>
            @foreach($pending as $c)
              <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->slug }}</td>
                <td>{{ optional($c->creator)->name ?? '—' }}</td>
                <td>{{ $c->created_at?->diffForHumans() }}</td>
                <td>
                  <form method="POST" action="{{ route('admin.communities.approve', $c) }}" style="display:inline-block;">
                    @csrf
                    <button class="btn btn-sm btn-success" type="submit">Approve</button>
                  </form>
                  <form method="POST" action="{{ route('admin.communities.reject', $c) }}" style="display:inline-block;margin-left:6px;">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>

  <div class="card">
    <div class="card-header"><strong>Approved</strong></div>
    <div class="card-body">
      @if($approved->isEmpty())
        <div class="text-muted">No approved communities yet.</div>
      @else
        <table class="table table-striped">
          <thead><tr><th>Name</th><th>Slug</th><th>Members</th><th>Approved By</th><th>Approved At</th></tr></thead>
          <tbody>
            @foreach($approved as $c)
              <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->slug }}</td>
                <td>{{ $c->approvedMembers()->count() }}</td>
                <td>{{ optional($c->approver)->name ?? '—' }}</td>
                <td>
                    @php
                        $approvedAt = $c->approved_at;
                        if (is_string($approvedAt)) { try { $approvedAt = \Carbon\Carbon::parse($approvedAt); } catch (\Exception $e) { $approvedAt = null; } }
                    @endphp
                    {{ $approvedAt ? $approvedAt->toDateTimeString() : '—' }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</div>
@endsection
