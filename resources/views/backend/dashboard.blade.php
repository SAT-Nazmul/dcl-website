@extends('layouts.backend')

@section('title', 'Dashboard')

@section('content')
  @php
    $staff = auth()->user();
    $canClients = $staff->hasPermission('clients.view');
    $canManageClients = $staff->hasPermission('clients.manage');
    $canImport = $staff->hasPermission('clients.import');
    $canBlog = $staff->hasPermission('blogs.manage');
    $serviceCount = $clientsByService->count();
  @endphp
  <section class="dash">
    <header class="clients-head">
      <div>
        <h1>Dashboard</h1>
        <p>{{ trim($staff->name) !== '' ? 'Hello, '.trim($staff->name).'. ' : '' }}Active clients, the services they use, and the latest writing.</p>
      </div>
      <div class="clients-actions">
        @if ($canClients)
          <a class="admin-btn ghost" href="{{ route('admin.clients.index') }}">All clients</a>
        @endif
        @if ($canImport)
          <a class="admin-btn ghost" href="{{ route('admin.clients.import') }}">Import</a>
        @endif
        @if ($canManageClients)
          <a class="admin-btn solid" href="{{ route('admin.clients.create') }}">New client</a>
        @endif
        @if ($canBlog)
          <a class="admin-btn ghost" href="{{ route('admin.blog.create') }}">New article</a>
        @endif
      </div>
    </header>

    <div class="dash-stats">
      <article class="dash-stat tone-navy"><span>Active clients</span><strong>{{ $activeClients }}</strong><small>On the books right now</small></article>
      <article class="dash-stat tone-rose"><span>Individuals</span><strong>{{ $individuals }}</strong><small>Personal clients</small></article>
      <article class="dash-stat tone-teal"><span>Companies</span><strong>{{ $companies }}</strong><small>Business clients</small></article>
      <article class="dash-stat tone-amber"><span>Services in use</span><strong>{{ $serviceCount }}</strong><small>Linked to an active client</small></article>
    </div>

    <div class="dash-grid">
      @include('backend.partials.bars', ['title' => 'Clients by service', 'text' => 'How many active clients use each service.', 'rows' => $clientsByService, 'tone' => 'navy', 'empty' => 'No service is linked to an active client yet.'])
      @include('backend.partials.bars', ['title' => 'Clients by country', 'text' => 'Where the active clients are based.', 'rows' => $clientsByCountry, 'tone' => 'teal', 'empty' => 'Country is not set on any active client yet.'])
    </div>

    <div class="dash-grid">
      <section class="dash-panel">
        <header>
          <h2>Recently added clients</h2>
          <p>The five newest client records.</p>
        </header>
        @if ($recentClients->isEmpty())
          <p class="dash-empty">No clients yet.</p>
        @else
          <ul class="dash-list">
            @foreach ($recentClients as $client)
              <li>
                @php
                  $body = view('backend.partials.dash-client', ['client' => $client])->render();
                @endphp
                @if ($canClients)
                  <a href="{{ route('admin.clients.edit', $client) }}">{!! $body !!}</a>
                @else
                  <div class="dash-row">{!! $body !!}</div>
                @endif
              </li>
            @endforeach
          </ul>
        @endif
      </section>
      <section class="dash-panel">
        <header>
          <h2>Latest articles</h2>
          <p>The five newest blog records.</p>
        </header>
        @if ($recentBlogs->isEmpty())
          <p class="dash-empty">No articles yet.</p>
        @else
          <ul class="dash-list">
            @foreach ($recentBlogs as $blog)
              <li>
                @if ($canBlog)
                  <a href="{{ route('admin.blog.edit', $blog) }}">
                    <span class="dash-list-copy"><strong>{{ $blog->title }}</strong><small>{{ $blog->category?->name ?? 'Uncategorised' }}</small></span>
                    <span class="status-label {{ $blog->status }}">{{ \App\Support\AdminLook::label($blog->status) }}</span>
                  </a>
                @else
                  <div class="dash-row">
                    <span class="dash-list-copy"><strong>{{ $blog->title }}</strong><small>{{ $blog->category?->name ?? 'Uncategorised' }}</small></span>
                    <span class="status-label {{ $blog->status }}">{{ \App\Support\AdminLook::label($blog->status) }}</span>
                  </div>
                @endif
              </li>
            @endforeach
          </ul>
        @endif
      </section>
    </div>
  </section>
@endsection
