@extends('layouts.app')

@section('content')
<div class="container">
  <div style="display:flex;align-items:center;gap:14px;">
    <img src="{{ $community->cover_image ? asset($community->cover_image) : asset('images/club-placeholder.png') }}" alt="{{ $community->name }}" loading="lazy" style="width:72px;height:72px;border-radius:12px;object-fit:cover;">
    <div>
      <h1 style="margin:0 0 6px 0;">{{ $community->name }}</h1>
      <div style="color:#6b7280;">{{ $memberCount }} members</div>
    </div>
  </div>
  <p style="margin-top:12px;">{{ $community->description }}</p>

  @auth
    @if($community->status==='approved')
      @if(!$isMember)
        <form method="POST" action="{{ route('communities.join', $community->slug) }}">@csrf <button class="btn btn-primary">Join</button></form>
      @else
        <form method="POST" action="{{ route('communities.leave', $community->slug) }}">@csrf @method('DELETE') <button class="btn btn-secondary">Leave</button></form>
      @endif
    @else
      <div class="alert alert-warning">This community is pending approval.</div>
    @endif
  @endauth

  <p style="margin-top:10px;"><a href="{{ route('communities.index') }}">Back to Communities</a></p>
</div>
@endsection
