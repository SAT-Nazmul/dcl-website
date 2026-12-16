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
        <input name="password" type="password" required autocomplete="current-password">
      </label>
      @error('email')
        <p class="form-error">{{ $message }}</p>
      @enderror
      <button class="button" type="submit">Sign in</button>
    </form>
  </main>
@endsection
