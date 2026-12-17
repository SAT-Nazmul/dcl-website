<nav class="email-nav" aria-label="Email">
  <a href="{{ route('admin.email.upcoming') }}" @class(['active' => request()->routeIs('admin.email.upcoming')])>Upcoming</a>
  <a href="{{ route('admin.email.items') }}" @class(['active' => request()->routeIs('admin.email.items', 'admin.email.items.*')])>Expiry items</a>
  <a href="{{ route('admin.email.rules') }}" @class(['active' => request()->routeIs('admin.email.rules', 'admin.email.rules.*')])>Reminder rules</a>
  <a href="{{ route('admin.email.templates') }}" @class(['active' => request()->routeIs('admin.email.templates', 'admin.email.templates.*')])>Templates</a>
  <a href="{{ route('admin.email.log') }}" @class(['active' => request()->routeIs('admin.email.log', 'admin.email.log.show')])>Email log</a>
</nav>
