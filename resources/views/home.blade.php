@extends('layouts.app')

@section('title', 'Home')
@section('page_title', 'Bookstore Dashboard')
@section('page_subtitle', 'Featured books and category overview')

@section('content')

  {{-- LEFT (1/4): Quick Actions + Categories --}}
  <div class="card add-task-card">
    <h2>Quick Actions</h2>
    <p>Jump to the main sections.</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <a class="btn btn-dark" href="{{ route('books.index') }}">Browse Books</a>
      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('categories.index') }}">View Categories</a>
      <a class="btn btn-dark" href="{{ route('books.create') }}">+ Add Book</a>
      <a class="btn btn-dark" href="{{ route('categories.create') }}">+ Add Category</a>
    </div>

    <hr style="border:none;border-top:1px solid var(--border); margin:18px 0;">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
      <div>
        <h2 style="font-size:17px;">Categories</h2>
        <p style="margin-top:6px;">Book count per category</p>
      </div>
      <div class="task-count">{{ $categories->count() }}</div>
    </div>

    <div class="tasks-container" style="margin-top:14px;">
      @forelse($categories as $cat)
        <a href="{{ route('categories.show', $cat) }}" style="text-decoration:none;">
          <div class="task">
            <div class="task-title">
              <div style="font-weight:800; color:#1e293b;">{{ $cat->name }}</div>
              <div style="font-size:13px;color:var(--muted);margin-top:4px;">
                {{ $cat->books_count }} books
              </div>
            </div>
            <div class="iconbtn" title="Open">›</div>
          </div>
        </a>
      @empty
        <div class="empty-state">
          <div class="empty-icon">🏷️</div>
          <p>No categories yet.</p>
        </div>
      @endforelse
    </div>
  </div>

  {{-- RIGHT (3/4): Featured Books --}}
  <div class="card tasks-list-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px;">
      <div>
        <h2>Featured Books</h2>
        <p>Latest additions to your bookstore.</p>
      </div>

      <a class="btn btn-dark" href="{{ route('books.index') }}">View All</a>
    </div>

    @if($featuredBooks->count())
      {{-- simple responsive grid using inline styles --}}
      <div style="margin-top:16px; display:grid; grid-template-columns: 1fr; gap:12px;">
        @foreach($featuredBooks as $book)
          <div class="task" style="align-items:flex-start;">
            <div class="task-title">
              <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                <div style="font-weight:900; font-size:15px;">
                  {{ $book->title }}
                </div>
                <div class="task-count" style="background:#e8f5e9;">
                  {{ $book->category->name ?? 'No category' }}
                </div>
              </div>

              <div style="font-size:13px;color:var(--muted);margin-top:6px;">
                {{ $book->author }} • ₱{{ number_format($book->price ?? 0, 2) }}
              </div>

              @if(!empty($book->description))
                <div style="font-size:13px;color:var(--muted);margin-top:8px; line-height:1.6;">
                  {{ \Illuminate\Support\Str::limit($book->description, 140) }}
                </div>
              @endif

              <div style="display:flex; gap:10px; margin-top:12px;">
                <a class="btn btn-ghost"
                   style="color:var(--g0); background:#e8f5e9; padding:10px 14px; border-radius:12px;"
                   href="{{ route('books.show', $book) }}">
                  View
                </a>
                <a class="iconbtn" href="{{ route('books.edit', $book) }}" title="Edit">✎</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- make it 2 or 3 columns on bigger screens (tiny inline CSS) --}}
      <style>
        @media (min-width: 768px){
          .tasks-list-card > div[style*="display:grid"]{
            grid-template-columns: 1fr 1fr;
          }
        }
        @media (min-width: 1100px){
          .tasks-list-card > div[style*="display:grid"]{
            grid-template-columns: 1fr 1fr;
          }
        }
      </style>
    @else
      <div class="empty-state">
        <div class="empty-icon">✨</div>
        <p>No featured books yet. Add your first book.</p>
      </div>
    @endif

  </div>

@endsection
