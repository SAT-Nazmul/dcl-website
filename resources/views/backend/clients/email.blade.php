@extends('layouts.backend')

@section('title', 'Send email')

@section('content')
  <form class="client-form" method="post" action="{{ route('admin.clients.email.send', $client) }}">
    @csrf
    <header class="client-form-head">
      <div>
        <p class="client-crumb">
          <a href="{{ route('admin.clients.index') }}">Clients</a>
          <span>/</span>
          Send email
        </p>
        <h1>Send email</h1>
        <p>Write a message and send it to {{ $client->name }}.</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.clients.index') }}">Cancel</a>
        @if ($email !== '')
          <button class="admin-btn solid" type="submit">Send email</button>
        @endif
      </div>
    </header>
    @if ($errors->any())
      <p class="form-error">Please correct the highlighted fields.</p>
    @endif
    <section class="client-card">
      <h2>Message</h2>
      <p class="client-card-hint">The email goes to the address saved on this client.</p>
      <div class="client-fields">
        <label class="client-field">To
          <input value="{{ $email !== '' ? $email : 'No email on this client' }}" readonly>
        </label>
        @if ($email === '')
          <p class="client-card-hint">Add an email on the client record before sending.</p>
          <a class="admin-btn ghost" href="{{ route('admin.clients.edit', $client) }}">Edit client</a>
        @else
          <label class="client-field is-wide">Subject *
            <input name="subject" value="{{ old('subject') }}" placeholder="Subject" required>
            @error('subject')<small class="client-field-error">{{ $message }}</small>@enderror
          </label>
          <label class="client-field is-wide">Message *
            <textarea name="body" rows="8" placeholder="Write the email" required>{{ old('body') }}</textarea>
            @error('body')<small class="client-field-error">{{ $message }}</small>@enderror
          </label>
        @endif
      </div>
    </section>
  </form>
@endsection
