@extends('layouts.backend')
@section('title', 'Reminder rules')
@section('content')
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="clients-head">
      <div>
        <h1>Set the schedule</h1>
        <p>A rule decides which template is sent, and how many days before expiry.</p>
      </div>
      @if (auth()->user()->hasPermission('reminders.manage'))
        <div class="clients-actions"><a class="admin-btn solid" href="{{ route('admin.email.rules.create') }}">New rule</a></div>
      @endif
    </header>
    <div class="clients-table-wrap">
      <table class="clients-table email-table">
        <thead><tr><th>Rule</th><th>Schedule</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($rules as $rule)
            <tr>
              <td><div class="service-name"><strong>{{ $rule['name'] }}</strong><span>{{ $rule['applies_to'] }}</span></div></td>
              <td>{{ $rule['schedule'] }}</td>
              <td><span class="status-label {{ $rule['status'] }}">{{ \App\Support\AdminLook::label($rule['status']) }}</span></td>
              <td><a class="row-btn" href="{{ route('admin.email.rules.edit', $rule['id']) }}">Edit</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($rules->isEmpty())
        <p class="clients-empty">No reminder rules yet.</p>
      @endif
    </div>
  </section>
@endsection
