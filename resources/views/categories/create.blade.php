@extends('layouts.app')

@section('title', 'Add Category')
@section('page_title', 'Add Category')
@section('page_subtitle', 'Create a new category')

@section('content')

  {{-- LEFT (1/4): Tips / Actions --}}
  <div class="card add-task-card">
    <h2>Guide</h2>
    <p>Category name must be unique.</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Name</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Required. Max 255 characters.
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Description</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Optional. You can keep it short.
          </div>
        </div>
      </div>

      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.index') }}">Back to Categories</a>
    </div>
  </div>

  {{-- RIGHT (3/4): Create Form --}}
  <div class="card tasks-list-card">
    <div>
      <h2>Create Category</h2>
      <p>Fill in the details to add a new category.</p>
    </div>

    <form method="POST" action="{{ route('categories.store') }}"
          style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Category Name *</label>
        <input class="input" name="name" value="{{ old('name') }}" required>
        @error('name') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Description</label>
        <textarea class="input" name="description" rows="4">{{ old('description') }}</textarea>
        @error('description') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex; gap:10px; margin-top:6px;">
        <button class="btn btn-dark" type="submit">Save Category</button>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.index') }}">Cancel</a>
      </div>
    </form>
  </div>

@endsection
