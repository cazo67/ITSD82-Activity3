@extends('layouts.app')

@section('title', 'Categories')
@section('page_title', 'Categories')
@section('page_subtitle', 'Manage and view category stats')

@section('content')

  <div class="card add-task-card">
    <h2>Actions</h2>
    <p>Create and manage categories.</p>

    <a class="btn btn-dark" style="margin-top:14px;" href="{{ route('categories.create') }}">+ Add Category</a>
  </div>

  <div class="card tasks-list-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px;">
      <div>
        <h2>Category List</h2>
        <p>Includes book count per category.</p>
      </div>
      <div class="task-count">{{ $categories->total() }} total</div>
    </div>

    <div class="tasks-container" style="margin-top:16px;">
      @forelse($categories as $cat)
        <div class="task">
          <div class="task-title">
            <div style="font-weight:800;">{{ $cat->name }}</div>
            <div style="font-size:13px; color:var(--muted); margin-top:4px;">
              {{ $cat->books_count }} books
            </div>
          </div>

          <div style="display:flex; gap:8px; align-items:center;">
            <a class="btn btn-ghost" style="color:var(--g0); background:#e8f5e9; padding:10px 14px; border-radius:12px;"
               href="{{ route('categories.show', $cat) }}">
              View
            </a>

            <a class="iconbtn" href="{{ route('categories.edit', $cat) }}" title="Edit">✎</a>

            <form method="POST" action="{{ route('categories.destroy', $cat) }}" style="margin:0;">
              @csrf
              @method('DELETE')
              <button class="iconbtn danger" type="submit" onclick="return confirm('Delete this category?')">×</button>
            </form>
          </div>
        </div>
      @empty
        <div class="empty-state">
          <div class="empty-icon">🏷️</div>
          <p>No categories found.</p>
        </div>
      @endforelse
    </div>

    <div style="margin-top:16px;">
      {{ $categories->links() }}
    </div>
  </div>

@endsection
