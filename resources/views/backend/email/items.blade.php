@extends('layouts.backend')
@section('title', 'Expiry items')
@section('content')
  <section class="clients-page email-page">
    @include('backend.partials.email-nav')
    <header class="clients-head">
      <div>
        <h1>Expiry items</h1>
        <p>Licences and dates the office is watching.</p>
      </div>
      @if (auth()->user()->hasPermission('reminders.manage'))
        <div class="clients-actions"><a class="admin-btn solid" href="{{ route('admin.email.items.create') }}">Add expiry date</a></div>
      @endif
    </header>
    <form class="clients-panel" method="get" action="{{ route('admin.email.items') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search client, type, reference, or email" aria-label="Search expiry items">
        </label>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
    </form>
    <div class="clients-table-wrap">
      <table class="clients-table email-table">
        <thead>
          <tr><th>Client</th><th>Item</th><th>Reference</th><th>Expiry</th><th>Left</th><th>Reminders</th><th>Action</th></tr>
        </thead>
        <tbody>
          @foreach ($items as $item)
            @php $days = (int) now()->startOfDay()->diffInDays($item->expiry_date->copy()->startOfDay(), false); @endphp
            <tr>
              <td>{{ $item->client?->name ?? '—' }}</td>
              <td>{{ $item->type }}</td>
              <td>{{ $item->reference_no ?: '—' }}</td>
              <td>{{ $item->expiry_date?->format('j M Y') }}</td>
              <td><span class="days-pill {{ \App\Support\AdminLook::daysClass($days) }}">{{ \App\Support\AdminLook::daysLabel($days) }}</span></td>
              <td>{{ $item->reminders_enabled ? 'On' : 'Off' }}</td>
              <td><a class="row-btn" href="{{ route('admin.email.items.edit', $item) }}">Edit</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($items->isEmpty())
        <p class="clients-empty">{{ $q !== '' ? 'No items match this search.' : 'No expiry dates yet.' }}</p>
      @endif
      @include('backend.partials.pager', ['rows' => $items, 'noun' => 'items', 'emptyNoun' => 'items'])
    </div>
  </section>
@endsection
