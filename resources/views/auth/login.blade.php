@extends('layouts.backend', ['showNav' => false])

@section('title', 'Staff sign in')

@section('content')
  <main class="admin-login">
    <h1>Staff sign in</h1>
    <p>This area is for Dev Consultancy Limited staff.</p>
    @if (session('status'))
      <p>{{ session('status') }}</p>
    @endif
    <form class="enquiry-form" method="post" action="/admin/login">
      @csrf
      <label>
        Email
        <input name="email" value="{{ old('email', 'admin@dcl.local') }}" type="email" required autocomplete="username">
      </label>
      <label>
        Password
        <span class="password-field">
          <input id="login-password" name="password" type="password" required autocomplete="current-password">
          <button class="password-toggle" type="button" aria-controls="login-password" aria-label="Show password" aria-pressed="false">
            <svg class="password-eye" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" hidden>
              <path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
              <circle cx="12" cy="12" r="2.6"></circle>
            </svg>
            <svg class="password-eye-off" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
              <path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
              <circle cx="12" cy="12" r="2.6"></circle>
              <path d="M4 4l16 16"></path>
            </svg>
          </button>
        </span>
      </label>
      @error('email')
        <p class="form-error">{{ $message }}</p>
      @enderror
      <button class="button" type="submit">Sign in</button>
    </form>
  </main>
  <script>
    (function () {
      var input = document.getElementById('login-password')
      var button = document.querySelector('.password-toggle')
      if (!input || !button) return
      button.addEventListener('click', function () {
        var show = input.type === 'password'
        input.type = show ? 'text' : 'password'
        button.setAttribute('aria-pressed', show ? 'true' : 'false')
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password')
        button.querySelector('.password-eye').toggleAttribute('hidden', !show)
        button.querySelector('.password-eye-off').toggleAttribute('hidden', show)
      })
    })()
  </script>
@endsection
