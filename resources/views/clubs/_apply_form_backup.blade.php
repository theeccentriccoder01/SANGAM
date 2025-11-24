{{-- Backup of the Clubs Apply Form UI (kept for future re-enable) --}}
{{-- Expected vars: $club, $isMember, $hasPending, $pendingApplication --}}
<div id="applyPanel" class="club-block" style="padding:38px 38px 44px;">
  <h2 style="font-size:24px;font-weight:800;letter-spacing:-.5px;margin:0 0 22px;color:#111827;">Join This Club</h2>
  @auth
    @if($isMember ?? false)
      <div class="status-chip member" style="display:flex;align-items:center;gap:8px;font-size:13px;padding:12px 18px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
        You are a member of this club.
      </div>
    @elseif(($hasPending ?? false) && isset($pendingApplication))
      <div class="status-chip pending" style="display:flex;align-items:center;gap:8px;font-size:13px;padding:12px 18px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 10v4"/><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Z"/></svg>
        Your application is pending review.
      </div>
      <form action="{{ route('clubs.applications.withdraw', $pendingApplication) }}" method="POST" onsubmit="return confirm('Withdraw your application?');" style="margin-top:14px;">
        @csrf
        <button style="background:#991b1b;color:#fff;border:none;padding:10px 16px;border-radius:10px;font-size:12px;font-weight:600;cursor:pointer;">Withdraw Application</button>
      </form>
    @else
      <form action="{{ route('clubs.apply', $club->slug ?? 'club-slug') }}" method="POST" class="space-y-5">
        @csrf
        <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:12px;">
          <label style="font-size:11px;font-weight:700;letter-spacing:.8px;color:#374151;text-transform:uppercase;">Why do you want to join?</label>
          <textarea name="motivation" rows="4" placeholder="Share your motivation, interests or any relevant experience..." style="resize:vertical;">{{ old('motivation') }}</textarea>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:12px;">
          <label style="font-size:11px;font-weight:700;letter-spacing:.8px;color:#374151;text-transform:uppercase;">Will you be able to participate in events?</label>
          <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:13px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="can_participate" value="yes" required {{ old('can_participate')=='yes'?'checked':'' }}> <span>Yes</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="can_participate" value="no" {{ old('can_participate')=='no'?'checked':'' }}> <span>No</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="can_participate" value="maybe" {{ old('can_participate')=='maybe'?'checked':'' }}> <span>Maybe</span>
            </label>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
          <input type="checkbox" name="whatsapp_opt_in" value="1" id="whatsapp_opt_in" style="width:18px;height:18px;" {{ old('whatsapp_opt_in')?'checked':'' }}>
          <label for="whatsapp_opt_in" style="font-size:13px;color:#374151;">I would like to receive WhatsApp updates about club events</label>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
          <div style="font-size:12px;color:#64748b;">Applications may take a few days to process.</div>
          <button class="apply-btn-main" style="display:inline-flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 5 5L20 7"/></svg>
            Apply Now
          </button>
        </div>
      </form>
    @endif
  @else
    <div style="display:flex;flex-direction:column;gap:16px;">
      <div style="font-weight:600;color:#111827;font-size:15px;">Want to join?</div>
      <p style="font-size:13px;color:#4b5563;margin:0;">Log in to apply for membership and access club activities.</p>
      <a href="{{ route('login') }}" class="apply-btn-main" style="background:#111827;display:inline-flex;align-items:center;gap:10px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v4"/><path d="M21 3 9 15"/><path d="M9 3h6v6"/><path d="M3 9v12a2 2 0 0 0 2 2h12"/></svg>
        Login to Continue
      </a>
    </div>
  @endauth
</div>
