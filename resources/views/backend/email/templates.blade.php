@extends('layouts.backend')
@section('title', 'Templates')
@section('content')
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="clients-head">
      <div>
        <h1>Write the email</h1>
        <p>Templates can use {client_name}, {licence_type}, {reference}, {expiry_date}, and {days_left}.</p>
      </div>
      @if (auth()->user()->hasPermission('reminders.manage'))
        <div class="clients-actions"><a class="admin-btn solid" href="{{ route('admin.email.templates.create') }}">New template</a></div>
      @endif
    </header>
    <div class="clients-table-wrap">
      <table class="clients-table email-table">
        <thead><tr><th>Name</th><th>Subject</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($templates as $template)
            <tr>
              <td>{{ $template->name }}</td>
              <td>{{ $template->subject }}</td>
              <td><a class="row-btn" href="{{ route('admin.email.templates.edit', $template) }}">Edit</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($templates->isEmpty())
        <p class="clients-empty">No templates yet.</p>
      @endif
    </div>
  </section>
@endsection
