@extends('layouts.app')

@section('title', 'Books')
@section('page_title', 'Books')
@section('page_subtitle', 'Filter, search, and browse')

@section('content')

  {{-- LEFT CARD (1/4): Filters --}}
  <div class="card add-task-card">
    <h2>Filters</h2>
    <p>Search and filter by category.</p>

    <form method="GET" action="{{ route('books.index') }}" style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <select class="input" name="category">
        <option value="">All categories</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
            {{ $cat->name }}
          </option>
        @endforeach
      </select>

      <input class="input" type="text" name="search" placeholder="Search title/author"
             value="{{ request('search') }}">

      <button class="btn btn-dark" type="submit">Apply</button>

      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.index') }}">Reset</a>

      <hr style="border:none;border-top:1px solid var(--border); margin:14px 0;">

      <a class="btn btn-dark" href="{{ route('books.create') }}">+ Add Book</a>
    </form>
  </div>

  {{-- RIGHT CARD (3/4): Books list --}}
  <div class="card tasks-list-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px;">
      <div>
        <h2>Book List</h2>
        <p>Showing results based on your filters.</p>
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
              {{ $book->author }} • {{ $book->category->name ?? 'No category' }}
            </div>
          </div>

          <div style="display:flex; gap:8px; align-items:center;">
            <a class="btn btn-ghost" style="color:var(--g0); background:#e8f5e9; padding:10px 14px; border-radius:12px;"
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
          <div class="empty-icon">📚</div>
          <p>No books found. Try changing filters.</p>
        </div>
      @endforelse
    </div>

    <div style="margin-top:16px;">
      {{ $books->links() }}
    </div>
  </div>

@endsection
