<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Bookstore')</title>

  {{-- If you have your CSS file --}}
  <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
  <div class="wrap">

    {{-- TOPBAR --}}
    <div class="topbar">
      <div class="brand">
        <div class="badge"></div>
        <div>
          <h1>@yield('page_title', 'Bookstore')</h1>
          <p>@yield('page_subtitle', 'Browse books and categories')</p>
        </div>
      </div>

      <div class="actions">
        <a class="btn btn-ghost" href="{{ route('home') }}">Home</a>
        <a class="btn btn-ghost" href="{{ route('books.index') }}">Books</a>
        <a class="btn btn-ghost" href="{{ route('categories.index') }}">Categories</a>

        <!-- Log out -->
        @auth
          <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button class="btn btn-dark" type="submit">Logout</button>
          </form>
        @else
          <a class="btn btn-dark" href="{{ route('login') }}">Login</a>
        @endauth
      </div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
      <div class="card" style="margin-top:18px;border-left:6px solid #22c55e;">
        <h2 style="margin:0;font-size:16px;">Success</h2>
        <p style="margin-top:6px;">{{ session('success') }}</p>
      </div>
    @endif

    @if(session('error'))
      <div class="card" style="margin-top:18px;border-left:6px solid #ef4444;">
        <h2 style="margin:0;font-size:16px;">Error</h2>
        <p style="margin-top:6px;">{{ session('error') }}</p>
      </div>
    @endif

    {{-- MAIN CONTENT --}}
    <div class="grid-layout">
      @yield('content')
    </div>

  </div>
</body>
</html>
