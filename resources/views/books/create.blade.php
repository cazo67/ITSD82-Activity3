@extends('layouts.app')

@section('title', 'Add Book')
@section('page_title', 'Add Book')
@section('page_subtitle', 'Create a new book record')

@section('content')

  {{-- LEFT (1/4): Tips / Actions --}}
  <div class="card add-task-card">
    <h2>Guide</h2>
    <p>Fill out the details carefully. ISBN must be unique.</p>

    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Image Upload</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Optional. Max 2MB (2048KB).
          </div>
        </div>
      </div>

      <div class="task" style="justify-content:flex-start;">
        <div class="task-title">
          <div style="font-weight:800;">Stock & Price</div>
          <div style="font-size:13px;color:var(--muted);margin-top:4px;">
            Stock must be 0 or more. Price must be numeric.
          </div>
        </div>
      </div>

      <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.index') }}">Back to Books</a>
    </div>
  </div>

  {{-- RIGHT (3/4): Form --}}
  <div class="card tasks-list-card">
    <div>
      <h2>Book Information</h2>
      <p>All fields marked required must be filled.</p>
    </div>

    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data"
          style="margin-top:16px; display:flex; flex-direction:column; gap:12px;">
      @csrf

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Category *</label>
        <select class="input" name="category_id" required>
          <option value="">Select category</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
        @error('category_id') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:grid; grid-template-columns: 1fr; gap:12px;">
        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Title *</label>
          <input class="input" name="title" value="{{ old('title') }}" placeholder="e.g., Clean Code" required>
          @error('title') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Author *</label>
          <input class="input" name="author" value="{{ old('author') }}" placeholder="e.g., Robert C. Martin" required>
          @error('author') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">ISBN *</label>
          <input class="input" name="isbn" value="{{ old('isbn') }}" placeholder="e.g., 978-..." required>
          @error('isbn') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Price (₱) *</label>
          <input class="input" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required>
          @error('price') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Stock Quantity *</label>
          <input class="input" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required>
          @error('stock_quantity') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>

        <div>
          <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Cover Image</label>
          <input class="input" type="file" name="cover_image" accept="image/*">
          @error('cover_image') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
        </div>
      </div>

      <div>
        <label style="font-size:13px;font-weight:700;color:var(--muted);display:block;margin-bottom:6px;">Description</label>
        <textarea class="input" name="description" rows="4" placeholder="Optional description...">{{ old('description') }}</textarea>
        @error('description') <div style="margin-top:6px;color:#b91c1c;font-size:13px;">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex; gap:10px; margin-top:6px;">
        <button class="btn btn-dark" type="submit">Save Book</button>
        <a class="btn btn-ghost" style="text-align:center;" href="{{ route('books.index') }}">Cancel</a>
      </div>

    </form>
  </div>

@endsection
