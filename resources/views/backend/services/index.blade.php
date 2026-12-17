@extends('layouts.backend')

@section('title', 'Services')

@section('content')
  <section class="clients-page">
    <header class="clients-head">
      <div>
        <h1>Services</h1>
        <p>Search and manage the service catalogue.</p>
      </div>
      <div class="clients-actions">
        <a class="admin-btn solid" href="{{ route('admin.services.create') }}">
          @include('backend.partials.search-icons', ['icon' => 'plus'])
          New service
        </a>
      </div>
    </header>
    <form class="clients-panel" method="get" action="{{ route('admin.services.index') }}">
      <div class="clients-search">
        <label class="clients-search-field">
          @include('backend.partials.search-icons', ['icon' => 'search'])
          <input name="q" value="{{ $q }}" placeholder="Search name, group, or slug" aria-label="Search services" autocomplete="off">
        </label>
        <a class="admin-btn ghost" href="{{ route('admin.services.index') }}">Clear</a>
        <button class="admin-btn solid" type="submit">Search</button>
      </div>
      <div class="clients-filters">
        <span>Filter</span>
        <a href="{{ route('admin.services.index', request()->except('status', 'page')) }}" @class(['filter-chip', 'is-on' => $status === ''])>All</a>
        <a href="{{ route('admin.services.index', array_merge(request()->except('page'), ['status' => 'published'])) }}" @class(['filter-chip', 'is-on' => $status === 'published'])>Published</a>
        <a href="{{ route('admin.services.index', array_merge(request()->except('page'), ['status' => 'draft'])) }}" @class(['filter-chip', 'is-on' => $status === 'draft'])>Draft</a>
      </div>
    </form>
    <div class="clients-table-wrap">
      <table class="clients-table services-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Group</th>
            <th>Order</th>
            <th>Status</th>
            <th class="actions">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($services as $service)
            <tr>
              <td><div class="service-name"><strong>{{ $service->name }}</strong><span>{{ $service->summary }}</span></div></td>
              <td>{{ $service->group_name }}</td>
              <td>{{ $service->display_order }}</td>
              <td><span class="status-label {{ $service->status }}">{{ \App\Support\AdminLook::label($service->status) }}</span></td>
              <td>
                <div class="row-actions">
                  <a class="row-btn" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                  <a class="row-btn danger" href="{{ route('admin.services.index', array_merge(request()->query(), ['delete' => $service->id])) }}">Delete</a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      @if ($services->isEmpty())
        <p class="clients-empty">No services match this search.</p>
      @endif
      @include('backend.partials.pager', ['rows' => $services, 'noun' => $services->total() === 1 ? 'service' : 'services', 'emptyNoun' => 'services'])
    </div>
    @include('backend.partials.confirm', ['confirm' => $deleting ? [
      'title' => 'Delete service?',
      'body' => 'Are you sure you want to delete '.$deleting->name.'?',
      'cancel' => route('admin.services.index', request()->except('delete')),
      'action' => route('admin.services.destroy', $deleting),
    ] : null])
  </section>
@endsection
