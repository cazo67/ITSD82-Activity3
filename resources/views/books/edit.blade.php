@extends('layouts.app')

@section('title', 'Edit Book')
@section('page_title', 'Edit Book')
@section('page_subtitle', 'Update book information')

@section('content')

  {{-- LEFT (1/4): Current Info --}}
  <div class="card add-task-card">
    <h2>Current</h2>
    <p>Editing: <strong>{{ $book->title }}</strong></p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Category</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            {{ $book->category->name ?? 'No category' }}
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">ISBN</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            {{ $book->isbn }}
          </div>
        </div>
      </div>

      @if($book->cover_image)
        <div class="task" style="justify-content:flex-start;">
          <div class="task-title">
            <div style="font-weight:800;">Cover</div>
            <div style="font-size:13px;color:var(--muted);margin-top:8px;">
              <img src="{{ asset('storage/'.$book->cover_image) }}" alt="Cover"
                   style="width:100%;max-width:220px;border-radius:14px;border:1px solid var(--border);">
            </div>
          </div>
        </div>
      @endif

      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.show', $book) }}">Back to Details</a>
    </div>
  </div>

  {{-- RIGHT (3/4): Edit Form --}}
  <div class="card tasks-list-card">
    <div>
      <h2>Update Book</h2>
      <p>Upload a new cover image if you want to replace the old one.</p>
    </div>

    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data"
          style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
      @csrf
      @method('PUT')

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Category *</label>
        <select class="input" name="category_id" required>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
              @selected(old('category_id', $book->category_id) == $cat->id)>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
        @error('category_id') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Title *</label>
        <input class="input" name="title" value="{{ old('title', $book->title) }}" required>
        @error('title') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Author *</label>
        <input class="input" name="author" value="{{ old('author', $book->author) }}" required>
        @error('author') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">ISBN *</label>
          <input class="input" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
          @error('isbn') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Price (₱) *</label>
          <input class="input" type="number" step="0.01" min="0" name="price"
                 value="{{ old('price', $book->price) }}" required>
          @error('price') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Stock Quantity *</label>
          <input class="input" type="number" min="0" name="stock_quantity"
                 value="{{ old('stock_quantity', $book->stock_quantity) }}" required>
          @error('stock_quantity') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">New Cover Image</label>
          <input class="input" type="file" name="cover_image" accept="image/*">
          @error('cover_image') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Description</label>
        <textarea class="input" name="description" rows="4">{{ old('description', $book->description) }}</textarea>
        @error('description') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex; gap:10px; margin-top:6px;">
        <button class="btn btn-dark" type="submit">Update Book</button>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.show', $book) }}">Cancel</a>
      </div>

    </form>
  </div>

@endsection
