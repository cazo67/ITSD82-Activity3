@extends('layouts.app')

@section('title', $book->title)
@section('page_title', 'Book Details')
@section('page_subtitle', 'View book info and reviews')

@section('content')

  {{-- LEFT (1/4): Book Info --}}
  <div class="card add-task-card">
    <h2>{{ $book->title }}</h2>
    <p>by {{ $book->author }}</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Category</div>
          <div style="font-size:13px; color:var(--muted); margin-top:4px;">
            {{ $book->category->name ?? 'No category' }}
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">ISBN</div>
          <div style="font-size:13px; color:var(--muted); margin-top:4px;">
            {{ $book->isbn }}
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Price</div>
          <div style="font-size:13px; color:var(--muted); margin-top:4px;">
            ₱{{ number_format($book->price, 2) }}
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Stock</div>
          <div style="font-size:13px; color:var(--muted); margin-top:4px;">
            {{ $book->stock_quantity }}
          </div>
        </div>
      </div>

      @if($book->description)
        <div class="task" style="justify-content:flex-start;">
          <div class="task-title">
            <div style="font-weight:800;">Description</div>
            <div style="font-size:13px; color:var(--muted); margin-top:4px; line-height:1.6;">
              {{ $book->description }}
            </div>
          </div>
        </div>
      @endif

      <div style="display:flex; gap:10px; margin-top:4px;">
        <a class="btn btn-dark" href="{{ route('books.edit', $book) }}">Edit</a>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.index') }}">Back</a>
      </div>
    </div>
  </div>

  {{-- RIGHT (3/4): Reviews + Form --}}
  <div class="card tasks-list-card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:14px;">
      <div>
        <h2>Reviews</h2>
        <p>Leave a rating (1–5) and a comment.</p>
      </div>

      <div class="task-count">
        {{ $book->reviews->count() }} reviews
      </div>
    </div>

    {{-- REVIEW FORM --}}
    <div style="margin-top:16px;">
      @auth
        <form method="POST" action="{{ route('reviews.store', $book) }}"
              style="display:flex; flex-direction:column; gap:10px;">
          @csrf

          <div style="display:grid; grid-template-columns: 1fr; gap:10px;">
            <select class="input" name="rating" required>
              <option value="">Select rating</option>
              @for($i=1; $i<=5; $i++)
                <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }}</option>
              @endfor
            </select>

            <textarea class="input" name="comment" rows="3" maxlength="1000"
                      placeholder="Write a comment (optional)">{{ old('comment') }}</textarea>
          </div>

          @error('rating')
            <div style="color:#b91c1c;font-size:13px;">{{ $message }}</div>
          @enderror
          @error('comment')
            <div style="color:#b91c1c;font-size:13px;">{{ $message }}</div>
          @enderror

          <div style="display:flex; gap:10px;">
            <button class="btn btn-dark" type="submit">Submit / Update Review</button>
          </div>
        </form>
      @else
        <div class="task" style="margin-top:8px;">
          <div class="task-title">
            <div style="font-weight:800;">Login required</div>
            <div style="font-size:13px; color:var(--muted); margin-top:4px;">
              Please login to submit a review.
            </div>
          </div>
          <a class="btn btn-dark" href="/login">Login</a>
        </div>
      @endauth
    </div>

    <hr style="border:none;border-top:1px solid var(--border); margin:18px 0;">

    {{-- REVIEWS LIST --}}
    <div class="tasks-container">
      @forelse($book->reviews as $review)
        <div class="task">
          <div class="task-title">
            <div style="display:flex; align-items:center; gap:10px;">
              <div style="font-weight:800;">
                {{ $review->user->name ?? 'User' }}
              </div>
              <div class="task-count" style="background:#e8f5e9;">
                ★ {{ $review->rating }}/5
              </div>
            </div>

            @if($review->comment)
              <div style="font-size:13px; color:var(--muted); margin-top:6px; line-height:1.6;">
                {{ $review->comment }}
              </div>
            @endif

            <div style="font-size:12px; color:#94a3b8; margin-top:8px;">
              {{ optional($review->created_at)->format('M d, Y') }}
            </div>
          </div>

          {{-- Delete (owner/admin) --}}
          @auth
            @php
              $canDelete = auth()->id() === $review->user_id || (auth()->user() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin());
            @endphp

            @if($canDelete)
              <form method="POST" action="{{ route('reviews.destroy', $review) }}" style="margin:0;">
                @csrf
                @method('DELETE')
                <button class="iconbtn danger" type="submit"
                        onclick="return confirm('Delete this review?')">
                  ×
                </button>
              </form>
            @endif
          @endauth
        </div>
      @empty
        <div class="empty-state">
          <div class="empty-icon">📝</div>
          <p>No reviews yet. Be the first to review!</p>
        </div>
      @endforelse
    </div>
  </div>

@endsection
