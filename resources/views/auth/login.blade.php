<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="{{ asset('auth.css') }}">
</head>
<body>
  <div class="card">
    <div class="left">
      <div class="glow1"></div>
      <div class="glow2"></div>

      <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div style="font-size:34px;font-weight:800;line-height:1;">✳</div>
        <div style="width:40px;height:40px;border-radius:16px;background:rgba(255,255,255,.12);backdrop-filter:blur(10px);"></div>
      </div>

      <div>
        <div style="font-size:13px;opacity:.9;">Welcome back</div>
        <div style="margin-top:10px;font-size:32px;font-weight:700;line-height:1.15;">
            Access your personal library anytime
        </div>
        <div style="margin-top:10px;font-size:14px;opacity:.88;max-width:420px;">
            Keep your saved books and activity private — tied to your account.
        </div>
      </div>

      <div style="font-size:12px;opacity:.8;">
        Laboratory Activity 3 - Web Software
      </div>
    </div>

    <div class="right">
      <div class="brand">
        <div class="badge"></div>
        <div>
          <h1>Login</h1>
          <p>Access your account</p>
        </div>
      </div>

      @if(session('error'))
        <div class="error">{{ session('error') }}</div>
      @endif

      <form class="form" method="POST" action="/login">
        @csrf

        <div>
          <label>Your email</label>
          <input name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" required>
          @error('email')
            <div style="margin-top:8px;color:#b91c1c;font-size:13px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label>Password</label>
          <input name="password" type="password" placeholder="••••••••" required>
          @error('password')
            <div style="margin-top:8px;color:#b91c1c;font-size:13px;">{{ $message }}</div>
          @enderror
        </div>

        <button class="btn" type="submit">Get Started</button>
      </form>

      <div class="small">
        Don’t have an account? <a href="/register">Sign up</a>
      </div>
    </div>
  </div>
</body>
</html>
