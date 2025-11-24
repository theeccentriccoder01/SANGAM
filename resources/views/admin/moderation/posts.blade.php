@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 980px; margin: 24px auto;">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:10px;flex-wrap:wrap;">
    <h1 style="margin:0;">Posts Pending Review</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn" style="background:#374151;color:#fff;display:inline-flex;align-items:center;gap:.4rem;">
      <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
  </div>

  @if(session('success'))
    <div style="background:#dcfce7; color:#166534; border:1px solid #86efac; padding:8px 10px; border-radius:6px; margin-bottom:12px;">
      {{ session('success') }}
    </div>
  @endif

  @php
    $pending = \App\Models\Post::with('user:id,name,profile_picture')
      ->where('is_hidden', true)
      ->where('moderation_status', 'flagged')
      ->latest()
      ->paginate(15);
  @endphp

  <div style="display:flex;align-items:center;justify-content:space-between;margin:12px 0 14px;gap:12px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:8px;">
      <span style="display:inline-block;background:#1f2937;color:#e5e7eb;padding:6px 10px;border-radius:999px;font-size:12px;">Pending: <strong>{{ $pending->total() }}</strong></span>
      @if($pending->total() > 0)
        <span style="font-size:12px;color:#94a3b8;">Page {{ $pending->currentPage() }} of {{ $pending->lastPage() }}</span>
      @endif
    </div>
    <div style="display:flex;align-items:center;gap:8px;">
      <input id="mod-filter" type="text" placeholder="Filter by author, title or text…" aria-label="Filter posts"
             style="padding:8px 10px;border:1px solid #374151;background:#0f172a;color:#e5e7eb;border-radius:8px;min-width:240px;outline:none;" />
    </div>
  </div>

  @if($pending->count() === 0)
    <p>No posts awaiting review.</p>
  @else
    <table style="width:100%; border-collapse:collapse;">
      <thead>
        <tr style="text-align:left; border-bottom:1px solid #e5e7eb;">
          <th style="padding:8px;">ID</th>
          <th style="padding:8px;">Author</th>
          <th style="padding:8px;">Title</th>
          <th style="padding:8px;">Created</th>
          <th style="padding:8px;">Actions</th>
        </tr>
      </thead>
      <tbody id="mod-table-body">
        @foreach($pending as $post)
        @php
          $titleFull = $post->title ?? '(no title)';
          $contentPlain = $post->content ? strip_tags($post->content) : '';
          $filterText = strtolower(($post->user->name ?? '') . ' ' . $titleFull . ' ' . $contentPlain);
        @endphp
        <tr style="border-bottom:1px solid #1f2937;" data-filter-text="{{ $filterText }}">
          <td style="padding:8px;">{{ $post->id }}</td>
          <td style="padding:8px; display:flex; align-items:center; gap:8px;">
            <img src="{{ $post->user->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $post->user->name }}" style="width:28px; height:28px; border-radius:50%; object-fit:cover;">
            <span>{{ $post->user->name }}</span>
          </td>
          <td style="padding:8px; max-width:320px;">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span style="font-weight:700;">{{ \Illuminate\Support\Str::limit($titleFull, 80) }}</span>
              @if($post->is_hidden)
                <span style="font-size:11px;background:#78350f;color:#fde68a;padding:2px 6px;border-radius:999px;">Under Review</span>
              @endif
              @if(!empty($post->flagged_reason))
                <span title="Reason" style="font-size:11px;background:#312e81;color:#c7d2fe;padding:2px 6px;border-radius:999px;">Reason noted</span>
              @endif
            </div>
            @if($post->content)
              <div style="font-size:12px; color:#94a3b8; margin-top:2px;">{{ \Illuminate\Support\Str::limit($contentPlain, 120) }}</div>
            @endif
            @if($post->media_url)
              <div style="margin-top:6px;">
                <img src="{{ $post->media_url }}" alt="media" style="max-width:160px; max-height:100px; object-fit:cover; border:1px solid #e5e7eb; border-radius:6px;">
                <div style="margin-top:4px;">
                  <a href="{{ $post->media_url }}" target="_blank" style="font-size:12px;color:#60a5fa;">Open full image</a>
                </div>
              </div>
            @endif
            <details style="margin-top:6px;">
              <summary style="cursor:pointer;font-size:12px;color:#93c5fd;">View full text</summary>
              <div style="font-size:12px;color:#e5e7eb;background:#0b1220;border:1px solid #1f2937;padding:8px;border-radius:6px;margin-top:6px;white-space:pre-wrap;">{{ $contentPlain }}</div>
              @if(!empty($post->flagged_reason))
                <div style="font-size:12px;color:#fca5a5;margin-top:6px;">Flagged reason: {{ $post->flagged_reason }}</div>
              @endif
            </details>
          </td>
          <td style="padding:8px;">
            <div>{{ $post->created_at->diffForHumans() }}</div>
            <div style="font-size:11px;color:#9ca3af;">{{ $post->created_at->format('Y-m-d H:i') }}</div>
          </td>
          <td style="padding:8px; white-space:nowrap;">
            <form method="POST" action="{{ route('admin.posts.hide', $post) }}" style="display:inline; margin-right:6px;" onsubmit="return confirm('Reject this post? This will keep it hidden for all users.');">
              @csrf
              <input type="hidden" name="reason" value="Policy violation">
              <button type="submit" aria-label="Reject post {{ $post->id }}" style="background:#b91c1c; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">Reject</button>
            </form>
            <form method="POST" action="{{ route('admin.posts.unhide', $post) }}" style="display:inline;" onsubmit="return confirm('Approve this post and make it visible?');">
              @csrf
              <button type="submit" aria-label="Approve post {{ $post->id }}" style="background:#059669; color:#fff; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">Approve</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px;">
      {{ $pending->links() }}
    </div>
  @endif
</div>
<script>
  (function(){
    const input = document.getElementById('mod-filter');
    const tbody = document.getElementById('mod-table-body');
    if(!input || !tbody) return;
    input.addEventListener('input', function(){
      const q = (this.value || '').toLowerCase().trim();
      const rows = tbody.querySelectorAll('tr[data-filter-text]');
      rows.forEach(row => {
        const text = row.getAttribute('data-filter-text') || '';
        row.style.display = q === '' || text.indexOf(q) !== -1 ? '' : 'none';
      });
    });
  })();
  </script>
@endsection
