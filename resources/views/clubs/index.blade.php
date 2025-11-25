@extends('layouts.social')
@section('content')
<div class="clubs-page-container">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:34px;margin-bottom:46px;">
        <div style="flex:1 1 340px;min-width:280px;">
            <h1 style="font-size:48px;line-height:1.05;font-weight:800;letter-spacing:-1.5px;background:linear-gradient(90deg,#111827,#9f1239);-webkit-background-clip:text;color:transparent;margin:0 0 14px;">Clubs & Communities</h1>
            <p style="font-size:16px;line-height:1.5;color:#4b5563;max-width:640px;margin:0;">Explore vibrant student-led groups, discover new passions and connect with peers across campus.</p>
        </div>
        <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
            <a href="{{ route('clubs.memberships') }}" class="apply-btn-main" style="background:#f1f5f9;color:#111827;box-shadow:none;padding:14px 22px;">Your Memberships</a>
        </div>
    </div>
    @if($clubs->count())
    <div class="clubs-grid">
        @foreach($clubs as $club)
        <a href="{{ route('clubs.show', $club->slug) }}" class="club-card">
            <div style="display:flex;gap:16px;align-items:start;">
                <div class="club-logo-box">{{ strtoupper(substr($club->name,0,1)) }}</div>
                <div style="flex:1;min-width:0;">
                    <h2 style="font-size:20px;line-height:1.2;font-weight:800;color:#111827;margin:0 0 6px;">{{ $club->name }}</h2>
                    <div class="club-desc">{{ $club->description }}</div>
                </div>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:auto;"></div>
        </a>
        @endforeach
    </div>
    @else
    <div class="club-block" style="text-align:center;">
        <h2 style="font-size:28px;font-weight:800;letter-spacing:-.5px;margin:0 0 12px;color:#111827;">No Clubs Yet</h2>
        <p style="font-size:15px;color:#4b5563;margin:0 0 28px;">Kickstart the community spirit by launching the first student club.</p>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>if(window.lucide){lucide.createIcons();}</script>
@endpush
