@extends('layouts.social')
@php use Illuminate\Support\Str; @endphp
@section('content')
<div class="clubs-page-container">
    <div style="display:flex;align-items:flex-end;gap:30px;flex-wrap:wrap;margin-bottom:34px;">
        <div style="flex:1;min-width:260px;">
            <h1 style="font-size:46px;line-height:1.05;font-weight:800;letter-spacing:-1px;margin:0 0 10px;background:linear-gradient(90deg,#111827,#9f1239);-webkit-background-clip:text;color:transparent;">Your Memberships</h1>
            <p style="font-size:15px;color:#4b5563;margin:0;max-width:560px;">Clubs and communities where you are an active member.</p>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('clubs.index') }}" class="apply-btn-main" style="background:#f1f5f9;color:#111827;">Browse All Clubs</a>
        </div>
    </div>
    @if($memberships->count())
    <div class="clubs-grid">
        @foreach($memberships as $membership)
            @php $club = $membership->club; @endphp
            @if($club)
            <a href="{{ route('clubs.show',$club->slug) }}" class="club-card" style="position:relative;">
                <div style="display:flex;gap:16px;align-items:start;">
                    <div class="club-logo-box">{{ strtoupper(substr($club->name,0,1)) }}</div>
                    <div style="flex:1;min-width:0;">
                        <h2 style="font-size:20px;line-height:1.2;font-weight:800;color:#111827;margin:0 0 6px;">{{ $club->name }}</h2>
                        <div class="club-desc">{{ $club->short_description ?? Str::limit($club->description,100) }}</div>
                    </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:auto;">
                    <span class="badge-pill" style="background:#111827;">Role: {{ ucfirst($membership->role ?? 'member') }}</span>
                    <span class="badge-pill">Status: {{ ucfirst($membership->status) }}</span>
                </div>
            </a>
            @endif
        @endforeach
    </div>
    @else
        <div class="club-block" style="text-align:center;">
            <h2 style="font-size:28px;font-weight:800;margin:0 0 12px;color:#111827;">No Memberships Yet</h2>
            <p style="font-size:14px;color:#4b5563;margin:0 0 22px;">Apply to clubs to see them listed here once approved.</p>
            <a href="{{ route('clubs.index') }}" class="apply-btn-main" style="display:inline-flex;align-items:center;gap:8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 5 5L20 7"/></svg>
                Explore Clubs
            </a>
        </div>
    @endif
</div>
@endsection
@push('scripts')
<script>if(window.lucide){lucide.createIcons();}</script>
@endpush
