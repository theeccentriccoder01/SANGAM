<header class="header">
    <div class="header-items">
        <button class="hamburger" id="navToggle" aria-label="Toggle navigation" aria-controls="primaryNav" aria-expanded="false">&#9776;</button>
        <div class="header-logo">
            <div class="logo-container">
                <a href="{{ url('/') }}">
                    <img class="logo-white" src="{{ asset('images/Logo/shoolini-logo-white.png') }}" alt="White Logo">
                    <img class="logo-red" src="{{ asset('images/Logo/newlogo.png') }}" alt="Red Logo">
                </a>
            </div>
        </div>
        <nav class="navbar" id="primaryNav" role="navigation" aria-label="Primary">
            <a href="{{ url('/aboutus') }}" class="{{ request()->is('aboutus') ? 'active' : '' }}" @if(request()->is('aboutus')) aria-current="page" @endif>About Us</a>
            <a href="{{ url('/globe') }}">Alumni Trails</a>
            <a href="{{ url('/placement-news') }}">Placement News</a>
            <a href="{{ url('/alumni-assist') }}">Alumni Assist</a>
            <a href="#volunteer">Volunteer</a>
        </nav>
        <div class="Sponsership">
            <a href="{{ route('social.dashboard') }}" class="btn" aria-label="Back to Dashboard">Back to Dashboard</a>
        </div>
    </div>
</header>
