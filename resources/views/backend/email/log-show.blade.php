@extends('layouts.backend')
@section('title', 'Email')
@section('content')
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="client-form-head">
      <div>
        <p class="client-crumb"><a href="{{ route('admin.email.log') }}">Email log</a><span>/</span>{{ $email['client_name'] ?: $email['recipient'] }}</p>
        <h1>{{ $email['client_name'] ?: $email['recipient'] }}</h1>
        <p>{{ $email['subject'] }}</p>
      </div>
      <div class="client-form-actions"><a class="admin-btn ghost" href="{{ route('admin.email.log') }}">Back</a></div>
    </header>
    <section class="client-card enquiry-detail">
      <dl>
        <div><dt>Status</dt><dd>{{ \App\Support\AdminLook::label($email['status']) }}</dd></div>
        <div><dt>To</dt><dd>{{ $email['recipient'] }}</dd></div>
        <div><dt>Type</dt><dd>{{ \App\Support\AdminLook::label($email['kind']) }}</dd></div>
        @if ($email['error'])
          <div><dt>Error</dt><dd>{{ $email['error'] }}</dd></div>
        @endif
        <div><dt>Message</dt><dd class="rich-text">{!! \App\Support\RichText::html($email['body']) !!}</dd></div>
      </dl>
    </section>
  </section>
@endsection
