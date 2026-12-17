@extends('layouts.backend')
@section('title', 'Email log')
@section('content')
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="clients-head">
      <div>
        <h1>Check delivery</h1>
        <p>Every reminder the office has tried to send.</p>
      </div>
    </header>
    <div class="clients-table-wrap">
      <table class="clients-table email-table">
        <thead><tr><th>Date</th><th>Client</th><th>Email type</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @foreach ($rows as $email)
            <tr>
              <td>{{ $email['sent_at'] ? \Illuminate\Support\Carbon::parse($email['sent_at'])->format('d M H:i') : '—' }}</td>
              <td>{{ $email['client_name'] ?: $email['recipient'] }}</td>
              <td>{{ \App\Support\AdminLook::label($email['kind']) }}</td>
              <td><span class="status-label {{ $email['status'] }}">{{ \App\Support\AdminLook::label($email['status']) }}</span></td>
              <td><a class="row-btn" href="{{ route('admin.email.log.show', $email['id']) }}">Open</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($rows->isEmpty())
        <p class="clients-empty">No emails have been sent yet.</p>
      @endif
      @include('backend.partials.pager', ['rows' => $emails, 'noun' => 'emails', 'emptyNoun' => 'emails'])
    </div>
  </section>
@endsection
