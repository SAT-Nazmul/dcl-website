@extends('layouts.backend')

@section('title', $enquiry->name)

@section('content')
  <section class="client-form">
    <header class="client-form-head">
      <div>
        <p class="client-crumb">
          <a href="{{ route('admin.enquiries.index') }}">Enquiries</a>
          <span>/</span>
          {{ $enquiry->name }}
        </p>
        <h1>{{ $enquiry->name }}</h1>
        <p>Received {{ $enquiry->created_at?->format('j M Y') ?? '—' }} from the {{ $enquiry->source }} page.</p>
      </div>
      <div class="client-form-actions">
        <a class="admin-btn ghost" href="{{ route('admin.enquiries.index') }}">Back</a>
      </div>
    </header>
    <section class="client-card enquiry-detail">
      <dl>
        <div><dt>Phone</dt><dd><a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></dd></div>
        <div><dt>Service</dt><dd>{{ $serviceName ?: 'Not chosen' }}</dd></div>
        <div><dt>Page</dt><dd>{{ \App\Support\AdminLook::label($enquiry->source) }}</dd></div>
        <div><dt>Message</dt><dd>{{ $enquiry->message }}</dd></div>
      </dl>
    </section>
  </section>
@endsection
