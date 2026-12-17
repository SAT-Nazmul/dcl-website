<footer class="site-footer">
  <div class="wrap footer-main">
    <div class="footer-brand">
      <a href="{{ route('home') }}" class="footer-logo" aria-label="{{ $site['name'] }}, home">
        @if ($site['logoUrl'])
          <img class="brand-logo" src="{{ $site['logoUrl'] }}" alt="">
        @else
          @include('frontend.partials.wordmark')
        @endif
        <span class="brand-name">{{ $site['name'] }}</span>
      </a>
      <p>{{ $site['footerLine'] }}</p>
      <p class="footer-stamp">{{ $site['role'] }}</p>
      @if (count($site['socialLinks']) > 0)
        <ul class="footer-social">
          @foreach ($site['socialLinks'] as $link)
            <li>
              <a href="{{ $link['url'] }}" target="_blank" rel="noreferrer">{{ $link['platform'] }}</a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
    <div>
      <h2>Pages</h2>
      <ul>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('services') }}">Services</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li><a href="{{ route('blog') }}">Blog</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
        <li><a href="{{ route('consultation') }}">Consultation</a></li>
      </ul>
    </div>
    <div>
      <h2>Services</h2>
      <ul>
        @foreach ($groups as $group)
          <li><a href="{{ route('services') }}#{{ $group['slug'] }}">{{ $group['name'] }}</a></li>
        @endforeach
      </ul>
    </div>
    <div>
      <h2>Contact</h2>
      <ul>
        <li><a href="{{ $site['phoneHref'] }}">{{ $site['phoneDisplay'] }}</a></li>
        <li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
        <li><a href="{{ $site['whatsappHref'] }}" target="_blank" rel="noreferrer">WhatsApp</a></li>
      </ul>
    </div>
    <div>
      <h2>Office</h2>
      <p>
        {{ $site['addressLines'][0] }}
        <br>
        {{ $site['addressLines'][1] }}
      </p>
      @if ($site['officeHours'])
        <p>{{ $site['officeHours'] }}</p>
      @endif
      <p>
        <a href="{{ $site['mapHref'] }}" target="_blank" rel="noreferrer">Google Maps</a>
      </p>
    </div>
  </div>
  <div class="wrap footer-note">
    <p>© {{ now()->year }} {{ $site['name'] }}</p>
  </div>
</footer>
