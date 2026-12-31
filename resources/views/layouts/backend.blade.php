<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DCL admin')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/frontend/css/app.css">
    <link rel="stylesheet" href="/backend/css/admin.css">
    @stack('styles')
  </head>
  <body>
    @if ($showNav ?? true)
      @php
        $staff = auth()->user();
        $staff->loadMissing('role.permissions');
        $permissions = $staff->role?->permissions->pluck('slug') ?? collect();
        $can = fn (string $permission): bool => $permissions->contains($permission);
      @endphp
      <div class="admin-shell">
        <aside class="admin-side">
          <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-mark">D</span>
            <span>
              <strong>DCL admin</strong>
              <small>{{ $staff->role?->slug ?? 'staff' }}</small>
            </span>
          </a>
          <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
              @include('backend.partials.nav-icon', ['name' => 'dashboard'])
              Dashboard
            </a>
            @if ($can('clients.view'))
              <a href="{{ route('admin.clients.index') }}" @class(['active' => request()->routeIs('admin.clients.*')])>
                @include('backend.partials.nav-icon', ['name' => 'clients'])
                Clients
              </a>
            @endif
            @if ($can('enquiries.view'))
              <a href="{{ route('admin.enquiries.index') }}" @class(['active' => request()->routeIs('admin.enquiries.*')])>
                @include('backend.partials.nav-icon', ['name' => 'enquiries'])
                Enquiries
              </a>
            @endif
            @if ($can('reminders.view'))
              <a href="{{ route('admin.email.upcoming') }}" @class(['active' => request()->routeIs('admin.email.*')])>
                @include('backend.partials.nav-icon', ['name' => 'email'])
                Email
              </a>
            @endif
            @if ($can('services.manage'))
              <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>
                @include('backend.partials.nav-icon', ['name' => 'services'])
                Services
              </a>
            @endif
            @if ($can('blogs.manage'))
              <a href="{{ route('admin.blog.index') }}" @class(['active' => request()->routeIs('admin.blog.*')])>
                @include('backend.partials.nav-icon', ['name' => 'blog'])
                Blog
              </a>
            @endif
            @if ($can('users.manage'))
              <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>
                @include('backend.partials.nav-icon', ['name' => 'staff'])
                Users
              </a>
            @endif
            @if ($can('settings.manage'))
              <a href="{{ route('admin.settings.index') }}" @class(['active' => request()->routeIs('admin.settings.*')])>
                @include('backend.partials.nav-icon', ['name' => 'settings'])
                Settings
              </a>
            @endif
          </nav>
          <form method="post" action="{{ route('logout') }}" style="display: contents">
            @csrf
            <button type="submit" class="admin-signout">
              @include('backend.partials.nav-icon', ['name' => 'signout'])
              Sign out
            </button>
          </form>
        </aside>
        <div class="admin-main">
          @yield('content')
        </div>
        @if (session('toast'))
          <p class="admin-toast">{{ session('toast') }}</p>
        @endif
      </div>
    @else
      @yield('content')
    @endif
    @stack('scripts')
  </body>
</html>
