@extends('layouts.frontend')

@section('title', $site['homeTitle'] ?: $site['seoTitle'])
@section('description', $site['homeDescription'] ?: $site['seoDescription'])
@if ($site['shareImageUrl'])
  @section('image', $site['shareImageUrl'])
@endif

@section('content')
  @php
    $banner = $site['banners'][0];
    $hasPhoto = filled($banner['imageUrl']);
    $headline = $banner['headline'];
    $splitAt = strrpos($headline, ', ');
  @endphp
  <main>
    <section @class(['hero', 'hero-banner', 'has-photo' => $hasPhoto]) @if ($hasPhoto) style="background-image: linear-gradient(165deg, rgba(12, 39, 51, 0.88) 0%, rgba(18, 56, 71, 0.82) 58%, rgba(10, 58, 70, 0.9) 100%), url('{{ $banner['imageUrl'] }}')" @endif>
      <div class="wrap hero-grid">
        <div>
          <p class="eyebrow">{{ $banner['eyebrow'] }}</p>
          <h1>
            @if ($splitAt === false)
              {{ $headline }}
            @else
              {{ substr($headline, 0, $splitAt + 1) }} <span class="grad-text">{{ substr($headline, $splitAt + 2) }}</span>
            @endif
          </h1>
          <p class="lede">{{ $banner['body'] }}</p>
          <div class="hero-actions">
            <a class="button" href="{{ $banner['primaryPath'] }}">{{ $banner['primaryLabel'] }}</a>
            @if ($banner['secondaryLabel'] && $banner['secondaryPath'])
              <a class="button secondary" href="{{ $banner['secondaryPath'] }}">{{ $banner['secondaryLabel'] }}</a>
            @endif
          </div>
        </div>
        <aside class="banner-card" aria-label="{{ $site['name'] }}">
          <div class="banner-card-top">
            <span class="banner-mark" aria-hidden="true">
              <span>D</span>
              <span>C</span>
              <span>L</span>
            </span>
            <p>{{ $site['name'] }}</p>
          </div>
          <div class="banner-card-body">
            <p class="practice-kicker">{{ $site['role'] }}</p>
            <h2>{{ $site['person'] }}</h2>
            <p>{{ $site['qualifications'] }}</p>
            <ul class="hero-checks">
              <li>{{ $site['addressLines'][0] }}, {{ $site['addressLines'][1] }}</li>
              <li><a href="{{ $site['phoneHref'] }}">{{ $site['phoneDisplay'] }}</a></li>
              <li><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>
            </ul>
          </div>
        </aside>
      </div>
    </section>

    <section class="section section-muted">
      <div class="wrap">
        <div class="section-head centered">
          <p class="eyebrow">Services</p>
          <h2>Five groups, taken from the card.</h2>
          <p>The full list of each service sits on the services page.</p>
        </div>
        @if ($catalogueError)
          <p class="empty">{{ $catalogueError }}</p>
        @endif
        <div class="service-grid home-services">
          @foreach ($groups as $group)
            <article class="service-card">
              <div class="service-art tone-{{ $loop->index % 3 }}">
                @include('frontend.partials.group-glyph', ['slug' => $group['slug']])
              </div>
              <div class="service-body">
                <span class="service-index">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $group['name'] }}</h3>
                <p>{{ $group['summary'] }}</p>
                <div class="card-actions">
                  <a class="text-link" href="{{ route('services') }}#{{ $group['slug'] }}">View services</a>
                  <a class="text-link quiet" href="{{ route('consultation') }}">Request</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="section-head centered">
          <p class="eyebrow">Clients</p>
          <h2>Client list</h2>
          <p>Names appear here only after the office asks for them to be shown.</p>
        </div>
        <p class="empty client-empty" role="status">No client names are published on this site yet.</p>
      </div>
    </section>

    <section class="section section-muted">
      <div class="wrap">
        <div class="section-head centered">
          <p class="eyebrow">Blog</p>
          <h2>From the blog</h2>
          <p>Open a category. An article is listed after it has been checked.</p>
        </div>
        <nav class="blog-menu" aria-label="Blog categories">
          <a href="{{ route('blog') }}">All articles</a>
          @foreach ($categories as $category)
            <a href="{{ route('blog.category', $category['slug']) }}">{{ $category['name'] }}</a>
          @endforeach
        </nav>
        @if (count($blogs) === 0)
          <p class="empty" role="status">No articles yet.</p>
        @else
          <ul class="blog-grid">
            @foreach (array_slice($blogs, 0, 3) as $article)
              <li>
                @include('frontend.partials.blog-card', ['article' => $article, 'heading' => 'h3'])
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="section-head centered">
          <p class="eyebrow">How a matter starts</p>
          <h2>Three steps before any work begins.</h2>
        </div>
        <ol class="steps">
          <li>
            <h3>Call, write, or send the form</h3>
            <p>Use the phone, WhatsApp, or the consultation form.</p>
          </li>
          <li>
            <h3>Describe the matter</h3>
            <p>DCL will say what information it needs before any work starts.</p>
          </li>
          <li>
            <h3>Agree the scope</h3>
            <p>You decide whether to go ahead after the work is explained.</p>
          </li>
        </ol>
      </div>
    </section>

    <section class="section">
      <div class="wrap">
        <div class="section-head centered">
          <p class="eyebrow">The firm</p>
          <h2>A named person, and a named office.</h2>
        </div>
        <div class="point-grid">
          <article>
            <h3>{{ $site['person'] }}</h3>
            <p>
              {{ $site['role'] }} of {{ $site['name'] }}. The qualifications printed on
              the card are {{ $site['qualifications'] }}.
            </p>
            <a class="text-link" href="{{ route('about') }}">About the firm</a>
          </article>
          <article>
            <h3>Purana Paltan</h3>
            <p>{{ $site['addressLines'][0] }}, {{ $site['addressLines'][1] }}.</p>
            <a class="text-link" href="{{ $site['mapHref'] }}" target="_blank" rel="noreferrer">Open in Google Maps</a>
          </article>
          <article>
            <h3>Scope first</h3>
            <p>
              Rates, deadlines, and what a government office will accept are
              confirmed for the matter in front of the firm. They are not
              listed as fixed promises on this site.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section class="contact-band">
      <div class="wrap contact-band-inner">
        <div>
          <p class="eyebrow">Contact</p>
          <h2>Speak to the office</h2>
          <p>Call the office, or send a WhatsApp message.</p>
        </div>
        <div class="hero-actions">
          <a class="button" href="{{ $site['phoneHref'] }}">Call {{ $site['phoneDisplay'] }}</a>
          <a class="button secondary" href="{{ $site['whatsappHref'] }}" target="_blank" rel="noreferrer">WhatsApp</a>
        </div>
      </div>
    </section>
  </main>
@endsection
