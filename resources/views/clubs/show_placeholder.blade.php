@extends('layouts.admin')
@section('content')
<div style="padding:40px;">
    <h1 style="margin:0 0 12px;">{{ $club->name }}</h1>
    <p style="color:#94a3b8;">Club detailed view will be implemented in Part 2 (applications & description). Slug: {{ $club->slug }}</p>
    <a href="{{ route('clubs.index') }}" style="color:#dc2626;font-weight:600;">&larr; Back to clubs</a>
</div>
@endsection
