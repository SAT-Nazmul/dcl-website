<div class="topbar">
  <div class="wrap topbar-inner">
    <a href="{{ $site['phoneHref'] }}">{{ $site['phoneDisplay'] }}</a>
    <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
    <span class="topbar-place">{{ $site['addressLines'][1] }}</span>
  </div>
</div>
<header class="site-header">
  <div class="wrap header-bar">
    <a href="{{ route('home') }}" class="brand" aria-label="{{ $site['name'] }}, home">
      @if ($site['logoUrl'])
        <img class="brand-logo" src="{{ $site['logoUrl'] }}" alt="">
      @else
        @include('frontend.partials.wordmark')
      @endif
      <span class="brand-text">
        <span class="brand-name">{{ $site['name'] }}</span>
        <span class="brand-tag">Tax, VAT and company services</span>
      </span>
    </a>
    <nav class="site-nav" aria-label="Primary">
      <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>Home</a>
      <a href="{{ route('services') }}" @class(['nav-link', 'active' => request()->routeIs('services', 'services.show')])>Services</a>
      <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>About</a>
      <a href="{{ route('blog') }}" @class(['nav-link', 'active' => request()->routeIs('blog', 'blog.category', 'blog.show')])>Blog</a>
      <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>Contact</a>
    </nav>
    <div class="header-actions">
      <a class="button button-small" href="{{ route('consultation') }}">Get consultation</a>
      <a class="icon-button" href="{{ $site['phoneHref'] }}" aria-label="Call {{ $site['phoneDisplay'] }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 3.5h2.2l1.2 3-1.6 1.1a12 12 0 0 0 5.6 5.6l1.1-1.6 3 1.2V17a2 2 0 0 1-2.2 2A15.5 15.5 0 0 1 5 6.7 2 2 0 0 1 7 3.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </div>
</header>
<div class="more-sheet" id="more-sheet" hidden>
  <a href="{{ route('about') }}">About</a>
  <a href="{{ route('blog') }}">Blog</a>
  <a href="{{ route('contact') }}">Contact</a>
  <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
</div>
<nav class="tabbar" aria-label="Mobile">
  <a href="{{ route('home') }}" @class(['tab', 'active' => request()->routeIs('home')])>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"></path></svg>
    Home
  </a>
  <a href="{{ route('services') }}" @class(['tab', 'active' => request()->routeIs('services', 'services.show')])>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <rect x="4" y="4" width="6.5" height="6.5" rx="1.4" stroke="currentColor" stroke-width="1.7"></rect>
      <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.4" stroke="currentColor" stroke-width="1.7"></rect>
      <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.4" stroke="currentColor" stroke-width="1.7"></rect>
      <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.4" stroke="currentColor" stroke-width="1.7"></rect>
    </svg>
    Services
  </a>
  <a href="{{ route('consultation') }}" class="tab tab-raise">
    <span class="raise-button" aria-hidden="true">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 16.5 4 20l4.2-1.4A8 8 0 1 0 6 16.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"></path></svg>
    </span>
    Consult
  </a>
  <a href="{{ route('blog') }}" @class(['tab', 'active' => request()->routeIs('blog', 'blog.category', 'blog.show')])>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <path d="M7 3.5h7l4 4V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7"></path>
      <path d="M14 3.5V8h4.5M8.5 13h7M8.5 16.5h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"></path>
    </svg>
    Blog
  </a>
  <button type="button" class="tab" id="more-tab" aria-expanded="false" aria-controls="more-sheet">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
      <circle cx="6" cy="12" r="1.4" fill="currentColor"></circle>
      <circle cx="12" cy="12" r="1.4" fill="currentColor"></circle>
      <circle cx="18" cy="12" r="1.4" fill="currentColor"></circle>
    </svg>
    More
  </button>
</nav>
