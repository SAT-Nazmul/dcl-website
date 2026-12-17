@extends('layouts.backend')

@section('title', 'Clients')

@section('content')
  @php
    $canImport = auth()->user()->hasPermission('clients.import');
    $canManage = auth()->user()->hasPermission('clients.manage');
    $canClear = $q !== '';
  @endphp
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <h1>Clients</h1>
        <p>Search, manage and import your client records.</p>
      </div>
      <div class="clients-actions">
        @if ($canImport)
          <a class="admin-btn ghost" href="{{ route('admin.clients.import') }}">
            @include('backend.partials.search-icons', ['icon' => 'upload'])
            Import client list
          </a>
        @endif
        @if ($canManage)
          <a class="admin-btn solid" href="{{ route('admin.clients.create') }}">
            @include('backend.partials.search-icons', ['icon' => 'plus'])
            New client
          </a>
        @endif
      </div>
    </header>

    <form class="clients-panel" method="get" action="{{ route('admin.clients.index') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search name, email, phone, or client ID" aria-label="Search clients" autocomplete="off">
          @if ($canClear)
            <a class="clients-search-clear" href="{{ route('admin.clients.index', request()->except('q', 'page')) }}" aria-label="Clear search">
              @include('backend.partials.search-icons', ['icon' => 'clear'])
            </a>
          @endif
        </label>
        <a class="admin-btn ghost" href="{{ route('admin.clients.index') }}" @if (! $canClear) aria-disabled="true" @endif>Clear</a>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
      <div class="clients-filters">
        <span>Filter</span>
        <a href="{{ route('admin.clients.index', request()->except('type', 'page')) }}" @class(['filter-chip', 'is-on' => $type === ''])>All</a>
        <a href="{{ route('admin.clients.index', array_merge(request()->except('page'), ['type' => 'individual'])) }}" @class(['filter-chip', 'is-on' => $type === 'individual'])>Individual</a>
        <a href="{{ route('admin.clients.index', array_merge(request()->except('page'), ['type' => 'company'])) }}" @class(['filter-chip', 'is-on' => $type === 'company'])>Company</a>
        <span class="filter-gap"></span>
        <a href="{{ route('admin.clients.index', $status === 'active' ? request()->except('status', 'page') : array_merge(request()->except('page'), ['status' => 'active'])) }}" @class(['filter-chip', 'is-on' => $status === 'active'])>Active</a>
        <a href="{{ route('admin.clients.index', $status === 'inactive' ? request()->except('status', 'page') : array_merge(request()->except('page'), ['status' => 'inactive'])) }}" @class(['filter-chip', 'is-on' => $status === 'inactive'])>Inactive</a>
      </div>
    </form>

    <div class="clients-table-wrap">
      <table class="clients-table">
        <thead>
          <tr>
            <th class="col-id">ID</th>
            <th class="col-name">Name</th>
            <th class="col-address">Address</th>
            <th class="col-email">Email</th>
            <th class="col-phone">Phone</th>
            <th class="col-type">Type</th>
            <th class="col-status">Status</th>
            <th class="col-actions">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($clients as $client)
            @php
              $email = $client->contacts->first(fn ($contact) => $contact->kind === 'email' && $contact->is_primary)?->value
                ?? $client->contacts->firstWhere('kind', 'email')?->value;
              $phone = $client->contacts->first(fn ($contact) => $contact->kind === 'phone' && $contact->is_primary)?->value
                ?? $client->contacts->firstWhere('kind', 'phone')?->value;
              $address = trim((string) $client->address) !== '' ? $client->address : collect([$client->city, $client->country])->filter()->join(', ');
            @endphp
            <tr>
              <td class="client-id col-id" data-label="ID">{{ $client->client_code }}</td>
              <td class="col-name" data-label="Name">
                <div class="client-person">
                  <span class="client-avatar" style="{{ \App\Support\AdminLook::toneStyle($client->name) }}">{{ \App\Support\AdminLook::initials($client->name) }}</span>
                  <strong>{{ $client->name }}</strong>
                </div>
              </td>
              <td class="col-address" data-label="Address">{{ $address !== '' ? $address : '—' }}</td>
              <td class="client-contact col-email" data-label="Email">{{ $email ?: '—' }}</td>
              <td class="client-contact col-phone" data-label="Phone">{{ $phone ?: '—' }}</td>
              <td class="col-type" data-label="Type"><span class="type-pill {{ $client->type }}">{{ \App\Support\AdminLook::label($client->type) }}</span></td>
              <td class="col-status" data-label="Status"><span class="status-label {{ $client->status }}">{{ \App\Support\AdminLook::label($client->status) }}</span></td>
              <td class="col-actions" data-label="Actions">
                <div class="row-actions">
                  <a class="row-btn" href="{{ route('admin.clients.edit', $client) }}">{{ $canManage ? 'Edit' : 'View' }}</a>
                  @if ($canManage)
                    <a class="row-btn danger" href="{{ route('admin.clients.index', array_merge(request()->query(), ['delete' => $client->id])) }}">Delete</a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($clients->isEmpty())
        <p class="clients-empty">No clients match this search.</p>
      @endif
      @include('backend.partials.pager', ['rows' => $clients, 'noun' => $clients->total() === 1 ? 'client' : 'clients', 'emptyNoun' => 'clients'])
    </div>

    @include('backend.partials.confirm', ['confirm' => $deleting ? [
      'title' => 'Delete client?',
      'body' => 'Are you sure you want to delete '.$deleting->name.'? This client record will be removed.',
      'cancel' => route('admin.clients.index', request()->except('delete')),
      'action' => route('admin.clients.destroy', $deleting),
    ] : null])
  </section>
@endsection
