@extends('layouts.backend')

@section('title', 'Users')

@section('content')
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <h1>Users</h1>
        <p>Search and manage user accounts.</p>
      </div>
      <div class="clients-actions">
        <a class="admin-btn solid" href="{{ route('admin.users.create') }}">
          @include('backend.partials.search-icons', ['icon' => 'plus'])
          New user
        </a>
      </div>
    </header>
    <form class="clients-panel" method="get" action="{{ route('admin.users.index') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search name, email, phone, or NID" aria-label="Search users" autocomplete="off">
        </label>
        <a class="admin-btn ghost" href="{{ route('admin.users.index') }}">Clear</a>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
      <div class="clients-filters">
        <span>Role</span>
        <a href="{{ route('admin.users.index', request()->except('role', 'page')) }}" @class(['filter-chip', 'is-on' => $role === ''])>All</a>
        @foreach ($roles as $item)
          <a href="{{ route('admin.users.index', array_merge(request()->except('page'), ['role' => $item->slug])) }}" @class(['filter-chip', 'is-on' => $role === $item->slug])>{{ $item->name }}</a>
        @endforeach
      </div>
    </form>
    <div class="clients-table-wrap">
      <table class="clients-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Phone</th>
            <th class="col-address">Address</th>
            <th>NID</th>
            <th>Email</th>
            <th>Role</th>
            <th class="actions">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $user)
            <tr>
              <td>
                <div class="client-person">
                  <span class="client-avatar" style="{{ \App\Support\AdminLook::toneStyle($user->name) }}">{{ \App\Support\AdminLook::initials($user->name) }}</span>
                  <strong>{{ $user->name }}</strong>
                </div>
              </td>
              <td class="client-contact">{{ $user->phone ?: '—' }}</td>
              <td>{{ $user->address ?: '—' }}</td>
              <td>{{ $user->nid ?: '—' }}</td>
              <td class="client-contact">{{ $user->email }}</td>
              <td><span class="type-pill role">{{ $user->role?->name ?? '—' }}</span></td>
              <td>
                <div class="row-actions">
                  <a class="row-btn" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                  @if (! auth()->user()->is($user))
                    <a class="row-btn danger" href="{{ route('admin.users.index', array_merge(request()->query(), ['delete' => $user->id])) }}">Delete</a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($users->isEmpty())
        <p class="clients-empty">No users match this search.</p>
      @endif
      @include('backend.partials.pager', ['rows' => $users, 'noun' => $users->total() === 1 ? 'user' : 'users', 'emptyNoun' => 'users'])
    </div>
    @include('backend.partials.confirm', ['confirm' => $deleting ? [
      'title' => 'Delete user?',
      'body' => 'Are you sure you want to delete '.$deleting->name.'?',
      'cancel' => route('admin.users.index', request()->except('delete')),
      'action' => route('admin.users.destroy', $deleting),
    ] : null])
  </section>
@endsection
