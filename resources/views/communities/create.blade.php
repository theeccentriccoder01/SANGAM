@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Create a Community</h1>
  <form method="POST" action="{{ route('communities.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" required maxlength="120" />
    </div>
    <div class="mb-3">
      <label class="form-label">Description (optional)</label>
      <textarea name="description" class="form-control" rows="4" maxlength="800"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Cover image URL (optional)</label>
      <input type="text" name="cover_image" class="form-control" maxlength="255" />
    </div>
    <button type="submit" class="btn btn-primary">Submit for approval</button>
    <a href="{{ route('communities.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
