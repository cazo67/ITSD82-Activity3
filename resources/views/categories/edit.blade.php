@extends('layouts.app')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category')
@section('page_subtitle', 'Update category information')

@section('content')

  {{-- LEFT (1/4): Current Info --}}
  <div class="card add-task-card">
    <h2>Current</h2>
    <p>Editing: <strong>{{ $category->name }}</strong></p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Description</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px; line-height:1.6;">
            {{ $category->description ?? 'No description provided.' }}
          </div>
        </div>
      </div>

      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.show', $category) }}">Back to Category</a>
    </div>
  </div>

  {{-- RIGHT (3/4): Edit Form --}}
  <div class="card tasks-list-card">
    <div>
      <h2>Update Category</h2>
      <p>Category name must remain unique.</p>
    </div>

    <form method="POST" action="{{ route('categories.update', $category) }}"
          style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
      @csrf
      @method('PUT')

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Category Name *</label>
        <input class="input" name="name" value="{{ old('name', $category->name) }}" required>
        @error('name') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Description</label>
        <textarea class="input" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
        @error('description') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex; gap:10px; margin-top:6px;">
        <button class="btn btn-dark" type="submit">Update Category</button>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.show', $category) }}">Cancel</a>
      </div>
    </form>
  </div>

@endsection
