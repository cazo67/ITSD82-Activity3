@extends('layouts.app')

@section('title', $category->name)
@section('page_title', 'Category')
@section('page_subtitle', 'View category details and books')

@section('content')

  {{-- LEFT (1/4): Category Info --}}
  <div class="card add-task-card">
    <h2>{{ $category->name }}</h2>
    <p>{{ $category->description ?? 'No description provided.' }}</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Books in this category</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            {{ $books->total() }} total
          </div>
        </div>
      </div>

      <div style="display:flex; gap:10px; margin-top:4px;">
        <a class="btn btn-dark" href="{{ route('categories.edit', $category) }}">Edit</a>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.index') }}">Back</a>
      </div>

      <form method="POST" action="{{ route('categories.destroy', $category) }}" style="margin-top:6px;">
        @csrf
        @method('DELETE')
        <button class="btn btn-dark" type="submit"
                onclick="return confirm('Delete this category?')"
                style="background:#0f172a;">
          Delete Category
        </button>
      </form>
    </div>
  </div>

  {{-- RIGHT (3/4): Books List --}}
  <div class="card tasks-list-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px;">
      <div>
        <h2>Books Under "{{ $category->name }}"</h2>
        <p>These are the books assigned to this category.</p>
      </div>

      <div class="task-count">
        {{ $books->total() }} total
      </div>
    </div>

    <div class="tasks-container" style="margin-top:16px;">
      @forelse($books as $book)
        <div class="task">
          <div class="task-title">
            <div style="font-weight:800;">{{ $book->title }}</div>
            <div style="font-size:13px; color:var(--muted); margin-top:4px;">
              {{ $book->author }} • ₱{{ number_format($book->price, 2) }} • Stock: {{ $book->stock_quantity }}
            </div>
          </div>

          <div style="display:flex; gap:8px; align-items:center;">
            <a class="btn btn-ghost"
               style="color:var(--g0); background:#e8f5e9; padding:10px 14px; border-radius:12px;"
               href="{{ route('books.show', $book) }}">
              View
            </a>

            <a class="iconbtn" href="{{ route('books.edit', $book) }}" title="Edit">✎</a>

            <form method="POST" action="{{ route('books.destroy', $book) }}" style="margin:0;">
              @csrf
              @method('DELETE')
              <button class="iconbtn danger" type="submit" onclick="return confirm('Delete this book?')">×</button>
            </form>
          </div>
        </div>
      @empty
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <p>No books found in this category yet.</p>
        </div>
      @endforelse
    </div>

    <div style="margin-top:16px;">
      {{ $books->links() }}
    </div>
  </div>

@endsection
