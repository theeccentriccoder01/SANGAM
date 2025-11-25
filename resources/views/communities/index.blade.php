@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Communities</h1>
  <p><a href="{{ route('communities.create') }}" class="btn btn-primary">Create a Community</a></p>
  <div class="row">
    @forelse($communities as $c)
      <div class="col-md-4" style="margin-bottom:12px;">
        <div class="card" style="padding:12px;">
          <div style="display:flex;align-items:center;gap:10px;">
            <img src="{{ $c->cover_image ? asset($c->cover_image) : asset('images/club-placeholder.png') }}" alt="{{ $c->name }}" loading="lazy" style="width:56px;height:56px;border-radius:10px;object-fit:cover;">
            <div>
              <a href="{{ route('communities.show', $c->slug) }}" style="font-weight:700;">{{ $c->name }}</a>
              <div style="color:#6b7280;font-size:.85rem;">{{ $c->approved_members_count ?? $c->approvedMembers()->count() }} members</div>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">No communities yet.</div>
    @endforelse
  </div>
  {{ $communities->links() }}
  <p style="margin-top:10px;"><a href="{{ route('dashboard') }}">Back to Messages</a></p>
  
</div>
@endsection
