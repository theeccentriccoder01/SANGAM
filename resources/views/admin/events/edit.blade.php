@extends('layouts.admin')

@section('content')
<div class="admin-head" style="margin-top:-6px;">
    <h1 style="font-size:26px;">Edit Event</h1>
    <a href="{{ route('admin.events.index') }}" class="btn-nav">Back</a>
</div>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <h6><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Display general error --}}
    @if ($errors->has('general'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ $errors->first('general') }}
        </div>
    @endif

    <form class="edit-form admin-form" action="{{ route('admin.events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Event Title <span class="text-danger">*</span></label>
            <input
                type="text"
                class="form-control @error('title') is-invalid @enderror"
                id="title"
                name="title"
                value="{{ old('title', $event->title) }}"
                placeholder="Enter event title (3-255 characters)"
                required
                minlength="3"
                maxlength="255">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Must be 3-255 characters long</small>
        </div>

        <div class="form-group">
            <label for="description">Event Description</label>
            <textarea
                class="form-control @error('description') is-invalid @enderror"
                id="description"
                name="description"
                rows="4"
                placeholder="Enter event description (optional, max 2000 characters)"
                maxlength="2000">{{ old('description', $event->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Maximum 2000 characters</small>
        </div>

        <div class="row" style="display:flex;gap:24px;flex-wrap:wrap;">
            <div style="flex:1 1 240px;min-width:240px;" class="form-group">
                    <label for="date">Event Date <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        class="form-control @error('date') is-invalid @enderror"
                        id="date"
                        name="date"
                        value="{{ old('date', $event->date instanceof \Carbon\Carbon ? $event->date->format('Y-m-d') : $event->date) }}"
                        min="{{ date('Y-m-d') }}"
                        required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Cannot be in the past</small>
                </div>
            </div>
            <div style="flex:1 1 240px;min-width:240px;" class="form-group">
                    <label for="time">Event Time <span class="text-danger">*</span></label>
                    <input
                        type="time"
                        class="form-control @error('time') is-invalid @enderror"
                        id="time"
                        name="time"
                        value="{{ old('time', $event->time) }}"
                        required>
                    @error('time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="location">Event Location</label>
            <input
                type="text"
                class="form-control @error('location') is-invalid @enderror"
                id="location"
                name="location"
                value="{{ old('location', $event->location) }}"
                placeholder="Enter event location (optional)"
                maxlength="255">
            @error('location')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Maximum 255 characters</small>
        </div>

        <div class="form-group">
            <label for="image_url">Event Image URL</label>
            <input
                type="url"
                class="form-control @error('image_url') is-invalid @enderror"
                id="image_url"
                name="image_url"
                value="{{ old('image_url', $event->image_url) }}"
                placeholder="https://example.com/image.jpg"
                maxlength="500">
            @error('image_url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Must be a valid image URL (jpg, jpeg, png, gif, webp)</small>
        </div>

        <div class="form-group">
            <label for="category">Category <span class="text-danger">*</span></label>
            @php($cats = \App\Models\Event::categories())
            <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                @foreach($cats as $c)
                    <option value="{{ $c }}" {{ old('category', $event->category) === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                @endforeach
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Event Status</label>
            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                <option value="1" {{ old('status', $event->status) == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status', $event->status) == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if(app()->environment(['local','development']))
        <div class="form-group" style="margin-top:12px;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                <input type="checkbox" name="dev_notify_all" value="1" checked>
                <span>Broadcast notification to all users (dev)</span>
            </label>
            <small class="form-text text-muted">Dev-only helper to verify notifications without followers.</small>
        </div>
        @endif

        {{-- Event metadata --}}
        <div class="meta-panel">
            <div class="meta-block">
                <span>Created</span>
                <strong>{{ $event->created_at->format('M d, Y \a\t g:i A') }}</strong>
            </div>
            <div class="meta-block">
                <span>Updated</span>
                <strong>{{ $event->updated_at->format('M d, Y \a\t g:i A') }}</strong>
            </div>
            @if($event->creator)
            <div class="meta-block">
                <span>Creator</span>
                <strong>{{ $event->creator->name }}</strong>
            </div>
            @endif
            <div class="meta-block">
                <span>ID</span>
                <strong>#{{ $event->id }}</strong>
            </div>
        </div>

        <div class="form-group mt-4" style="display:flex;gap:12px;flex-wrap:wrap;">
            <button type="submit" class="btn-primary-solid"><i class="fas fa-save"></i> Update</button>
            <a href="{{ route('admin.events.index') }}" class="btn-nav">Cancel</a>
            <button type="button" class="btn-danger-solid" data-toggle="modal" data-target="#deleteModal"><i class="fas fa-trash"></i> Delete</button>
        </div>
    </form>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the event "<strong>{{ $event->title }}</strong>"? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Event</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation feedback
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.edit-form');
    const inputs = form.querySelectorAll('input, textarea, select');

    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    });
});
</script>

<style>
.admin-form{background:#1c1f26;border:1px solid #2a2f39;padding:28px 26px 34px;border-radius:16px;box-shadow:0 4px 18px -4px rgba(0,0,0,.45);}
.admin-form label{font-size:12px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:#94a3b8;margin-bottom:6px;display:block;}
.admin-form input,.admin-form textarea,.admin-form select{background:#11151b;border:1px solid #2a2f39;border-radius:10px;padding:10px 12px;color:#f1f5f9;font-size:13px;width:100%;transition:.25s;outline:none;}
.admin-form input:focus,.admin-form textarea:focus,.admin-form select:focus{border-color:#dc2626;box-shadow:0 0 0 1px #dc2626;}
.admin-form small.form-text{color:#475569;font-size:11px;margin-top:4px;display:block;}
.admin-form .invalid-feedback{color:#f87171;font-size:11px;margin-top:4px;}
.admin-form .is-invalid{border-color:#dc2626;background:#1a0f11;}
.btn-nav{background:#374151;border:1px solid #4b5563;color:#f1f5f9;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;letter-spacing:.4px;transition:.25s;display:inline-flex;align-items:center;}
.btn-nav:hover{background:#475569;color:#fff;}
.btn-primary-solid{background:#dc2626;color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;box-shadow:0 4px 12px -2px rgba(220,38,38,.55);border:none;cursor:pointer;transition:.25s;}
.btn-primary-solid:hover{background:#ef4444;}
.btn-danger-solid{background:#7f1d1d;color:#fff;padding:10px 18px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;border:none;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:.25s;}
.btn-danger-solid:hover{background:#991b1b;}
.meta-panel{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px;margin:26px 0 8px;}
.meta-block{background:#14181e;border:1px solid #232a33;padding:10px 12px 12px;border-radius:12px;}
.meta-block span{display:block;font-size:10px;letter-spacing:.6px;font-weight:600;text-transform:uppercase;color:#64748b;margin-bottom:4px;}
.meta-block strong{font-size:12px;font-weight:600;color:#e2e8f0;}
textarea{resize:vertical;min-height:120px;}
</style>
@endsection

