@extends('layouts.backend')
@section('title', $item->exists ? 'Edit expiry date' : 'Add expiry date')
@section('content')
  @php $isNew = ! $item->exists; @endphp
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <form class="client-form" method="post" action="{{ $isNew ? route('admin.email.items.store') : route('admin.email.items.update', $item) }}">
      @csrf
      @unless ($isNew) @method('PUT') @endunless
      <header class="clients-head">
        <div>
          <h1>{{ $isNew ? 'Add expiry date' : 'Edit expiry date' }}</h1>
          <p>{{ $isNew ? 'Choose the client, then the licence or compliance item.' : 'The reminder uses the client email and a matching rule.' }}</p>
        </div>
        <div class="clients-actions">
          <a class="admin-btn ghost" href="{{ route('admin.email.items') }}">Back</a>
          <button class="admin-btn solid" type="submit">Save item</button>
        </div>
      </header>
      <section class="client-card">
        <h2>Licence / compliance item</h2>
        <div class="client-fields">
          <label class="client-field">Client
            <select name="client_id" required>
              <option value="">Select a client</option>
              @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected((string) old('client_id', $item->client_id) === (string) $client->id)>{{ $client->name }}</option>
              @endforeach
            </select>
          </label>
          <label class="client-field">Type<input name="type" value="{{ old('type', $item->type) }}" required></label>
          <label class="client-field">Reference no.<input name="reference_no" value="{{ old('reference_no', $item->reference_no) }}"></label>
          <label class="client-field">Issue date<input name="issue_date" type="date" value="{{ old('issue_date', $item->issue_date?->toDateString()) }}"></label>
          <label class="client-field">Expiry date<input name="expiry_date" type="date" value="{{ old('expiry_date', $item->expiry_date?->toDateString()) }}" required></label>
          <label class="client-field">Client email<input name="client_email" type="email" value="{{ old('client_email', $item->client_email) }}"></label>
          <label class="client-field">Assigned staff
            <select name="assigned_user_id">
              <option value="">Unassigned</option>
              @foreach ($staff as $person)
                <option value="{{ $person->id }}" @selected((string) old('assigned_user_id', $item->assigned_user_id) === (string) $person->id)>{{ $person->name }}</option>
              @endforeach
            </select>
          </label>
          <label class="client-check"><input type="checkbox" name="reminders_enabled" value="1" @checked(old('reminders_enabled', $item->reminders_enabled))> Send reminders for this item</label>
        </div>
      </section>
    </form>
  </section>
@endsection
